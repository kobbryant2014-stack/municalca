<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\News;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_include_security_and_seo_metadata(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy')
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('Municipalidad Provincial de Calca');

        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, 'https://wa.me/51991320821'));
        $this->assertStringNotContainsString('https://wa.me/51944044961', $content);
        $this->assertStringContainsString('href="tel:+51944044961"', $content);
    }

    public function test_sitemap_robots_privacy_and_custom_not_found_page_are_available(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee(route('sitemap'));

        $this->get(route('privacy'))->assertOk()->assertSee('Política de privacidad');
        $this->get('/pagina-que-no-existe')->assertNotFound()->assertSee('No encontramos esa página');
    }

    public function test_admin_pages_are_not_publicly_accessible(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertHeader('Cache-Control')
            ->assertSee('noindex,nofollow,noarchive', false);
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_contact_requires_consent_rejects_honeypot_and_sanitizes_text(): void
    {
        $payload = [
            'name' => '<b>María Pérez</b>',
            'email' => 'CIUDADANA@example.com',
            'phone' => '+51 987 654 321',
            'subject' => '<script>alert(1)</script> Consulta vecinal',
            'message' => '<b>Necesito orientación</b>',
        ];

        $this->post(route('contact.send'), $payload)->assertSessionHasErrors('privacy_accepted');
        $this->assertDatabaseCount('contact_messages', 0);

        $this->post(route('contact.send'), [
            ...$payload,
            'privacy_accepted' => '1',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');
        $this->assertDatabaseCount('contact_messages', 0);

        $this->post(route('contact.send'), [...$payload, 'privacy_accepted' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $message = ContactMessage::firstOrFail();
        $this->assertSame('María Pérez', $message->name);
        $this->assertSame('ciudadana@example.com', $message->email);
        $this->assertSame('alert(1) Consulta vecinal', $message->subject);
        $this->assertSame('Necesito orientación', $message->message);
        $this->assertNotNull($message->privacy_accepted_at);
    }

    public function test_admin_uploads_reject_fake_images_and_remove_replaced_files(): void
    {
        Storage::fake('public');
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('admin.content.store', 'news'), [
            'title' => 'Noticia insegura',
            'category' => 'Institucional',
            'body' => 'Contenido de prueba',
            'image_path' => UploadedFile::fake()->createWithContent('imagen.jpg', '<?php echo "x";'),
            'is_published' => '1',
        ])->assertSessionHasErrors('image_path');

        $this->assertDatabaseMissing('news', ['title' => 'Noticia insegura']);

        Storage::disk('public')->put('news/anterior.jpg', 'old-image');
        $news = News::create([
            'user_id' => $admin->id,
            'title' => 'Noticia editable',
            'slug' => 'noticia-editable',
            'category' => 'Institucional',
            'body' => 'Contenido original',
            'image_path' => 'news/anterior.jpg',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)->put(route('admin.content.update', ['news', $news->id]), [
            'title' => 'Noticia editable',
            'category' => 'Institucional',
            'body' => 'Contenido actualizado',
            'image_path' => UploadedFile::fake()->image('nueva.jpg', 800, 500),
            'is_published' => '1',
            'published_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.content.index', 'news'));

        Storage::disk('public')->assertMissing('news/anterior.jpg');
        Storage::disk('public')->assertExists($news->fresh()->image_path);
    }

    private function adminUser(): User
    {
        $role = Role::create(['name' => 'Administrador', 'slug' => 'admin']);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
