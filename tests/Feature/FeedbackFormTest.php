<?php

namespace Tests\Feature;

use App\Mail\FeedbackMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Форма заявки (POST /send_mail): фиксирует поведение до и после обновления Laravel (спека 015).
 */
class FeedbackFormTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $override = []): array
    {
        return array_merge([
            'name' => 'Тест',
            'email' => 'test@example.com',
            'country' => '🇧🇾 +375',
            'phone' => '291112233',
            'name_corp' => 'Проверка',
            'textarea' => 'Нужны кашпо',
            'g-recaptcha-response' => 'token',
            'consent' => '1',
        ], $override);
    }

    private function captcha(bool $success): void
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => $success]),
        ]);
    }

    public function test_valid_request_is_mailed_and_saved(): void
    {
        Mail::fake();
        $this->captcha(true);

        $this->postJson('/send_mail', $this->form())
            ->assertOk()
            ->assertJson(['success' => true]);

        Mail::assertSent(FeedbackMail::class, fn (FeedbackMail $mail) => $mail->hasTo('el_vid@mail.ru'));
        $this->assertDatabaseHas('mails', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'phone' => '🇧🇾 +375291112233',
            'corporation_name' => 'Проверка',
            'message' => 'Нужны кашпо',
        ]);
    }

    public function test_email_without_at_sign_is_rejected(): void
    {
        Mail::fake();
        $this->captcha(true);

        $this->postJson('/send_mail', $this->form(['email' => 'test.example.com']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('mails', 0);
    }

    public function test_failed_captcha_is_rejected(): void
    {
        Mail::fake();
        $this->captcha(false);

        $this->postJson('/send_mail', $this->form())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('g-recaptcha-response');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('mails', 0);
    }
}
