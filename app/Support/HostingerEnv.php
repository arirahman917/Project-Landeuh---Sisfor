<?php

namespace App\Support;

class HostingerEnv
{
    /**
     * Default disk .env candidate paths checked on Hostinger shared hosting.
     *
     * @return array<int, string>
     */
    public static function defaultCandidates(): array
    {
        $parentDir = dirname(base_path());

        return [
            base_path('.env'),
            $parentDir . DIRECTORY_SEPARATOR . 'hbuilds' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env',
            $parentDir . DIRECTORY_SEPARATOR . '.builds' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env',
        ];
    }

    /**
     * Resolve environment variables with a given prefix directly from disk .env files,
     * bypassing stale LiteSpeed/FastCGI process environments on shared hosting.
     *
     * @param  string  $prefix  Variable prefix to match (e.g. 'MIDTRANS_' or 'GOOGLE_').
     * @param  bool  $preferNewestFile  When true, sort existing files by modification time so the latest edit wins.
     * @param  array<int, string>|null  $candidates  Optional custom file list (primarily for testing).
     * @return array<string, string>
     */
    public static function resolveFromDisk(string $prefix, bool $preferNewestFile = false, ?array $candidates = null): array
    {
        $existing = self::orderedExistingCandidates($preferNewestFile, $candidates);

        $merged = [];
        foreach ($existing as $path) {
            $merged = array_merge($merged, self::readPrefixedKeys($path, $prefix));
        }

        return $merged;
    }

    /**
     * Sort existing readable candidate files (oldest to newest when $preferNewestFile is true).
     *
     * @param  array<int, string>|null  $candidates
     * @return array<int, string>
     */
    public static function orderedExistingCandidates(bool $preferNewestFile = true, ?array $candidates = null): array
    {
        $list = $candidates ?? self::defaultCandidates();
        $existing = array_values(array_filter($list, fn (string $path): bool => is_file($path) && is_readable($path)));

        if ($preferNewestFile && count($existing) > 1) {
            usort($existing, static function (string $a, string $b): int {
                $mtimeCmp = ((int) @filemtime($a)) <=> ((int) @filemtime($b));
                return $mtimeCmp !== 0 ? $mtimeCmp : strcmp($a, $b);
            });
        }

        return $existing;
    }

    /**
     * Parse non-empty variables matching a given prefix from an .env file.
     *
     * @return array<string, string>
     */
    public static function readPrefixedKeys(string $path, string $prefix): array
    {
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }

        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return [];
        }

        $quotedPrefix = preg_quote($prefix, '/');
        $pattern = '/^(' . $quotedPrefix . '[A-Z0-9_]+)\s*=\s*(.*)$/';
        $result = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            if (preg_match($pattern, $trimmed, $matches)) {
                $val = trim($matches[2]);
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                }
                if ($val !== '') {
                    $result[$matches[1]] = $val;
                }
            }
        }

        return $result;
    }
}
