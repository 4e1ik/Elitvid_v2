<?php

namespace Tests\Feature;

use App\Mail\FeedbackMail;
use App\Models\Mail as MailModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Файлы заявок: закрытый диск, выдача только admin и manager (спека 041, US1).
 */
class MailAttachmentAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);
    }

    private function send(string $fileName): MailModel
    {
        $this->post('/send_mail', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'country' => '+375',
            'phone' => '291112233',
            'g-recaptcha-response' => 'token',
            'consent' => '1',
            'file' => UploadedFile::fake()->create($fileName, 10, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk();

        return MailModel::latest('id')->first();
    }

    private function mailWithFile(string $path = 'files/'.'abcdefghijabcdefghijabcdefghijabcdefghij/ТЗ (1).pdf'): MailModel
    {
        Storage::disk('local')->put($path, 'pdf');

        return MailModel::create([
            'name' => 'Тест', 'email' => 't@example.com', 'phone' => '1',
            'corporation_name' => '', 'message' => '', 'file' => $path,
        ]);
    }

    public function test_uploaded_file_is_stored_privately_in_random_folder(): void
    {
        $mail = $this->send('ТЗ (1).pdf');

        $this->assertMatchesRegularExpression('#^files/[A-Za-z0-9]{40}/ТЗ \(1\)\.pdf$#u', $mail->file);
        Storage::disk('local')->assertExists($mail->file);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_same_file_names_do_not_collide(): void
    {
        $first = $this->send('ТЗ.pdf');
        $second = $this->send('ТЗ.pdf');

        $this->assertNotSame($first->file, $second->file);
        Storage::disk('local')->assertExists([$first->file, $second->file]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $mail = $this->mailWithFile();

        $this->get(route('admin_mails.file', $mail))->assertRedirect(route('login'));
    }

    public function test_viewer_does_not_get_file(): void
    {
        $mail = $this->mailWithFile();

        // role.access отказывает редиректом назад с сообщением, как во всей админке
        $this->actingAs(User::factory()->create(['role' => 'viewer']))
            ->get(route('admin_mails.file', $mail))
            ->assertRedirect()
            ->assertSessionHas('error')
            ->assertHeaderMissing('Content-Disposition');
    }

    public function test_manager_and_admin_download_with_original_name(): void
    {
        $mail = $this->mailWithFile();

        foreach (['manager', 'admin'] as $role) {
            $response = $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('admin_mails.file', $mail));
            $response->assertOk();
            $this->assertStringContainsString('(1).pdf', $response->headers->get('Content-Disposition'));
        }
    }

    public function test_missing_file_is_not_found(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $withoutFile = MailModel::create([
            'name' => 'Т', 'email' => 't@example.com', 'phone' => '1',
            'corporation_name' => '', 'message' => '', 'file' => '',
        ]);
        $deleted = $this->mailWithFile();
        Storage::disk('local')->delete($deleted->file);

        $this->actingAs($admin)->get(route('admin_mails.file', $withoutFile))->assertNotFound();
        $this->actingAs($admin)->get(route('admin_mails.file', $deleted))->assertNotFound();
    }

    public function test_old_public_route_is_gone(): void
    {
        Storage::disk('public')->put('files/ТЗ.pdf', 'pdf');

        $this->assertFalse(Route::has('mail_attachment.show'));
        $this->get('/storage/files/ТЗ.pdf')->assertNotFound();
    }

    public function test_feedback_mail_attaches_file_with_original_name(): void
    {
        $mail = $this->mailWithFile();

        $attachments = (new FeedbackMail(['file' => $mail->file]))->attachments();

        $this->assertCount(1, $attachments);
        $this->assertSame('ТЗ (1).pdf', $attachments[0]->as);
    }

    public function test_command_moves_old_public_files(): void
    {
        Storage::disk('public')->put('files/old.pdf', 'old');
        Storage::disk('public')->put('files/orphan.pdf', 'orphan');
        $mail = MailModel::create([
            'name' => 'Т', 'email' => 't@example.com', 'phone' => '1',
            'corporation_name' => '', 'message' => '', 'file' => 'files/old.pdf',
        ]);

        $this->artisan('mails:secure-files')->assertSuccessful();
        $this->artisan('mails:secure-files')->expectsOutput('Перенесено файлов: 0');

        $this->assertSame([], Storage::disk('public')->allFiles('files'));
        $mail->refresh();
        $this->assertMatchesRegularExpression('#^files/[A-Za-z0-9]{40}/old\.pdf$#', $mail->file);
        $this->assertSame('old', Storage::disk('local')->get($mail->file));
        $this->assertCount(1, array_filter(
            Storage::disk('local')->allFiles('files'),
            fn (string $path) => str_ends_with($path, '/orphan.pdf'),
        ));
    }
}
