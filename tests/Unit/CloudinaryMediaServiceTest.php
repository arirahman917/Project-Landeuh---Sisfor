<?php

namespace Tests\Unit;

use App\Services\CloudinaryMediaService;
use Tests\TestCase;

class CloudinaryMediaServiceTest extends TestCase
{
    public function test_folder_path_generates_slugged_subfolder(): void
    {
        $service = new CloudinaryMediaService('cloudinary://123:secret@alt2bswp');

        $this->assertSame(
            'landeuh-akomodasi/cabin-1',
            $service->folderPath(CloudinaryMediaService::ROOT_ACCOMMODATION, 'Cabin 1')
        );
        $this->assertSame(
            'landeuh-corporate/paket-fullboard-cabin-trekking-curug-leuwi-asih',
            $service->folderPath(
                CloudinaryMediaService::ROOT_CORPORATE,
                'Paket Fullboard Cabin + Trekking Curug Leuwi Asih'
            )
        );
    }

    public function test_extract_public_id_matches_configured_cloud_only(): void
    {
        $service = new CloudinaryMediaService('cloudinary://123:secret@alt2bswp');

        $this->assertSame(
            'ty5lyrnwljimxosm57gb',
            $service->extractPublicId('https://res.cloudinary.com/alt2bswp/image/upload/v1797491165/ty5lyrnwljimxosm57gb.webp')
        );

        $this->assertSame(
            'landeuh-akomodasi/cabin-1/sample_img',
            $service->extractPublicId('https://res.cloudinary.com/alt2bswp/image/upload/v1797491165/landeuh-akomodasi/cabin-1/sample_img.jpg')
        );

        $this->assertNull(
            $service->extractPublicId('https://res.cloudinary.com/dj6ckubpl/image/upload/v1785071160/landeuh-akomodasi/old.jpg')
        );

        $this->assertNull(
            $service->extractPublicId('images/akomodasi/cabin1/a.webp')
        );
    }
}
