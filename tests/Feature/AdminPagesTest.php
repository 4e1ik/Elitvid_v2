<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\StaticPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Спека 040: раздел «Страницы» — поля страниц сайта в админке.
class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    private function as(string $role): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    private function pots(): PageContent
    {
        return PageContent::firstOrCreate(['page' => 'pots']);
    }

    private function save(PageContent $page, array $data)
    {
        return $this->put(route('admin_page_contents.update', $page), $data + ['meta_title' => 'SEO']);
    }

    public function test_manager_saves_menu_name_and_menu_image(): void
    {
        Storage::fake('public');
        $page = $this->pots();

        $this->as('manager');
        $this->save($page, [
            'menu_name' => 'Кашпо в меню',
            'menu_image' => UploadedFile::fake()->image('menu.jpg'),
            'menu_image_description' => 'Альт',
        ])->assertRedirect(route('admin_page_contents.index'));

        $page->refresh();
        $this->assertSame('Кашпо в меню', $page->menu_name);
        $this->assertSame('SEO', $page->meta_title);
        $this->assertSame('Альт', $page->menuImage()?->description_image);
        Storage::disk('public')->assertExists(str_replace('public/', '', $page->menuImage()->image));
    }

    public function test_new_menu_image_replaces_old_one(): void
    {
        Storage::fake('public');
        $page = $this->pots();
        $this->as('admin');

        $this->save($page, ['menu_image' => UploadedFile::fake()->image('first.jpg')]);
        $old = $page->refresh()->menuImage()->image;
        $this->save($page, ['menu_image' => UploadedFile::fake()->image('second.jpg')]);

        $this->assertSame(1, $page->images()->where('menu_image', true)->count());
        Storage::disk('public')->assertMissing(str_replace('public/', '', $old));
    }

    public function test_not_image_and_too_big_file_are_rejected_and_old_image_kept(): void
    {
        Storage::fake('public');
        $page = $this->pots();
        $this->as('admin');
        $this->save($page, ['menu_image' => UploadedFile::fake()->image('ok.jpg')]);
        $old = $page->refresh()->menuImage()->image;

        $this->save($page, ['menu_image' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('menu_image');
        $this->save($page, ['menu_image' => UploadedFile::fake()->image('big.jpg')->size(11 * 1024)])
            ->assertSessionHasErrors('menu_image');
        $this->save($page, ['menu_name' => str_repeat('а', 256)])->assertSessionHasErrors('menu_name');

        $this->assertSame($old, $page->refresh()->menuImage()?->image);
    }

    public function test_viewer_cannot_save_and_unknown_page_is_404(): void
    {
        $page = $this->pots();

        $this->as('viewer');
        $this->save($page, ['menu_name' => 'Взлом'])->assertSessionHas('error');
        $this->assertNull($page->refresh()->menu_name);

        $this->as('admin');
        $this->put(route('admin_page_contents.update', 999999), ['menu_name' => 'x'])->assertNotFound();
    }

    public function test_edit_form_has_menu_fields(): void
    {
        $this->as('admin')->get(route('admin_page_contents.edit', $this->pots()))
            ->assertOk()
            ->assertSee('name="menu_image"', false)
            ->assertSee('name="menu_name"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="title"', false)
            ->assertSee('name="subtitle"', false)
            ->assertSee('name="main_image"', false);
    }

    public function test_manager_saves_header_and_main_image_replaces_old_one(): void
    {
        Storage::fake('public');
        $page = $this->pots();
        $this->as('manager');

        $this->save($page, [
            'title' => 'Кашпо<br>шапка',
            'subtitle' => 'Подзаголовок',
            'main_image' => UploadedFile::fake()->image('hero1.jpg'),
            'main_image_description' => 'Альт шапки',
        ])->assertRedirect(route('admin_page_contents.index'));
        $old = $page->refresh()->mainImage()->image;
        $this->save($page, ['main_image' => UploadedFile::fake()->image('hero2.jpg')]);

        $page->refresh();
        $this->assertNull($page->title, 'пустое поле в форме очищает H1');
        $this->assertSame(1, $page->images()->where('main_image', true)->count());
        Storage::disk('public')->assertMissing(str_replace('public/', '', $old));
    }

    public function test_header_fields_validation(): void
    {
        $page = $this->pots();
        $this->as('admin');

        $this->save($page, ['main_image' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('main_image');
        $this->save($page, ['title' => str_repeat('а', 5001), 'subtitle' => str_repeat('а', 5001)])
            ->assertSessionHasErrors(['title', 'subtitle']);
        $this->as('viewer');
        $this->save($page, ['title' => 'Взлом'])->assertSessionHas('error');
        $this->assertNull($page->refresh()->title);
    }

    public function test_one_list_shows_site_and_static_pages(): void
    {
        $this->pots();
        $static = StaticPage::create(['title' => 'Ротонды', 'slug' => 'kamennye-rotondy-kolonny', 'active' => true]);
        $deleteForm = 'action="'.route('static_pages.destroy', $static).'"';

        $this->as('admin')->get(route('admin_page_contents.index'))->assertOk()
            ->assertSee('Страницы')
            ->assertSee('Кашпо')
            ->assertSee('Ротонды')
            ->assertSee('Страница сайта')
            ->assertSee('Создана в админке')
            ->assertSee(route('admin_page_contents.edit', $this->pots()), false)
            ->assertSee(route('static_pages.edit', $static), false)
            ->assertSee($deleteForm, false)
            ->assertSee(route('static_pages.create'), false)
            ->assertSeeInOrder(['Главная страница', 'Кашпо', 'Ротонды']);

        $this->as('manager')->get(route('admin_page_contents.index'))->assertOk()
            ->assertDontSee($deleteForm, false)
            ->assertSee(route('static_pages.create'), false);

        $this->as('viewer')->get(route('admin_page_contents.index'))->assertOk()
            ->assertSee('Ротонды')
            ->assertDontSee($deleteForm, false)
            ->assertDontSee(route('static_pages.create'), false);
    }

    public function test_site_page_has_no_delete_button(): void
    {
        $this->pots();

        $this->as('admin')->get(route('admin_page_contents.index'))->assertOk()
            ->assertDontSee('name="_method" value="DELETE"', false);
    }

    public function test_old_static_pages_list_redirects_to_common_list(): void
    {
        $this->as('manager')->get(route('static_pages.index'))
            ->assertRedirect(route('admin_page_contents.index'));
    }

    public function test_admin_menu_has_one_pages_item(): void
    {
        $this->as('admin')->get(route('admin'))->assertOk()
            ->assertSee('</span>Страницы</a>', false)
            ->assertDontSee('Контент страниц')
            ->assertDontSee('href="'.route('static_pages.index').'"', false);
    }

    // FR-010: поля меню только у страниц с плиткой направлений.
    public function test_menu_fields_only_on_pages_with_tile(): void
    {
        $main = PageContent::firstOrCreate(['page' => 'main']);
        $rotunda = StaticPage::create(['title' => 'Ротонды', 'slug' => 'kamennye-rotondy-kolonny', 'active' => true]);
        $maf = StaticPage::create(['title' => 'МАФ', 'slug' => 'malye-arhitekturnye-formy', 'active' => true]);

        $this->as('admin')->get(route('admin_page_contents.edit', $main))->assertOk()
            ->assertSee('name="title"', false)
            ->assertDontSee('name="menu_name"', false)
            ->assertDontSee('name="menu_image"', false);
        $this->get(route('static_pages.edit', $rotunda))->assertOk()
            ->assertSee('name="menu_name"', false)
            ->assertSee('name="menu_image"', false);
        $this->get(route('static_pages.edit', $maf))->assertOk()
            ->assertDontSee('name="menu_name"', false)
            ->assertDontSee('name="menu_image"', false);
        $this->get(route('static_pages.create'))->assertOk()
            ->assertDontSee('name="menu_name"', false)
            ->assertDontSee('name="menu_image"', false);
    }

    public function test_menu_fields_sent_for_page_without_tile_are_not_saved(): void
    {
        Storage::fake('public');
        $main = PageContent::firstOrCreate(['page' => 'main']);
        $maf = StaticPage::create(['title' => 'МАФ', 'slug' => 'malye-arhitekturnye-formy', 'menu_name' => 'МАФ', 'active' => true]);
        $menu = ['menu_name' => 'Чужое', 'menu_image' => UploadedFile::fake()->image('m.jpg')];

        $this->as('manager');
        $this->save($main, $menu)->assertSessionHasNoErrors();
        $this->put(route('static_pages.update', $maf), $menu + ['title' => 'МАФ'])->assertSessionHasNoErrors();

        $this->assertNull($main->fresh()->menu_name);
        $this->assertSame(0, $main->images()->where('menu_image', true)->count());
        $this->assertSame('МАФ', $maf->fresh()->menu_name);
        $this->assertSame(0, $maf->images()->where('menu_image', true)->count());
    }

    public function test_static_page_is_created_without_menu_fields(): void
    {
        Storage::fake('public');

        $this->as('manager')->post(route('static_pages.store'), [
            'title' => 'Новая страница',
            'subtitle' => 'Подзаголовок',
            'content' => 'Главный текст страницы',
            'meta_title' => 'Новая',
            'meta_description' => 'Описание новой страницы',
            'main_image' => UploadedFile::fake()->image('main.jpg'),
        ])->assertSessionHasNoErrors();

        $page = StaticPage::where('title', 'Новая страница')->firstOrFail();
        $this->assertNull($page->menu_name);
    }
}
