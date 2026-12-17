<?php

namespace Tests\Feature;

use App\Support\HostingerEnv;
use Tests\TestCase;

class HostingerEnvTest extends TestCase
{
    public function test_reads_prefixed_keys_and_handles_spaces_quotes_and_comments(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'env_test_');
        $this->assertNotFalse($tempFile);

        try {
            file_put_contents($tempFile, implode("\n", [
                '# Commented GOOGLE_CLIENT_ID=ignored',
                'APP_NAME="Landeuh"',
                'GOOGLE_CLIENT_ID= 1017652553991-new.apps.googleusercontent.com',
                "GOOGLE_CLIENT_SECRET='GOCSPX-secret-value'",
                'GOOGLE_REDIRECT_URI="https://landeuhvillage.com/auth/google/callback"',
                'GOOGLE_EMPTY=',
            ]));

            $parsed = HostingerEnv::readPrefixedKeys($tempFile, 'GOOGLE_');

            $this->assertSame([
                'GOOGLE_CLIENT_ID' => '1017652553991-new.apps.googleusercontent.com',
                'GOOGLE_CLIENT_SECRET' => 'GOCSPX-secret-value',
                'GOOGLE_REDIRECT_URI' => 'https://landeuhvillage.com/auth/google/callback',
            ], $parsed);
        } finally {
            @unlink($tempFile);
        }
    }

    public function test_resolve_from_disk_prefers_newest_file_when_enabled(): void
    {
        $older = tempnam(sys_get_temp_dir(), 'env_old_');
        $newer = tempnam(sys_get_temp_dir(), 'env_new_');
        $this->assertNotFalse($older);
        $this->assertNotFalse($newer);

        try {
            file_put_contents($older, "GOOGLE_CLIENT_ID=510581774241-old\nGOOGLE_REDIRECT_URI=https://old.test/cb\n");
            file_put_contents($newer, "GOOGLE_CLIENT_ID=1017652553991-new\n");

            touch($older, time() - 120);
            touch($newer, time());

            // Pass $newer first in candidate array to confirm mtime sorting overrides array order.
            $resolved = HostingerEnv::resolveFromDisk('GOOGLE_', true, [$newer, $older]);

            $this->assertSame('1017652553991-new', $resolved['GOOGLE_CLIENT_ID']);
            $this->assertSame('https://old.test/cb', $resolved['GOOGLE_REDIRECT_URI']);
        } finally {
            @unlink($older);
            @unlink($newer);
        }
    }
}
