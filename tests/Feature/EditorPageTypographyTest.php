<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\PageContent;
use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 046: текст из TinyMCE на сайте выглядит как в редакторе. HTML в базе не переписывается.
class EditorPageTypographyTest extends TestCase
{
    use RefreshDatabase;

    public function test_flowerbeds_marks_editor_html_and_keeps_saved_markup(): void
    {
        $html = '<p><strong><span style="font-size: 18pt;">Первая строка</span></strong></p><p>Обычный абзац</p>';
        PageContent::where('page', 'flowerbeds')->firstOrFail()
            ->update(['category_description' => $html]);

        $page = $this->get('/napravleniya/sbornye-klumby')->assertOk()->getContent();

        $this->assertStringContainsString('rd-section rd-text editor-html', $page);
        $this->assertStringContainsString($html, $page);
        $this->assertSame($html, PageContent::where('page', 'flowerbeds')->firstOrFail()->category_description);
    }

    public function test_editor_html_css_matches_tinymce_defaults_and_drops_mockup_type(): void
    {
        $css = file_get_contents(public_path('elitvid_assets/redesign/redesign.css'));
        $this->assertNotFalse($css);

        $this->assertMatchesRegularExpression(
            '/\.editor-html\s*\{[^}]*font-size:\s*16px[^}]*line-height:\s*1\.4/s',
            $css
        );
        $this->assertDoesNotMatchRegularExpression(
            '/\.rd-page\s+\.rd-section\.rd-text\s+p\s*\{[^}]*font-size:\s*32px/s',
            $css
        );
        $this->assertDoesNotMatchRegularExpression(
            '/\.rd-page\s+\.rd-seo\s*\{[^}]*text-transform:\s*uppercase/s',
            $css
        );
        $this->assertDoesNotMatchRegularExpression(
            '/\.rd-page\s+\.rd-seo\s+strong[^{]*\{[^}]*font:\s*inherit/s',
            $css
        );
    }

    public function test_layout_busts_css_cache(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('redesign/redesign.css?v=3.83', $html);
    }

    public function test_catalog_static_and_blog_mark_editor_html_and_keep_saved_markup(): void
    {
        $html = '<p><strong>Жирная фраза</strong> обычный регистр</p>';
        PageContent::firstOrCreate(['page' => 'pots'])
            ->update(['category_description' => $html]);
        PageContent::firstOrCreate(['page' => 'directions'])
            ->update(['category_description' => $html]);
        StaticPage::create([
            'title' => 'Беседки',
            'slug' => 'besedki-tipografika',
            'content' => $html,
            'active' => true,
        ]);
        Blog::create([
            'title' => 'Статья',
            'slug' => 'statya-tipografika',
            'content' => $html,
            'active' => 1,
        ]);

        $pots = $this->get('/napravleniya/kashpo')->assertOk()->getContent();
        $this->assertStringContainsString('rd-section rd-seo editor-html', $pots);
        $this->assertStringContainsString($html, $pots);
        $this->assertSame($html, PageContent::where('page', 'pots')->firstOrFail()->category_description);
        $this->assertSame($html, PageContent::where('page', 'directions')->firstOrFail()->category_description);

        $directions = $this->get(route('directions'))->assertOk()->getContent();
        $this->assertStringContainsString('class="text editor-html"', $directions);
        $this->assertStringContainsString($html, $directions);

        $static = $this->get('/napravleniya/besedki-tipografika')->assertOk()->getContent();
        $this->assertStringContainsString('class="text editor-html"', $static);
        $this->assertStringContainsString($html, $static);

        $blog = $this->get('/blog/post/statya-tipografika')->assertOk()->getContent();
        $this->assertStringContainsString('blog editor-html', $blog);
        $this->assertStringContainsString($html, $blog);
        $this->assertSame($html, Blog::where('slug', 'statya-tipografika')->firstOrFail()->content);
    }
}
