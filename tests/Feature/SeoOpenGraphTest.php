<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Product;
use App\Models\StaticPage;
use App\Models\Urn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Спека 030: Open Graph, JSON-LD Organization и BreadcrumbList.
class SeoOpenGraphTest extends TestCase
{
    use RefreshDatabase;

    // спека 031: без файла на диске вместо фото показывается заглушка — кладём файлы на фейковый диск
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function urn(string $name, string $slug): Product
    {
        $product = Product::create(['name' => $name, 'slug' => $slug, 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $product->id, 'material' => 'бетон', 'data' => []]);
        Storage::disk('public')->put("images/$slug.webp", 'x');
        $product->images()->create(['image' => "public/images/$slug.webp", 'main_image' => true]);

        return $product;
    }

    private function og(string $html, string $property): ?string
    {
        return preg_match('/<meta property="og:'.$property.'" content="([^"]*)">/', $html, $m) ? html_entity_decode($m[1]) : null;
    }

    /** @return list<array<string, mixed>> */
    private function jsonLd(string $html, string $type): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $all = array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $m[1]);

        return array_values(array_filter($all, fn ($d) => ($d['@type'] ?? null) === $type));
    }

    private function hero(string $file): string
    {
        return asset("/elitvid_assets/redesign/images/$file");
    }

    // US1
    public function test_home_has_full_open_graph(): void
    {
        $html = $this->get('/?utm_source=x')->assertOk()->getContent();

        preg_match('#<title>\s*(.*?)\s*</title>#s', $html, $title);
        $this->assertSame('website', $this->og($html, 'type'));
        $this->assertSame('Elitvid', $this->og($html, 'site_name'));
        $this->assertSame('ru_RU', $this->og($html, 'locale'));
        $this->assertSame(html_entity_decode($title[1]), $this->og($html, 'title'));
        $this->assertNotEmpty($this->og($html, 'description'));
        $this->assertSame(url('/'), $this->og($html, 'url'));
        $this->assertSame($this->hero('hero.webp'), $this->og($html, 'image'));
    }

    public function test_section_pages_use_their_header_photo(): void
    {
        $pages = [
            '/napravleniya' => 'catalog-hero.webp',
            '/blog' => 'blog-hero.webp',
            '/napravleniya/kashpo' => 'pots-hero.webp',
            '/napravleniya/kashpo/kvadratnye-i-pryamougolnye' => 'square-pots-hero.webp',
            '/napravleniya/skami/lines' => 'lines-hero.webp',
            '/napravleniya/urny' => 'urns-hero.webp',
        ];
        foreach ($pages as $path => $file) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame($this->hero($file), $this->og($html, 'image'), $path);
        }
    }

    public function test_product_uses_its_photo(): void
    {
        $this->urn('TITAN', 'titan');
        $html = $this->get(route('show_urn_product', ['slug' => 'titan']))->getContent();
        $this->assertSame(
            asset('storage/images/titan.webp').'?v='.Storage::disk('public')->lastModified('images/titan.webp'),
            $this->og($html, 'image')
        );
    }

    public function test_static_page_and_blog_post_use_their_photo(): void
    {
        $page = StaticPage::create(['title' => 'Ротонды', 'slug' => 'rotondy', 'menu_name' => 'Ротонды', 'content' => '', 'active' => true]);
        $page->images()->create(['image' => 'public/images/rotonda.webp', 'main_image' => true]);
        $blog = Blog::create(['title' => 'Статья', 'slug' => 'statya', 'content' => '', 'active' => 1]);
        $blog->images()->create(['image' => 'public/images/statya.webp', 'main_image' => true]);

        $this->assertSame(asset('storage/images/rotonda.webp'), $this->og($this->get('/napravleniya/rotondy')->getContent(), 'image'));
        $this->assertSame(asset('storage/images/statya.webp'), $this->og($this->get('/blog/post/statya')->getContent(), 'image'));
    }

    public function test_not_found_page_has_no_og_url(): void
    {
        $html = $this->get('/napravleniya/nesushhestvuet')->assertNotFound()->getContent();

        $this->assertNull($this->og($html, 'url'));
    }

    // US2
    public function test_organization_markup_once_per_page(): void
    {
        $this->urn('TITAN', 'titan');

        foreach (['/', route('show_urn_product', ['slug' => 'titan'])] as $url) {
            $orgs = $this->jsonLd($this->get($url)->getContent(), 'Organization');
            $this->assertCount(1, $orgs, $url);
            $org = $orgs[0];
            $this->assertSame('Elitvid', $org['name']);
            $this->assertSame(url('/'), $org['url']);
            $this->assertStringEndsWith('logo.svg', $org['logo']);
            $this->assertSame('el_vid@mail.ru', $org['email']);
            $this->assertSame(
                ['+79104184777', '+79190409605', '+375297665012', '+375297034014'],
                array_column($org['contactPoint'], 'telephone'),
            );
        }
    }

    // US3
    public function test_collection_has_breadcrumb_list(): void
    {
        $lists = $this->jsonLd($this->get('/napravleniya/skami/lines')->getContent(), 'BreadcrumbList');

        $this->assertCount(1, $lists);
        $items = $lists[0]['itemListElement'];
        $this->assertSame(range(1, count($items)), array_column($items, 'position'));
        $this->assertSame('Главная', $items[0]['name']);
        $this->assertSame('Коллекция Lines', end($items)['name']);
        $this->assertSame(route('lines_benches'), end($items)['item']);
        foreach ($items as $item) {
            $this->assertStringStartsWith('http', $item['item']);
        }
    }

    public function test_home_has_no_breadcrumb_list(): void
    {
        $this->assertSame([], $this->jsonLd($this->get('/')->getContent(), 'BreadcrumbList'));
    }

    public function test_script_tag_in_title_does_not_break_markup(): void
    {
        Blog::create(['title' => 'Опасно</script><script>alert(1)</script>', 'slug' => 'xss', 'content' => '', 'active' => 1]);

        $html = $this->get('/blog/post/xss')->assertOk()->getContent();
        $lists = $this->jsonLd($html, 'BreadcrumbList');

        $this->assertSame('Опасно</script><script>alert(1)</script>', end($lists[0]['itemListElement'])['name']);
        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }
}
