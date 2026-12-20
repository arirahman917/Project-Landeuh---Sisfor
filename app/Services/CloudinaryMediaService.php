<?php

namespace App\Services;

use App\Models\Accommodation;
use App\Models\CorporatePackage;
use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Manages Cloudinary asset uploads, dynamic per-entity subfolders, renames, and cleanup.
 */
class CloudinaryMediaService
{
    public const ROOT_ACCOMMODATION = 'landeuh-akomodasi';
    public const ROOT_CORPORATE = 'landeuh-corporate';

    private ?Cloudinary $client = null;
    private ?string $cloudName = null;

    public function __construct(?string $cloudinaryUrl = null)
    {
        $url = trim((string) ($cloudinaryUrl ?? config('services.cloudinary.url') ?? env('CLOUDINARY_URL') ?? ''));
        if ($url !== '') {
            $this->client = new Cloudinary($url);
            $parsed = parse_url($url);
            $this->cloudName = isset($parsed['host']) ? (string) $parsed['host'] : null;
        }
    }

    /**
     * Build the Cloudinary dynamic folder path for a given root and entity title.
     */
    public function folderPath(string $rootFolder, string $title): string
    {
        $slug = Str::slug(trim($title));

        return trim($rootFolder, '/') . '/' . ($slug !== '' ? $slug : 'item');
    }

    /**
     * Upload an array of Laravel UploadedFile instances into the entity's subfolder,
     * falling back to local public storage if Cloudinary fails.
     *
     * @param array<int, UploadedFile> $files
     * @return array<int, string>
     */
    public function uploadUploadedFiles(array $files, string $rootFolder, string $title, string $localFallbackDir): array
    {
        $uploaded = [];
        $folder = $this->folderPath($rootFolder, $title);

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            try {
                $uploaded[] = $this->uploadSource($file->getRealPath(), $folder);
            } catch (\Throwable $e) {
                Log::error('Cloudinary upload failed: ' . $e->getMessage());
                $path = $file->store($localFallbackDir, 'public');
                $uploaded[] = 'storage/' . $path;
            }
        }

        return $uploaded;
    }

    /**
     * Upload a local file path or remote URL directly into a target Cloudinary subfolder.
     */
    public function uploadSource(string $source, string $assetFolder): string
    {
        $client = $this->requireClient();

        $result = $client->uploadApi()->upload($source, [
            'asset_folder' => $assetFolder,
            'format' => 'webp',
            'quality' => 'auto',
            'width' => 1200,
            'crop' => 'limit',
        ]);

        return (string) $result['secure_url'];
    }

    /**
     * Rename or move the entity's Cloudinary subfolder when its title changes.
     *
     * @param array<int, string> $urls
     */
    public function syncFolderOnRename(string $rootFolder, string $oldTitle, string $newTitle, array $urls = []): void
    {
        $oldFolder = $this->folderPath($rootFolder, $oldTitle);
        $newFolder = $this->folderPath($rootFolder, $newTitle);

        if ($oldFolder === $newFolder || !$this->client) {
            return;
        }

        try {
            $this->client->adminApi()->renameFolder($oldFolder, $newFolder);
            return;
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            // Source folder may not exist yet (e.g. unit had no Cloudinary uploads)
            if (stripos($msg, 'not found') !== false || stripos($msg, 'does not exist') !== false) {
                return;
            }
            Log::info("Cloudinary renameFolder fallback ({$oldFolder} -> {$newFolder}): {$msg}");
        }

        // Fallback when target folder already exists: move this entity's assets individually
        foreach ($this->extractPublicIds($urls) as $publicId) {
            try {
                $this->client->adminApi()->update($publicId, ['asset_folder' => $newFolder]);
            } catch (\Throwable $e) {
                Log::warning("Cloudinary asset move failed for {$publicId}: " . $e->getMessage());
            }
        }

        $this->deleteFolderIfEmpty($oldFolder);
    }

    /**
     * Delete removed Cloudinary assets (skipping URLs still used elsewhere) and clean up an empty subfolder.
     *
     * @param array<int, string> $removedUrls
     * @param array<int, string> $protectedUrls
     */
    public function deleteRemovedAssets(array $removedUrls, ?string $folderToCheckIfEmpty = null, array $protectedUrls = []): void
    {
        if (!$this->client) {
            return;
        }

        $protectedLookup = array_flip(array_map(fn ($u) => ltrim((string) $u, '/'), $protectedUrls));
        $candidates = [];
        foreach ($removedUrls as $url) {
            $normalized = ltrim((string) $url, '/');
            if ($normalized !== '' && !isset($protectedLookup[$normalized])) {
                $candidates[] = $normalized;
            }
        }

        $publicIds = $this->extractPublicIds($candidates);
        if (empty($publicIds)) {
            if ($folderToCheckIfEmpty) {
                $this->deleteFolderIfEmpty($folderToCheckIfEmpty);
            }
            return;
        }

        // Track actual asset_folder values before deletion so empty folders are cleaned accurately
        $foldersToCheck = [];
        if ($folderToCheckIfEmpty) {
            $foldersToCheck[$folderToCheckIfEmpty] = true;
        }

        foreach ($publicIds as $publicId) {
            try {
                $details = $this->client->adminApi()->asset($publicId);
                if (!empty($details['asset_folder'])) {
                    $foldersToCheck[(string) $details['asset_folder']] = true;
                }
            } catch (\Throwable) {
                // Asset may already be missing; proceed to batch delete attempt
            }
        }

        foreach (array_chunk($publicIds, 100) as $chunk) {
            try {
                $this->client->adminApi()->deleteAssets($chunk);
            } catch (\Throwable $e) {
                Log::warning('Cloudinary deleteAssets failed: ' . $e->getMessage());
            }
        }

        foreach (array_keys($foldersToCheck) as $folder) {
            $this->deleteFolderIfEmpty($folder);
        }
    }

    /**
     * Collect all image URLs referenced by other Accommodation and CorporatePackage records.
     *
     * @return array<int, string>
     */
    public function referencedUrlsExcluding(?int $excludeAccommodationId = null, ?int $excludeCorporatePackageId = null): array
    {
        $urls = [];

        Accommodation::query()
            ->when($excludeAccommodationId !== null, fn ($q) => $q->where('id', '!=', $excludeAccommodationId))
            ->get(['gambar'])
            ->each(function (Accommodation $item) use (&$urls) {
                foreach ((array) ($item->gambar ?? []) as $url) {
                    $urls[] = (string) $url;
                }
            });

        CorporatePackage::query()
            ->when($excludeCorporatePackageId !== null, fn ($q) => $q->where('id', '!=', $excludeCorporatePackageId))
            ->get(['gambar'])
            ->each(function (CorporatePackage $pkg) use (&$urls) {
                foreach ((array) ($pkg->gambar ?? []) as $url) {
                    $urls[] = (string) $url;
                }
            });

        return array_values(array_unique($urls));
    }

    /**
     * Extract Cloudinary public_id from a delivery URL belonging to the configured cloud.
     */
    public function extractPublicId(string $url): ?string
    {
        $parts = parse_url(trim($url));
        if (!$parts || empty($parts['host']) || empty($parts['path'])) {
            return null;
        }

        if (!str_ends_with(strtolower($parts['host']), 'cloudinary.com')) {
            return null;
        }

        if (!preg_match('#^/([^/]+)/(?:image|video|raw)/upload/(.+)$#', $parts['path'], $matches)) {
            return null;
        }

        $urlCloudName = $matches[1];
        if ($this->cloudName !== null && $urlCloudName !== $this->cloudName) {
            return null;
        }

        $tail = $matches[2];
        // Strip optional transformation/version prefix up to the v<digits>/ segment
        if (preg_match('#^(?:.+?/)?v\d+/(.+)$#', $tail, $verMatches)) {
            $tail = $verMatches[1];
        }

        // Remove file extension on the final path segment
        $withoutExt = preg_replace('/\.[^.\/]+$/', '', $tail);

        return $withoutExt !== '' ? $withoutExt : null;
    }

    /**
     * Delete a Cloudinary folder only when it has no assets and no subfolders.
     */
    public function deleteFolderIfEmpty(string $folderPath): void
    {
        if (!$this->client || trim($folderPath, '/') === '') {
            return;
        }

        try {
            $assets = $this->client->adminApi()->assetsByAssetFolder($folderPath, ['max_results' => 1]);
            if (!empty($assets['resources'])) {
                return;
            }

            $subFolders = $this->client->adminApi()->subFolders($folderPath, ['max_results' => 1]);
            if (!empty($subFolders['folders'])) {
                return;
            }

            $this->client->adminApi()->deleteFolder($folderPath);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            if (stripos($msg, 'not found') === false && stripos($msg, "can't find folder") === false) {
                Log::info("Cloudinary deleteFolderIfEmpty notice ({$folderPath}): {$msg}");
            }
        }
    }

    public function getCloudName(): ?string
    {
        return $this->cloudName;
    }

    /**
     * @param array<int, string> $urls
     * @return array<int, string>
     */
    private function extractPublicIds(array $urls): array
    {
        $ids = [];
        foreach ($urls as $url) {
            $id = $this->extractPublicId((string) $url);
            if ($id !== null) {
                $ids[] = $id;
            }
        }

        return array_values(array_unique($ids));
    }

    private function requireClient(): Cloudinary
    {
        if (!$this->client) {
            throw new \RuntimeException('CLOUDINARY_URL is not configured.');
        }

        return $this->client;
    }
}
