<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CorporatePackage;
use App\Models\Accommodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Cloudinary\Cloudinary;

class CorporatePackageController extends Controller
{
    public function index()
    {
        // Pastikan 6 paket corporate tersedia di database jika belum ada
        if (CorporatePackage::count() < 6) {
            try {
                \Artisan::call('db:seed', ['--class' => 'CorporatePackageSeeder', '--force' => true]);
            } catch (\Throwable $e) {
                \Log::info('Auto-seed corporate package notice: ' . $e->getMessage());
            }
        }

        $packages = CorporatePackage::with(['bookings' => function($query) {
            $query->whereNotIn('status', ['failed', 'refunded']);
        }])->get();

        $accommodations = Accommodation::with(['bookings' => function($query) {
            $query->whereNotIn('status', ['failed', 'refunded']);
        }])->orderBy('jenis')->orderBy('judul')->get();

        $dateSettings = \App\Models\DateSetting::all();

        $effectiveBlockedByCategory = [];
        foreach ($packages as $p) {
            $cat = $p->categoryKey();
            if (!isset($effectiveBlockedByCategory[$cat])) {
                $effectiveBlockedByCategory[$cat] = $p->effectiveBlockedDates($packages);
            }
        }

        // Transformasi paket agar memiliki daftar booking gabungan dari kategori & unit terkait
        $packages->transform(function ($pkg) use ($accommodations, $packages, $effectiveBlockedByCategory) {
            $pkg->setAttribute('blocked_dates', $effectiveBlockedByCategory[$pkg->categoryKey()] ?? ($pkg->blocked_dates ?? []));
            $accIds = (array) ($pkg->accommodation_ids ?? []);
            $accIds = array_map('intval', $accIds);

            $allBookings = collect($pkg->bookings);

            // Tambahkan booking dari paket corporate lain dalam jenis_akomodasi yang sama
            $sameCategoryPackages = $packages->filter(function($p) use ($pkg) {
                return $p->id !== $pkg->id && $p->jenis_akomodasi === $pkg->jenis_akomodasi;
            });

            foreach ($sameCategoryPackages as $otherPkg) {
                foreach ($otherPkg->bookings as $ob) {
                    $cloned = clone $ob;
                    $cloned->is_other_corp = true;
                    $cloned->other_corp_label = $otherPkg->judul;
                    $allBookings->push($cloned);
                }
            }

            // Tambahkan booking dari unit reguler terkait
            $relatedAccommodations = $accommodations->filter(function($a) use ($accIds) {
                return in_array((int)$a->id, $accIds);
            });

            foreach ($relatedAccommodations as $acc) {
                foreach ($acc->bookings as $ab) {
                    $clonedAb = clone $ab;
                    $clonedAb->is_regular = true;
                    $clonedAb->unit_name = $acc->judul;
                    $allBookings->push($clonedAb);
                }
            }

            $pkg->setRelation('bookings', $allBookings);
            return $pkg;
        });

        return view('admin.corporate.index', compact('packages', 'accommodations', 'dateSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'jenis'             => 'required|string|max:100',
            'jenis_akomodasi'   => 'required|string|max:100',
            'accommodation_ids' => 'required|array|min:1',
            'accommodation_ids.*' => 'exists:accommodations,id',
            'fasilitas'         => 'nullable|array',
            'makanan'           => 'nullable|array',
            'catatan'           => 'nullable|array',
            'max_orang'         => 'required|integer|min:1',
            'harga_weekday'     => 'required|numeric|min:0',
            'harga_weekend'     => 'required|numeric|min:0',
            'harga_highseason'  => 'required|numeric|min:0',
            'images_order'      => 'nullable|array',
            'existing_gambar'   => 'nullable|array',
        ]);

        $validated['slot'] = \App\Models\Accommodation::whereIn('id', $validated['accommodation_ids'])->sum('slot');

        $gambarArray = [];
        if ($request->hasFile('gambar')) {
            $files = is_array($request->file('gambar')) ? $request->file('gambar') : [$request->file('gambar')];
            foreach ($files as $file) {
                try {
                    $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
                    $result = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                        'folder' => 'landeuh-corporate',
                        'format' => 'webp',
                        'quality' => 'auto',
                        'width' => 1200,
                        'crop' => 'limit'
                    ]);
                    $gambarArray[] = $result['secure_url'];
                } catch (\Throwable $e) {
                    \Log::error('Cloudinary upload failed: ' . $e->getMessage());
                    $path = $file->store('images/corporate', 'public');
                    $gambarArray[] = 'storage/' . $path;
                }
            }
        }

        $validated['gambar'] = $gambarArray;
        $validated['fasilitas'] = $validated['fasilitas'] ?? [];
        $validated['makanan']   = $validated['makanan'] ?? [];
        $validated['catatan']   = $validated['catatan'] ?? [];

        $categoryKey = CorporatePackage::normalizeCategory($validated['jenis_akomodasi'], $validated['jenis']);
        $siblings = CorporatePackage::forCategories([$categoryKey]);
        if ($siblings->isNotEmpty()) {
            $validated['blocked_dates'] = $siblings->first()->effectiveBlockedDates();
        }

        CorporatePackage::create($validated);

        \App\Models\ActivityLog::log("Menambah paket corporate baru: " . $validated['judul']);

        return response()->json(['success' => true, 'message' => 'Paket corporate berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $package = CorporatePackage::findOrFail($id);

        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'jenis'             => 'required|string|max:100',
            'jenis_akomodasi'   => 'required|string|max:100',
            'accommodation_ids' => 'required|array|min:1',
            'accommodation_ids.*' => 'exists:accommodations,id',
            'fasilitas'         => 'nullable|array',
            'makanan'           => 'nullable|array',
            'catatan'           => 'nullable|array',
            'max_orang'         => 'required|integer|min:1',
            'harga_weekday'     => 'required|numeric|min:0',
            'harga_weekend'     => 'required|numeric|min:0',
            'harga_highseason'  => 'required|numeric|min:0',
            'images_order'      => 'nullable|array',
            'existing_gambar'   => 'nullable|array',
        ]);

        $validated['slot'] = \App\Models\Accommodation::whereIn('id', $validated['accommodation_ids'])->sum('slot');

        $gambarArray = [];
        $existing = [];
        if ($request->has('existing_gambar')) {
            $rawExisting = is_array($request->existing_gambar) ? $request->existing_gambar : [$request->existing_gambar];
            $existing = array_map(function($url) {
                return ltrim($url, '/');
            }, $rawExisting);
        }

        $newUploads = [];
        if ($request->hasFile('gambar')) {
            $files = is_array($request->file('gambar')) ? $request->file('gambar') : [$request->file('gambar')];
            foreach ($files as $file) {
                try {
                    $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
                    $result = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                        'folder' => 'landeuh-corporate',
                        'format' => 'webp',
                        'quality' => 'auto',
                        'width' => 1200,
                        'crop' => 'limit'
                    ]);
                    $newUploads[] = $result['secure_url'];
                } catch (\Throwable $e) {
                    \Log::error('Cloudinary upload failed: ' . $e->getMessage());
                    $path = $file->store('images/corporate', 'public');
                    $newUploads[] = 'storage/' . $path;
                }
            }
        }

        if ($request->has('images_order')) {
            $orders = is_array($request->images_order) ? $request->images_order : [$request->images_order];
            foreach ($orders as $spec) {
                if (str_starts_with($spec, 'existing:')) {
                    $val = ltrim(substr($spec, 9), '/');
                    $gambarArray[] = $val;
                } elseif (str_starts_with($spec, 'new:')) {
                    $nIdx = (int) substr($spec, 4);
                    if (isset($newUploads[$nIdx])) {
                        $gambarArray[] = $newUploads[$nIdx];
                    }
                }
            }
        } else {
            $gambarArray = array_merge($existing, $newUploads);
        }

        $validated['gambar'] = $gambarArray;
        $validated['fasilitas'] = $validated['fasilitas'] ?? [];
        $validated['makanan']   = $validated['makanan'] ?? [];
        $validated['catatan']   = $validated['catatan'] ?? [];

        $package->update($validated);

        \App\Models\ActivityLog::log("Mengubah detail paket corporate: " . $package->judul);

        return response()->json(['success' => true, 'message' => 'Paket corporate berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $package = CorporatePackage::findOrFail($id);
        $judul = $package->judul;
        $package->delete();

        \App\Models\ActivityLog::log("Menghapus paket corporate: " . $judul);

        return response()->json(['success' => true, 'message' => 'Paket corporate berhasil dihapus.']);
    }

    public function updateBlockedDates(Request $request)
    {
        try {
            $action = $request->input('action', 'create');

            if ($action === 'create') {
                $validated = $request->validate([
                    'categories' => 'nullable|array',
                    'categories.*' => 'string|max:50',
                    'corporate_package_ids' => 'nullable|array',
                    'corporate_package_ids.*' => 'exists:corporate_packages,id',
                    'name' => 'required|string|max:255',
                    'dates' => 'required|string',
                ]);

                $allPackages = CorporatePackage::all();
                $categories = array_values(array_filter((array) ($validated['categories'] ?? [])));

                // Always expand selected package IDs to their full category (Cabin / Glamping)
                if (empty($categories) && !empty($validated['corporate_package_ids'])) {
                    $selectedIds = array_map('intval', $validated['corporate_package_ids']);
                    $categories = $allPackages->whereIn('id', $selectedIds)
                        ->map(fn ($p) => $p->categoryKey())
                        ->filter()
                        ->unique()
                        ->values()
                        ->all();
                }

                $packages = CorporatePackage::forCategories($categories, $allPackages);
                if ($packages->isEmpty() && !empty($validated['corporate_package_ids'])) {
                    $packages = $allPackages->whereIn('id', array_map('intval', $validated['corporate_package_ids']))->values();
                }

                if ($packages->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pilih minimal satu kategori paket yang akan diliburkan.',
                    ], 422);
                }

                $normalizedDates = CorporatePackage::normalizeDateTokens($validated['dates']);
                if (empty($normalizedDates)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pilih tanggal libur yang valid terlebih dahulu.',
                    ], 422);
                }
                $datesString = implode(', ', $normalizedDates);

                $nowStr = now()->toDateTimeString();
                $groupedByCategory = $packages->groupBy(fn ($p) => $p->categoryKey() ?: ('pkg_' . $p->id));
                $categoryNames = [];

                DB::transaction(function () use ($groupedByCategory, $validated, $datesString, $nowStr, $packages, &$categoryNames) {
                    foreach ($groupedByCategory as $catKey => $catPackages) {
                        $blockId = uniqid();
                        $categoryNames[] = $catKey;
                        foreach ($catPackages as $pkg) {
                            $blocked = $pkg->blocked_dates ?? [];
                            $blocked[] = [
                                'id' => $blockId,
                                'category' => $pkg->categoryKey() ?: null,
                                'name' => $validated['name'],
                                'dates' => $datesString,
                                'created_at' => $nowStr,
                            ];
                            $pkg->blocked_dates = $blocked;
                            $pkg->save();
                        }
                    }

                    \App\Models\ActivityLog::log(
                        "Meliburkan paket corporate kategori " . implode(', ', $categoryNames) . " ({$packages->count()} paket): " . $validated['name']
                    );
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Paket corporate berhasil diliburkan untuk periode yang dipilih.'
                ]);

            } elseif ($action === 'delete') {
                $validated = $request->validate([
                    'corporate_package_id' => 'required|exists:corporate_packages,id',
                    'block_id' => 'required|string',
                ]);

                $pkg = CorporatePackage::findOrFail($validated['corporate_package_id']);
                $siblings = $pkg->siblings();

                DB::transaction(function () use ($siblings, $validated, $pkg) {
                    foreach ($siblings as $sibling) {
                        $blocked = $sibling->blocked_dates ?? [];
                        $filtered = array_values(array_filter($blocked, function($b) use ($validated) {
                            return ($b['id'] ?? '') !== $validated['block_id'];
                        }));

                        if (count($filtered) !== count($blocked)) {
                            $sibling->blocked_dates = $filtered;
                            $sibling->save();
                        }
                    }

                    $catLabel = $pkg->categoryKey() ?: $pkg->judul;
                    \App\Models\ActivityLog::log("Menghapus libur paket corporate kategori {$catLabel} ({$siblings->count()} paket)");
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Periode libur berhasil dihapus.'
                ]);

            } elseif ($action === 'edit') {
                $validated = $request->validate([
                    'corporate_package_id' => 'required|exists:corporate_packages,id',
                    'block_id' => 'required|string',
                    'name' => 'required|string|max:255',
                    'dates' => 'required|string',
                ]);

                $normalizedDates = CorporatePackage::normalizeDateTokens($validated['dates']);
                if (empty($normalizedDates)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pilih tanggal libur yang valid terlebih dahulu.',
                    ], 422);
                }
                $datesString = implode(', ', $normalizedDates);

                $pkg = CorporatePackage::findOrFail($validated['corporate_package_id']);
                $siblings = $pkg->siblings();

                DB::transaction(function () use ($siblings, $validated, $datesString, $pkg) {
                    foreach ($siblings as $sibling) {
                        $blocked = $sibling->blocked_dates ?? [];
                        $changed = false;

                        foreach ($blocked as &$b) {
                            if (($b['id'] ?? '') === $validated['block_id']) {
                                $b['name'] = $validated['name'];
                                $b['dates'] = $datesString;
                                $changed = true;
                            }
                        }
                        unset($b);

                        if ($changed) {
                            $sibling->blocked_dates = $blocked;
                            $sibling->save();
                        }
                    }

                    $catLabel = $pkg->categoryKey() ?: $pkg->judul;
                    \App\Models\ActivityLog::log("Mengubah detail libur paket corporate kategori " . $catLabel . ": " . $validated['name']);
                });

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
