<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CorporatePackage extends Model
{
    use HasFactory;

    protected $table = 'corporate_packages';

    protected $fillable = [
        'judul',
        'jenis',
        'jenis_akomodasi',
        'accommodation_ids',
        'fasilitas',
        'makanan',
        'max_orang',
        'catatan',
        'slot',
        'harga_weekday',
        'harga_weekend',
        'harga_highseason',
        'gambar',
        'blocked_dates',
    ];

    protected $casts = [
        'fasilitas'         => 'array',
        'makanan'           => 'array',
        'catatan'           => 'array',
        'gambar'            => 'array',
        'accommodation_ids' => 'array',
        'blocked_dates'     => 'array',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the Accommodation records linked to this corporate package.
     */
    public function accommodations()
    {
        $ids = $this->accommodation_ids ?? [];
        if (empty($ids)) {
            return Accommodation::whereRaw('1=0'); // empty relation
        }
        return Accommodation::whereIn('id', $ids);
    }

    /**
     * Dynamically calculate the total slots based on associated accommodations.
     */
    public function getSlotAttribute()
    {
        $ids = $this->accommodation_ids ?? [];
        if (empty($ids)) {
            return 0;
        }
        return Accommodation::whereIn('id', $ids)->sum('slot');
    }

    /**
     * Normalize accommodation category key ("Cabin", "Glamping", etc.).
     */
    public static function normalizeCategory(?string $jenisAkomodasi, ?string $jenis = null): string
    {
        $raw = strtolower(trim((string) ($jenisAkomodasi ?: $jenis ?: '')));
        if ($raw === '') {
            return '';
        }
        if (str_contains($raw, 'cabin')) {
            return 'Cabin';
        }
        if (str_contains($raw, 'glamping')) {
            return 'Glamping';
        }
        return mb_convert_case($raw, MB_CASE_TITLE, 'UTF-8');
    }

    /**
     * Return this package's normalized category key.
     */
    public function categoryKey(): string
    {
        return static::normalizeCategory($this->jenis_akomodasi, $this->jenis);
    }

    /**
     * Resolve all corporate packages belonging to any of the given categories.
     */
    public static function forCategories(array $categories, ?Collection $allPackages = null): Collection
    {
        $normalized = array_values(array_unique(array_filter(array_map(
            fn ($c) => static::normalizeCategory((string) $c),
            $categories
        ))));

        if (empty($normalized)) {
            return collect();
        }

        $source = $allPackages ?? static::all();
        return $source->filter(fn (self $pkg) => in_array($pkg->categoryKey(), $normalized, true))->values();
    }

    /**
     * Return all corporate packages sharing this package's category (including self).
     */
    public function siblings(?Collection $allPackages = null): Collection
    {
        $cat = $this->categoryKey();
        if ($cat === '') {
            return collect([$this]);
        }
        $source = $allPackages ?? static::all();
        return $source->filter(fn (self $pkg) => $pkg->categoryKey() === $cat)->values();
    }

    /**
     * Return all corporate packages that conflict with this package (same category or overlapping accommodation IDs).
     */
    public function overlappingPackages(?Collection $allPackages = null): Collection
    {
        $source = $allPackages ?? static::all();
        $cat = $this->categoryKey();
        $myIds = array_map('intval', (array) ($this->accommodation_ids ?? []));

        $matches = $source->filter(function (self $pkg) use ($cat, $myIds) {
            if ($pkg->id === $this->id) {
                return true;
            }
            if ($cat !== '' && $pkg->categoryKey() === $cat) {
                return true;
            }
            $otherIds = array_map('intval', (array) ($pkg->accommodation_ids ?? []));
            return !empty($myIds) && !empty($otherIds) && !empty(array_intersect($myIds, $otherIds));
        })->values();

        return $matches->isNotEmpty() ? $matches : collect([$this]);
    }

    /**
     * Resolve all accommodation IDs associated with this package (direct, sibling packages, or matching category).
     */
    public function relatedAccommodationIds(?Collection $allPackages = null, ?Collection $allAccommodations = null): array
    {
        $ids = [];
        foreach ($this->overlappingPackages($allPackages) as $pkg) {
            foreach ((array) ($pkg->accommodation_ids ?? []) as $aid) {
                $intId = (int) $aid;
                if ($intId > 0) {
                    $ids[$intId] = $intId;
                }
            }
        }

        $cat = $this->categoryKey();
        if ($cat !== '') {
            $accoms = $allAccommodations ?? Accommodation::all(['id', 'jenis']);
            foreach ($accoms as $acc) {
                if (static::normalizeCategory($acc->jenis) === $cat) {
                    $intId = (int) $acc->id;
                    $ids[$intId] = $intId;
                }
            }
        }

        return array_values($ids);
    }

    /**
     * Find all corporate packages that cover the given individual accommodation.
     */
    public static function matchingAccommodation(Accommodation $accommodation, ?Collection $allPackages = null): Collection
    {
        $source = $allPackages ?? static::all();
        $accomCat = static::normalizeCategory($accommodation->jenis);
        $accomId = (int) $accommodation->id;

        return $source->filter(function (self $pkg) use ($accomCat, $accomId) {
            $pkgIds = array_map('intval', (array) ($pkg->accommodation_ids ?? []));
            if (in_array($accomId, $pkgIds, true)) {
                return true;
            }
            return $accomCat !== '' && $pkg->categoryKey() === $accomCat;
        })->values();
    }

    /**
     * Deduplicate blocked date period entries by block ID or name+dates signature.
     */
    public static function deduplicateBlockedDates(array $entries): array
    {
        $seen = [];
        $result = [];

        foreach ($entries as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $datesRaw = $entry['dates'] ?? '';
            $datesStr = is_array($datesRaw) ? implode(', ', $datesRaw) : trim((string) $datesRaw);
            $id = trim((string) ($entry['id'] ?? ''));
            $name = mb_strtolower(trim((string) ($entry['name'] ?? '')));

            $sig = $id !== '' ? 'id:' . $id : 'sig:' . $name . '|' . $datesStr;
            if (isset($seen[$sig])) {
                continue;
            }
            $seen[$sig] = true;
            $result[] = $entry;
        }

        return $result;
    }

    /**
     * Gather effective blocked dates across this package and all same-category corporate packages.
     */
    public function effectiveBlockedDates(?Collection $allPackages = null): array
    {
        $merged = [];
        foreach ($this->siblings($allPackages) as $sibling) {
            foreach ((array) ($sibling->blocked_dates ?? []) as $entry) {
                if (is_array($entry)) {
                    $merged[] = $entry;
                }
            }
        }
        return static::deduplicateBlockedDates($merged);
    }

    /**
     * Gather deduplicated blocked dates from this package category and any linked individual units.
     */
    public function effectiveBlockedDatesWithUnits(?Collection $allPackages = null, ?Collection $allAccommodations = null): array
    {
        $packages = $allPackages ?? static::all();
        $merged = $this->effectiveBlockedDates($packages);
        $relatedAccomIds = $this->relatedAccommodationIds($packages, $allAccommodations);

        if (!empty($relatedAccomIds)) {
            $accoms = $allAccommodations
                ? $allAccommodations->whereIn('id', $relatedAccomIds)
                : Accommodation::whereIn('id', $relatedAccomIds)->get(['id', 'blocked_dates']);

            foreach ($accoms as $accom) {
                foreach ((array) ($accom->blocked_dates ?? []) as $entry) {
                    if (is_array($entry)) {
                        $merged[] = $entry;
                    }
                }
            }
        }

        return static::deduplicateBlockedDates($merged);
    }

    /**
     * Resolve deduplicated blocked dates inherited by an individual unit from its own blocks and matching corporate categories.
     */
    public static function effectiveBlockedDatesForAccommodation(Accommodation $accommodation, ?Collection $allPackages = null): array
    {
        $merged = array_values(array_filter((array) ($accommodation->blocked_dates ?? []), 'is_array'));
        $packages = $allPackages ?? static::all();

        foreach (static::matchingAccommodation($accommodation, $packages) as $pkg) {
            foreach ($pkg->effectiveBlockedDates($packages) as $entry) {
                if (is_array($entry)) {
                    $merged[] = $entry;
                }
            }
        }

        return static::deduplicateBlockedDates($merged);
    }

    /**
     * Parse and normalize a comma-separated or array list of YYYY-MM-DD holiday dates.
     */
    public static function normalizeDateTokens(array|string|null $raw): array
    {
        $items = is_array($raw) ? $raw : explode(',', (string) ($raw ?? ''));
        $tokens = [];
        foreach ($items as $item) {
            $trimmed = trim((string) $item);
            if ($trimmed !== '' && !in_array($trimmed, $tokens, true)) {
                $tokens[] = $trimmed;
            }
        }
        return $tokens;
    }

    /**
     * Check whether a YYYY-MM-DD date exists inside a list of blocked period entries.
     */
    public static function isDateInBlockedList(array $blockedList, string $dateYmd): bool
    {
        foreach ($blockedList as $entry) {
            if (!is_array($entry) || empty($entry['dates'])) {
                continue;
            }
            if (in_array($dateYmd, static::normalizeDateTokens($entry['dates']), true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check whether a YYYY-MM-DD date exists in any global libur_landeuh DateSetting.
     */
    public static function isDateInGlobalHoliday(string $dateYmd, ?Collection $liburSettings = null): bool
    {
        $settings = $liburSettings ?? DateSetting::where('type', 'libur_landeuh')->get();
        foreach ($settings as $setting) {
            if (empty($setting->dates)) {
                continue;
            }
            foreach (explode(',', (string) $setting->dates) as $item) {
                if (trim($item) === $dateYmd) {
                    return true;
                }
            }
        }
        return false;
    }
}
