<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 035: в sitemap только HTML-страницы — 200 и канонические.
class SitemapTest extends TestCase
{
    use RefreshDatabase;

    /** @return list<string> */
    private function locs(): array
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);

        return $m[1];
    }

    public function test_sitemap_has_no_pdf(): void
    {
        $locs = $this->locs();

        $this->assertNotEmpty($locs);
        $this->assertSame([], array_values(array_filter($locs, fn ($loc) => str_ends_with(strtolower($loc), '.pdf'))));
    }

    public function test_every_sitemap_url_is_canonical_html_page(): void
    {
        foreach ($this->locs() as $loc) {
            $this->assertStringStartsWith(url('/'), $loc);

            $response = $this->get($loc);
            $response->assertOk();
            $this->assertStringContainsString('text/html', (string) $response->headers->get('Content-Type'), $loc);
            $response->assertSee('<link rel="canonical" href="'.$loc.'"', false);
        }
    }
}
