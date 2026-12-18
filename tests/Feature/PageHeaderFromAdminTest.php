<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Спека 040, US2: H1, подзаголовок и главная картинка страниц сайта из админки.
class PageHeaderFromAdminTest extends TestCase
{
    use RefreshDatabase;

    private function page(string $key, array $fields = [], ?string $mainImage = null): PageContent
    {
        $page = PageContent::firstOrCreate(['page' => $key]);
        $page->update($fields);
        if ($mainImage) {
            Storage::disk('public')->put('images/'.$mainImage, 'x');
            $page->images()->create(['image' => 'public/images/'.$mainImage, 'main_image' => true]);
        }

        return $page;
    }

    public function test_pots_header_comes_from_admin(): void
    {
        Storage::fake('public');
        $this->page('pots', ['title' => 'Кашпо<br>тест', 'subtitle' => 'Подзаголовок из админки'], 'pots-hero-new.webp');

        $this->get(route('pots'))->assertOk()
            ->assertSee('<h1>Кашпо<br>тест</h1>', false)
            ->assertSee('Подзаголовок из админки')
            ->assertSee("--rd-hero-photo: url('".asset('storage/images/pots-hero-new.webp').'?v='.Storage::disk('public')->lastModified('images/pots-hero-new.webp')."')", false)
            ->assertDontSee('<h1>Вазоны и кашпо</h1>', false);
    }

    public function test_pots_header_stays_as_before_without_admin_data(): void
    {
        $this->get(route('pots'))->assertOk()
            ->assertSee('<h1>Вазоны и кашпо</h1>', false)
            ->assertSee('Работаем по индивидуальным размерам')
            ->assertDontSee('--rd-hero-photo', false);
    }

    public function test_main_image_without_file_is_ignored(): void
    {
        $page = $this->page('pots');
        $page->images()->create(['image' => 'public/images/gone.webp', 'main_image' => true]);

        $this->get(route('pots'))->assertOk()->assertDontSee('--rd-hero-photo', false);
    }

    public function test_collection_page_header_comes_from_admin_or_default(): void
    {
        $this->get(route('round_pots'))->assertOk()
            ->assertSee('<h1>Круглые кашпо</h1>', false)
            ->assertDontSee('--rd-hero-photo', false);

        Storage::fake('public');
        $this->page('round_pots', ['title' => 'Круглые из админки', 'subtitle' => 'Текст коллекции'], 'round-new.webp');

        $this->get(route('round_pots'))->assertOk()
            ->assertSee('<h1>Круглые из админки</h1>', false)
            ->assertSee('Текст коллекции')
            ->assertSee('storage/images/round-new.webp', false);
    }

    public function test_home_header_comes_from_admin(): void
    {
        Storage::fake('public');
        $this->page('main', ['title' => 'Главная из админки'], 'main-new.webp');

        $this->get(route('home'))->assertOk()
            ->assertSee('<h1>Главная из админки</h1>', false)
            ->assertSee('storage/images/main-new.webp', false);
    }

    public function test_decorations_old_layout_uses_admin_image(): void
    {
        Storage::fake('public');
        $this->page('decorations', ['title' => 'Декор из админки'], 'decor-new.webp');

        $this->get(route('decorations'))->assertOk()
            ->assertSee('<h1>Декор из админки</h1>', false)
            ->assertSee('src="'.asset('storage/images/decor-new.webp').'?v='.Storage::disk('public')->lastModified('images/decor-new.webp').'"', false)
            ->assertDontSee('imgs/decorations.webp', false);
    }

    public function test_bollards_page_content_title_wins_over_static_page(): void
    {
        StaticPage::create(['title' => 'Из статической', 'slug' => 'bollards_and_fencing', 'active' => true]);

        $this->get(route('bollards_and_fencing'))->assertOk()->assertSee('<h1>Из статической</h1>', false);

        $this->page('bollards_and_fencing', ['title' => 'Из страницы сайта']);

        $this->get(route('bollards_and_fencing'))->assertOk()->assertSee('<h1>Из страницы сайта</h1>', false);
    }
}
