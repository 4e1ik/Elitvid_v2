<?php

namespace Tests\Feature;

use App\Models\Flower;
use App\Models\FlowerGroup;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 038: группы цветов — строки списка «Цветы»; название только для админки.
class FlowerGroupsAdminTest extends TestCase
{
    use RefreshDatabase;

    private function as(string $role): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    private function groupWithFlower(): FlowerGroup
    {
        $group = FlowerGroup::create(['name' => 'Розы']);
        $product = Product::create(['name' => 'Роза', 'slug' => 'roza', 'product_type' => 'flower', 'active' => true]);
        Flower::create(['product_id' => $product->id, 'flower_group_id' => $group->id]);

        return $group;
    }

    public function test_manager_creates_and_renames_group(): void
    {
        $this->as('manager')->get(route('admin_flower_groups.create'))->assertOk();
        $this->post(route('admin_flower_groups.store'), ['name' => 'Ромашки'])
            ->assertRedirect(route('admin_flowers.index'));

        $group = FlowerGroup::firstOrFail();
        $this->assertSame('Ромашки', $group->name);
        $this->get(route('admin_flowers.index'))->assertSee('Ромашки');

        $this->get(route('admin_flower_groups.edit', $group))->assertOk()->assertSee('Ромашки');
        $this->put(route('admin_flower_groups.update', $group), ['name' => 'Хризантемы'])
            ->assertRedirect(route('admin_flowers.index'));
        $this->assertSame('Хризантемы', $group->fresh()->name);
    }

    public function test_admin_deletes_only_empty_group(): void
    {
        $full = $this->groupWithFlower();
        $empty = FlowerGroup::create(['name' => 'Пустая']);

        $this->as('admin')->delete(route('admin_flower_groups.destroy', $full))
            ->assertRedirect(route('admin_flowers.index'))
            ->assertSessionHas('error');
        $this->assertNotNull($full->fresh());

        $this->delete(route('admin_flower_groups.destroy', $empty))->assertSessionHas('success');
        $this->assertNull($empty->fresh());
    }

    public function test_guest_viewer_manager_limits(): void
    {
        $group = FlowerGroup::create(['name' => 'Пустая']);

        $this->get(route('admin_flower_groups.create'))->assertRedirect(route('login'));
        $this->post(route('admin_flower_groups.store'), ['name' => 'X'])->assertRedirect(route('login'));

        $this->as('viewer')->get(route('admin_flower_groups.edit', $group))->assertOk();
        $this->post(route('admin_flower_groups.store'), ['name' => 'X'])->assertSessionHas('error');
        $this->put(route('admin_flower_groups.update', $group), ['name' => 'X'])->assertSessionHas('error');
        $this->as('manager')->delete(route('admin_flower_groups.destroy', $group))->assertSessionHas('error');

        $this->assertSame(1, FlowerGroup::count());
        $this->assertSame('Пустая', $group->fresh()->name);
    }

    public function test_invalid_name_is_rejected_and_html_escaped(): void
    {
        $this->as('admin');
        $this->post(route('admin_flower_groups.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->post(route('admin_flower_groups.store'), ['name' => str_repeat('a', 256)])->assertSessionHasErrors('name');
        $this->assertSame(0, FlowerGroup::count());

        FlowerGroup::create(['name' => '<b>x</b>']);
        $this->get(route('admin_flowers.index'))->assertDontSee('<b>x</b>', false);
        $this->get(route('admin_flower_groups.edit', ['flowerGroup' => 999]))->assertNotFound();
    }
}
