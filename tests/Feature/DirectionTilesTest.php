<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\StaticPage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Спека 040, US1: плитки направлений берут картинку меню и название в меню из админки.
class DirectionTilesTest extends TestCase
{
    use RefreshDatabase;

    private function menuImage(Model $page, string $file, ?string $alt = null, bool $withFile = true): void
    {
        if ($withFile) {
            Storage::disk('public')->put('images/'.$file, 'x');
        }
        $page->images()->create(['image' => 'public/images/'.$file, 'menu_image' => true, 'description_image' => $alt]);
    }

    public function test_static_page_menu_image_shows_in_tile_on_home_and_directions(): void
    {
        Storage::fake('public');
        $page = StaticPage::create(['title' => 'Ротонды', 'slug' => 'kamennye-rotondy-kolonny', 'active' => true]);
        $this->menuImage($page, 'rotunda-new.webp');

        foreach ([route('home'), route('directions')] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('storage/images/rotunda-new.webp', false)
                ->assertDontSee('redesign/images/rotunda.webp', false);
        }
    }

    public function test_page_content_menu_name_image_and_alt_show_in_tile(): void
    {
        Storage::fake('public');
        $pots = PageContent::firstOrCreate(['page' => 'pots']);
        $pots->update(['menu_name' => 'Кашпо из админки']);
        $this->menuImage($pots, 'pots-new.webp', 'Альт кашпо');

        $this->get(route('home'))->assertOk()
            ->assertSee('Кашпо из админки')
            ->assertSee('storage/images/pots-new.webp', false)
            ->assertSee('alt="Альт кашпо"', false)
            ->assertDontSee('redesign/images/pots.webp', false);
    }

    public function test_tiles_stay_as_before_without_admin_data(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('redesign/images/rotunda.webp', false)
            ->assertSee('redesign/images/pots.webp', false)
            ->assertSee('Ротонды и колоннады')
            ->assertSee('Кашпо');
    }

    public function test_missing_file_falls_back_to_default_picture(): void
    {
        Storage::fake('public');
        $pots = PageContent::firstOrCreate(['page' => 'pots']);
        $this->menuImage($pots, 'gone.webp', withFile: false);

        $this->get(route('home'))->assertOk()
            ->assertSee('redesign/images/pots.webp', false)
            ->assertDontSee('storage/images/gone.webp', false);
    }

    public function test_no_page_content_record_does_not_break_tiles(): void
    {
        PageContent::where('page', 'pots')->delete();

        $this->get(route('directions'))->assertOk()->assertSee('redesign/images/pots.webp', false);
    }
}
