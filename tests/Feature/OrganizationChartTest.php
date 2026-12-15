<?php

namespace Tests\Feature;

use Tests\TestCase;

class OrganizationChartTest extends TestCase
{
    private const IMAGE = 'img/struktur-organisasi-bacadulu.webp';

    public function test_organization_page_shows_the_original_chart_image(): void
    {
        $response = $this->get(route('tentang.struktur-organisasi'));

        $response->assertOk();
        $response->assertSee('Struktur Organisasi');
        $response->assertSee('Kembali ke Our Team');
        $response->assertSee(asset(self::IMAGE), false);
        $response->assertSee('width="2048"', false);
        $response->assertSee('height="1438"', false);
    }

    public function test_chart_image_exists_with_original_resolution(): void
    {
        $path = public_path(self::IMAGE);

        $this->assertFileExists($path);
        $this->assertSame([2048, 1438], array_slice(getimagesize($path), 0, 2));
    }

    public function test_team_page_links_to_the_organization_chart_once(): void
    {
        $response = $this->get(route('tentang.dewan-redaksi'));

        $response->assertOk();
        $response->assertSee('Lihat Struktur Organisasi');
        $this->assertSame(
            1,
            substr_count($response->getContent(), route('tentang.struktur-organisasi'))
        );
    }
}
