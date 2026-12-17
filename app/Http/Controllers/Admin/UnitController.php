<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\CorporatePackage;
use App\Services\CloudinaryMediaService;
use App\Support\ReservationAvailability;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function __construct(private CloudinaryMediaService $cloudinaryMedia)
    {
    }
    public function index()
    {
        ReservationAvailability::expireStalePendingBookings();

        // Fetch all accommodations with their active bookings
        $accommodations = Accommodation::with(['bookings' => function($query) {
            $query->whereNotIn('status', ['failed', 'refunded']);
        }])->get();

        // Fetch corporate packages with their active bookings
        $corporatePackages = CorporatePackage::with(['bookings' => function($query) {
            $query->whereNotIn('status', ['failed', 'refunded']);
        }])->get();

        $accommodations->transform(function ($item) use ($corporatePackages) {
            // Find corporate packages covering this accommodation (explicit link or same category)
            $relatedCorporatePackages = CorporatePackage::matchingAccommodation($item, $corporatePackages);

            $mergedBookings = collect();
            $seenBookingIds = [];

            foreach ($item->bookings as $ab) {
                if (isset($seenBookingIds[$ab->id])) {
                    continue;
                }
                $seenBookingIds[$ab->id] = true;
                $clonedAb = clone $ab;
                $clonedAb->is_corporate = false;
                $mergedBookings->push($clonedAb);
            }

            // Inject corporate bookings into the item's bookings collection (cloned & deduplicated)
            $myBlockedDates = array_values(array_filter((array) ($item->blocked_dates ?? []), 'is_array'));
            $seenPkgBlocks = [];
            foreach ($relatedCorporatePackages as $cp) {
                foreach ($cp->bookings as $cb) {
                    if (isset($seenBookingIds[$cb->id])) {
                        continue;
                    }
                    $seenBookingIds[$cb->id] = true;
                    $clonedCb = clone $cb;
                    $clonedCb->is_corporate = true;
                    $clonedCb->corporate_label = $cp->judul;
                    $mergedBookings->push($clonedCb);
                }
                
                $cpBlocked = $cp->effectiveBlockedDates($corporatePackages);
                foreach ($cpBlocked as $bBlock) {
                    if (!is_array($bBlock)) {
                        continue;
                    }
                    $rawDates = $bBlock['dates'] ?? '';
                    $datesStr = is_array($rawDates) ? implode(', ', $rawDates) : trim((string) $rawDates);
                    $blockId = trim((string) ($bBlock['id'] ?? ''));
                    $rawName = trim((string) ($bBlock['name'] ?? ''));
                    $sig = $blockId !== '' ? 'id:' . $blockId : 'sig:' . mb_strtolower($rawName) . '|' . $datesStr;

                    if (isset($seenPkgBlocks[$sig])) {
                        continue;
                    }
                    $seenPkgBlocks[$sig] = true;

                    $catLabel = $bBlock['category'] ?? $cp->categoryKey();
                    $prefix = $catLabel !== '' ? "Paket {$catLabel}: " : 'Paket: ';
                    $bBlock['name'] = $prefix . ($rawName !== '' ? $rawName : $cp->judul);
                    $bBlock['is_from_package'] = true;
                    $bBlock['package_id'] = $cp->id;
                    $myBlockedDates[] = $bBlock;
                }
            }
            $item->setRelation('bookings', $mergedBookings);
            $item->blocked_dates = $myBlockedDates;

            // Map keys for JS compatibility
            $item->hargaWeekday = $item->harga_weekday;
            $item->hargaWeekend = $item->harga_weekend;
            $item->hargaHighseason = $item->harga_highseason;
            $item->maxOrang = $item->max_orang;
            return $item;
        });

        $dateSettings = \App\Models\DateSetting::all();
        return view('admin.unit.index', compact('accommodations', 'dateSettings'));
    }

    private function validateUnitRequest(Request $request): void
    {
        $rules = [
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kasur' => 'nullable|string|max:255',
            'max_orang' => 'nullable|integer|min:1|max:50',
            'slot' => 'nullable|integer|min:1|max:100',
            'harga_weekday' => 'nullable|numeric|min:0',
            'harga_weekend' => 'nullable|numeric|min:0',
            'harga_highseason' => 'nullable|numeric|min:0',
        ];

        // Support both per-item arrays from the admin modal and legacy semicolon-delimited strings
        foreach (['fasilitas', 'makanan', 'catatan'] as $listField) {
            if (is_array($request->input($listField))) {
                $rules[$listField] = 'nullable|array';
                $rules["{$listField}.*"] = 'nullable|string|max:500';
            } else {
                $rules[$listField] = 'nullable|string|max:5000';
            }
        }

        $request->validate($rules, [
            'judul.required' => 'Nama Kamar wajib diisi.',
            'jenis.required' => 'Jenis Akomodasi wajib dipilih.',
        ]);
    }

    private function parseListInput(mixed $raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter(
                array_map(fn ($item) => trim((string) $item), $raw),
                fn (string $item) => $item !== ''
            ));
        }

        if (is_string($raw)) {
            return array_values(array_filter(
                array_map('trim', explode(';', $raw)),
                fn (string $item) => $item !== ''
            ));
        }

        return [];
    }

    private function uploadUnitImages(Request $request, string $judul): array
    {
        if (!$request->hasFile('gambar')) {
            return [];
        }

        $files = is_array($request->file('gambar')) ? $request->file('gambar') : [$request->file('gambar')];

        return $this->cloudinaryMedia->uploadUploadedFiles(
            $files,
            CloudinaryMediaService::ROOT_ACCOMMODATION,
            $judul,
            'images/akomodasi'
        );
    }

    public function store(Request $request)
    {
        $this->validateUnitRequest($request);

        $data = [
            'judul' => trim((string) $request->input('judul')),
            'jenis' => trim((string) $request->input('jenis')),
            'kasur' => trim((string) $request->input('kasur', '')),
            'fasilitas' => $this->parseListInput($request->input('fasilitas')),
            'makanan' => $this->parseListInput($request->input('makanan')),
            'catatan' => $this->parseListInput($request->input('catatan')),
            'merokok' => $request->has('merokok') ? ($request->merokok == '1') : false,
            'max_orang' => (int) ($request->input('max_orang') ?: 4),
            'slot' => (int) ($request->input('slot') ?: 1),
            'harga_weekday' => (float) ($request->input('harga_weekday') ?: 0),
            'harga_weekend' => (float) ($request->input('harga_weekend') ?: 0),
            'harga_highseason' => (float) ($request->input('harga_highseason') ?: 0),
        ];

        $gambarArray = $this->uploadUnitImages($request, $data['judul']);
        if (empty($gambarArray)) {
            $gambarArray[] = 'images/akomodasi/cabin1/a.webp'; // default fallback
        }
        $data['gambar'] = $gambarArray;

        Accommodation::create($data);

        \App\Models\ActivityLog::log("Menambah unit akomodasi baru: " . $data['judul']);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $unit = Accommodation::findOrFail($id);
        $this->validateUnitRequest($request);

        $oldTitle = (string) $unit->judul;
        $oldImages = (array) ($unit->gambar ?? []);

        $data = [
            'judul' => trim((string) $request->input('judul')),
            'jenis' => trim((string) $request->input('jenis')),
        ];

        if ($request->has('kasur')) {
            $data['kasur'] = trim((string) $request->input('kasur', ''));
        }
        foreach (['fasilitas', 'makanan', 'catatan'] as $listField) {
            if ($request->exists($listField)) {
                $data[$listField] = $this->parseListInput($request->input($listField));
            }
        }
        if ($request->has('merokok')) {
            $data['merokok'] = $request->merokok == '1';
        }
        if ($request->has('max_orang')) $data['max_orang'] = (int) ($request->max_orang ?: 4);
        if ($request->has('slot')) $data['slot'] = (int) ($request->slot ?: 1);
        if ($request->has('harga_weekday')) $data['harga_weekday'] = (float) ($request->harga_weekday ?: 0);
        if ($request->has('harga_weekend')) $data['harga_weekend'] = (float) ($request->harga_weekend ?: 0);
        if ($request->has('harga_highseason')) $data['harga_highseason'] = (float) ($request->harga_highseason ?: 0);

        if ($oldTitle !== $data['judul']) {
            $this->cloudinaryMedia->syncFolderOnRename(
                CloudinaryMediaService::ROOT_ACCOMMODATION,
                $oldTitle,
                $data['judul'],
                $oldImages
            );
        }

        $gambarArray = [];
        if ($request->has('existing_gambar')) {
            $existing = is_array($request->existing_gambar) ? $request->existing_gambar : [$request->existing_gambar];
            $gambarArray = array_map(function($url) {
                return ltrim($url, '/'); // remove leading slash if frontend added it
            }, $existing);
        }

        $gambarArray = array_merge($gambarArray, $this->uploadUnitImages($request, $data['judul']));
        $data['gambar'] = $gambarArray;

        $unit->update($data);

        $removedUrls = array_values(array_diff($oldImages, $gambarArray));
        $folderIfEmpty = empty($gambarArray)
            ? $this->cloudinaryMedia->folderPath(CloudinaryMediaService::ROOT_ACCOMMODATION, $data['judul'])
            : null;
        $this->cloudinaryMedia->deleteRemovedAssets(
            $removedUrls,
            $folderIfEmpty,
            $this->cloudinaryMedia->referencedUrlsExcluding(excludeAccommodationId: (int) $unit->id)
        );

        \App\Models\ActivityLog::log("Mengubah detail unit akomodasi: " . $unit->judul);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $unit = Accommodation::findOrFail($id);
        $judul = (string) $unit->judul;
        $oldImages = (array) ($unit->gambar ?? []);
        $folder = $this->cloudinaryMedia->folderPath(CloudinaryMediaService::ROOT_ACCOMMODATION, $judul);

        $unit->delete();

        $this->cloudinaryMedia->deleteRemovedAssets(
            $oldImages,
            $folder,
            $this->cloudinaryMedia->referencedUrlsExcluding(excludeAccommodationId: (int) $id)
        );

        \App\Models\ActivityLog::log("Menghapus unit akomodasi: " . $judul);

        return response()->json(['success' => true]);
    }

    public function updateBlockedDates(Request $request)
    {
        try {
            $action = $request->input('action', 'create');

            if ($action === 'create') {
                $validated = $request->validate([
                    'accommodation_ids' => 'required|array',
                    'accommodation_ids.*' => 'exists:accommodations,id',
                    'name' => 'required|string|max:255',
                    'dates' => 'required|string',
                ]);

                $accommodations = Accommodation::whereIn('id', $validated['accommodation_ids'])->get();
                foreach ($accommodations as $accom) {
                    $blocked = $accom->blocked_dates ?? [];
                    $blocked[] = [
                        'id' => uniqid(),
                        'name' => $validated['name'],
                        'dates' => $validated['dates'],
                        'created_at' => now()->toDateTimeString(),
                    ];
                    $accom->blocked_dates = $blocked;
                    $accom->save();
                }

                \App\Models\ActivityLog::log("Meliburkan unit kamar (" . implode(', ', $accommodations->pluck('judul')->toArray()) . "): " . $validated['name']);

                return response()->json([
                    'success' => true,
                    'message' => 'Kamar berhasil diliburkan untuk periode yang dipilih.'
                ]);

            } elseif ($action === 'delete') {
                $validated = $request->validate([
                    'accommodation_id' => 'required|exists:accommodations,id',
                    'block_id' => 'required|string',
                ]);

                $accom = Accommodation::findOrFail($validated['accommodation_id']);
                $blocked = $accom->blocked_dates ?? [];
                
                $blocked = array_values(array_filter($blocked, function($b) use ($validated) {
                    return ($b['id'] ?? '') !== $validated['block_id'];
                }));

                $accom->blocked_dates = $blocked;
                $accom->save();

                \App\Models\ActivityLog::log("Menghapus libur kamar " . $accom->judul);

                return response()->json([
                    'success' => true,
                    'message' => 'Periode libur berhasil dihapus.'
                ]);

            } elseif ($action === 'edit') {
                $validated = $request->validate([
                    'accommodation_id' => 'required|exists:accommodations,id',
                    'block_id' => 'required|string',
                    'name' => 'required|string|max:255',
                    'dates' => 'required|string',
                ]);

                $accom = Accommodation::findOrFail($validated['accommodation_id']);
                $blocked = $accom->blocked_dates ?? [];

                foreach ($blocked as &$b) {
                    if (($b['id'] ?? '') === $validated['block_id']) {
                        $b['name'] = $validated['name'];
                        $b['dates'] = $validated['dates'];
                    }
                }

                $accom->blocked_dates = $blocked;
                $accom->save();

                \App\Models\ActivityLog::log("Mengubah detail libur kamar " . $accom->judul . " menjadi: " . $validated['name']);

                return response()->json([
                    'success' => true,
                    'message' => 'Periode libur berhasil diperbarui.'
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Aksi tidak dikenal.'], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengelola tanggal libur: ' . $e->getMessage()
            ], 400);
        }
    }
}
