<?php

use App\Services\FacebookFeedService;
use App\Support\TokenMasker;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('token:encrypt {service}', function (string $service) {
    if (strtolower($service) !== 'facebook') {
        $this->error('Servicio no soportado. Usa: php artisan token:encrypt facebook');

        return 1;
    }

    $token = trim((string) $this->secret('Pega el Page Access Token de Facebook'));

    if ($token === '') {
        $this->error('No se recibio ningun token.');

        return 1;
    }

    $this->line(Crypt::encryptString($token));
    $this->newLine();
    $this->info('Pegalo en .env asi:');
    $this->line('FACEBOOK_ACCESS_TOKEN_ENCRYPTED="TOKEN_ENCRIPTADO"');
    $this->warn('No pegues ni guardes el token real en codigo, logs o documentacion.');

    return 0;
})->purpose('Encrypt a service token securely without echoing the plain value');

Artisan::command('facebook:encrypt-token', function () {
    $this->warn('Este alias ya no recibe el token como argumento para evitar exponerlo en el historial.');

    $token = trim((string) $this->secret('Pega el Page Access Token de Facebook'));

    if ($token === '') {
        $this->error('No se recibio ningun token.');

        return 1;
    }

    $this->line(Crypt::encryptString($token));
    $this->newLine();
    $this->info('Pegalo en .env asi:');
    $this->line('FACEBOOK_ACCESS_TOKEN_ENCRYPTED="TOKEN_ENCRIPTADO"');

    return 0;
})->purpose('Secure alias for token:encrypt facebook');

Artisan::command('facebook:clear-cache', function (FacebookFeedService $service) {
    $pageId = config('services.facebook.page_id', config('facebook.page_id'));

    foreach ([3, 6, 9] as $limit) {
        $service->clearCache($limit);
        Cache::forget("facebook.latest_posts.page.{$pageId}.{$limit}");
        Cache::forget("facebook.latest_posts.page.{$pageId}.{$limit}.last_successful");
        Cache::forget("facebook.public_preview.{$pageId}.{$limit}");
    }

    $this->info('Facebook cache cleared.');
})->purpose('Clear cached Facebook Graph API posts');

Artisan::command('facebook:refresh-cache {limit=3}', function (FacebookFeedService $service, int $limit) {
    $posts = collect($service->refreshLatestPosts($limit));

    if ($posts->isEmpty()) {
        $this->warn('No Facebook posts were refreshed.');

        return 1;
    }

    $this->info("Facebook cache refreshed with {$posts->count()} post(s).");

    return 0;
})->purpose('Refresh cached Facebook posts');

Artisan::command('facebook:test {limit=3}', function (FacebookFeedService $service, int $limit) {
    $posts = collect($service->latestPosts($limit));

    if ($posts->isEmpty()) {
        $this->warn('No Facebook posts were loaded. Check FACEBOOK_PAGE_ID and FACEBOOK_ACCESS_TOKEN_ENCRYPTED.');

        return 1;
    }

    $posts->each(function (array $post, int $index) {
        $this->line(($index + 1).'. '.($post['title'] ?? 'Publicacion de Facebook'));
        $this->line('   '.($post['permalink_url'] ?? 'Sin enlace'));
    });

    return 0;
})->purpose('Test encrypted Facebook Graph API integration');

Artisan::command('facebook:test-feed {limit=3}', function (FacebookFeedService $service, int $limit) {
    $diagnosis = $service->diagnose($limit);

    $this->line('Page ID: '.($diagnosis['page_id'] ?: '[missing]'));
    $this->line('Graph Version: '.$diagnosis['graph_version']);
    $this->line('Encrypted token found: '.($diagnosis['encrypted_token_configured'] ? 'YES' : 'NO'));
    $this->line('Token decrypted: '.($diagnosis['encrypted_token_decrypts'] ? 'YES' : 'NO'));
    $this->line('Token preview: '.($diagnosis['token_preview'] ?? '********'));
    $this->line('HTTP Status: '.($diagnosis['graph_status'] ?? '[not requested]'));
    $this->line('Posts received: '.$diagnosis['posts_received']);

    if ($diagnosis['graph_error']) {
        $this->warn('Graph error: '.TokenMasker::sanitize($diagnosis['graph_error']));

        return 1;
    }

    $posts = collect($service->refreshLatestPosts($limit));

    if ($posts->isEmpty()) {
        $this->warn('No Facebook posts were loaded.');

        return 1;
    }

    $posts->each(function (array $post, int $index) {
        $title = $post['title'] ?? 'Publicacion de Facebook';
        $excerpt = Str::limit(preg_replace('/\s+/', ' ', $post['message'] ?? $post['excerpt'] ?? ''), 120);

        $this->line(($index + 1).'. '.$title);

        if ($excerpt !== '') {
            $this->line('   '.$excerpt);
        }

        $this->line('   '.($post['permalink_url'] ?? 'Sin enlace'));
    });

    return 0;
})->purpose('Test the latest Facebook Graph API feed without exposing the token');

Artisan::command('facebook:diagnose {limit=3}', function (FacebookFeedService $service, int $limit) {
    $diagnosis = $service->diagnose($limit);

    $this->line('PAGE_ID: '.($diagnosis['page_id'] ?: '[missing]'));
    $this->line('Graph version: '.$diagnosis['graph_version']);
    $this->line('Cache minutes: '.$diagnosis['cache_minutes']);
    $this->line('Encrypted token configured: '.($diagnosis['encrypted_token_configured'] ? 'yes' : 'no'));
    $this->line('Encrypted token decrypts: '.($diagnosis['encrypted_token_decrypts'] ? 'yes' : 'no'));
    $this->line('Token preview: '.($diagnosis['token_preview'] ?? '********'));
    $this->line('Endpoint: '.$diagnosis['endpoint']);
    $this->line('Graph status: '.($diagnosis['graph_status'] ?? '[not requested]'));
    $this->line('Posts received: '.$diagnosis['posts_received']);

    if ($diagnosis['graph_error']) {
        $this->warn('Graph error: '.TokenMasker::sanitize($diagnosis['graph_error']));

        return 1;
    }

    return $diagnosis['posts_received'] > 0 ? 0 : 1;
})->purpose('Diagnose Facebook Graph API configuration without exposing the token');

Schedule::command('facebook:refresh-cache 3')->everyTenMinutes();
Schedule::command('system:prune')->dailyAt('02:15')->withoutOverlapping();
Schedule::command('system:health --quiet')->everyFiveMinutes()->withoutOverlapping();
