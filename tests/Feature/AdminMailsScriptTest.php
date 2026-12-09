<?php

namespace Tests\Feature;

use App\Models\Mail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Скрипт страницы «Заявки» не вызывает jQuery раньше его подключения (спека 042).
 */
class AdminMailsScriptTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_script_does_not_use_jquery_before_it_is_loaded(): void
    {
        Mail::create([
            'name' => 'Тест', 'email' => 't@example.com', 'phone' => '1',
            'corporation_name' => '', 'message' => 'Текст', 'file' => '',
        ]);

        $html = $this->actingAs(User::factory()->create(['role' => 'manager']))
            ->get(route('admin_mails.index'))
            ->assertOk()
            ->assertSee('mail-toggle-details', false)
            ->getContent();

        $jquery = strpos($html, 'jquery.min.js');
        $this->assertNotFalse($jquery);
        $this->assertStringNotContainsString('$(function', substr($html, 0, $jquery));
    }
}
