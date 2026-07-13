<?php

namespace App\Services;

use App\Support\TokenMasker;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class FacebookFeedService
{
    public function latestPosts(int $limit = 3): array
    {
        $limit = $this->normalizeLimit($limit);
        $config = $this->facebookConfig();
        $cacheKey = $this->cacheKey($config, $limit);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey, []);
        }

        $posts = $this->fetchLatestPosts($config, $limit);

        Cache::put($cacheKey, $posts, now()->addMinutes($config['cache_minutes']));

        return $posts;
    }

    public function refreshLatestPosts(int $limit = 3): array
    {
        $this->clearCache($limit);

        return $this->latestPosts($limit);
    }

    public function clearCache(?int $limit = null): void
    {
        $config = $this->facebookConfig();
        $limits = $limit ? [$this->normalizeLimit($limit)] : [1, 3, 6, 9, 10];

        foreach ($limits as $cacheLimit) {
            Cache::forget($this->cacheKey($config, $cacheLimit));
            Cache::forget("facebook.latest_posts.page.{$config['page_id']}.{$cacheLimit}");
            Cache::forget("facebook.latest_posts.page.{$config['page_id']}.{$cacheLimit}.last_successful");
            Cache::forget("facebook.public_preview.{$config['page_id']}.{$cacheLimit}");
        }
    }

    public function diagnose(int $limit = 3): array
    {
        $limit = $this->normalizeLimit($limit);
        $config = $this->facebookConfig();
        $token = $this->decryptToken($config['access_token_encrypted']);

        $diagnosis = [
            'page_id' => $config['page_id'],
            'graph_version' => $config['graph_version'],
            'cache_minutes' => $config['cache_minutes'],
            'encrypted_token_configured' => $config['access_token_encrypted'] !== '',
            'encrypted_token_decrypts' => $token !== null,
            'token_preview' => $token !== null ? TokenMasker::mask($token) : null,
            'endpoint' => $this->endpoint($config),
            'graph_status' => null,
            'posts_received' => 0,
            'graph_error' => null,
        ];

        if ($config['page_id'] === '' || $token === null) {
            return $diagnosis;
        }

        try {
            $response = $this->graphRequest($config, $token, $limit);
            $diagnosis['graph_status'] = $response->status();

            if (! $response->successful()) {
                $diagnosis['graph_error'] = $this->graphError($response->json(), $response->body());

                return $diagnosis;
            }

            $diagnosis['posts_received'] = count($response->json('data', []));
        } catch (Throwable $exception) {
            $diagnosis['graph_error'] = TokenMasker::sanitize($exception->getMessage());
        }

        return $diagnosis;
    }

    private function fetchLatestPosts(array $config, int $limit): array
    {
        if ($config['page_id'] === '') {
            Log::warning('Facebook Graph API page id is not configured.');

            return [];
        }

        $token = $this->decryptToken($config['access_token_encrypted']);

        if ($token === null) {
            Log::warning('Facebook Graph API encrypted token is missing or cannot be decrypted.');

            return [];
        }

        try {
            $response = $this->graphRequest($config, $token, $limit);

            if (! $response->successful()) {
                Log::warning('Facebook Graph API request failed.', [
                    'status' => $response->status(),
                    'error' => $this->graphError($response->json(), $response->body()),
                    'page_id' => $config['page_id'],
                    'graph_version' => $config['graph_version'],
                ]);

                return [];
            }

            $posts = $response->json('data', []);

            if (! is_array($posts) || $posts === []) {
                Log::warning('Facebook Graph API returned no posts.', [
                    'page_id' => $config['page_id'],
                    'graph_version' => $config['graph_version'],
                ]);

                return [];
            }

            return collect($posts)
                ->take($limit)
                ->map(fn (array $post) => $this->normalizePost($post, $config['page_id']))
                ->values()
                ->all();
        } catch (Throwable $exception) {
            Log::warning('Facebook Graph API posts could not be loaded.', [
                'message' => TokenMasker::sanitize($exception->getMessage()),
                'page_id' => $config['page_id'],
                'graph_version' => $config['graph_version'],
            ]);

            return [];
        }
    }

    private function graphRequest(array $config, string $token, int $limit)
    {
        return Http::connectTimeout(3)
            ->timeout(6)
            ->acceptJson()
            ->get($this->endpoint($config), [
                'fields' => 'id,message,created_time,permalink_url,full_picture',
                'limit' => $limit,
                'access_token' => $token,
            ]);
    }

    private function normalizePost(array $post, string $pageId): array
    {
        $attachment = data_get($post, 'attachments.data.0', []);
        $message = trim($post['message'] ?? data_get($attachment, 'description', ''));
        $title = $this->titleFromPost($message, data_get($attachment, 'title'));

        return [
            'id' => $post['id'] ?? null,
            'title' => $title,
            'message' => $message,
            'excerpt' => $message !== '' ? Str::limit(preg_replace('/\s+/', ' ', $message), 180) : '',
            'created_time' => $post['created_time'] ?? null,
            'permalink_url' => $post['permalink_url'] ?? "https://www.facebook.com/{$pageId}",
            'full_picture' => $post['full_picture'] ?? data_get($attachment, 'media.image.src'),
        ];
    }

    private function titleFromPost(string $message, ?string $attachmentTitle = null): string
    {
        $attachmentTitle = trim((string) $attachmentTitle);

        if ($attachmentTitle !== '') {
            return Str::limit($attachmentTitle, 95);
        }

        $lines = preg_split('/\R+/', $message) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line !== '') {
                return Str::limit($line, 95);
            }
        }

        return 'Publicación reciente de Facebook';
    }

    private function decryptToken(?string $encryptedToken): ?string
    {
        $encryptedToken = trim((string) $encryptedToken, " \t\n\r\0\x0B\"'");

        if ($encryptedToken === '') {
            return null;
        }

        try {
            return Crypt::decryptString($encryptedToken);
        } catch (Throwable $exception) {
            Log::warning('Facebook Graph API token could not be decrypted.', [
                'message' => TokenMasker::sanitize($exception->getMessage()),
            ]);

            return null;
        }
    }

    private function facebookConfig(): array
    {
        return [
            'page_id' => trim((string) config('services.facebook.page_id', config('facebook.page_id', ''))),
            'graph_version' => trim((string) config('services.facebook.graph_version', config('facebook.version', 'v25.0'))),
            'access_token_encrypted' => (string) config('services.facebook.access_token_encrypted', config('facebook.encrypted_access_token', '')),
            'cache_minutes' => max(1, (int) config('services.facebook.cache_minutes', config('facebook.cache_minutes', 10))),
        ];
    }

    private function endpoint(array $config): string
    {
        return "https://graph.facebook.com/{$config['graph_version']}/{$config['page_id']}/posts";
    }

    private function cacheKey(array $config, int $limit): string
    {
        return "facebook.feed.posts.{$config['graph_version']}.{$config['page_id']}.{$limit}";
    }

    private function graphError(?array $json, string $body): string
    {
        $message = data_get($json, 'error.message');
        $code = data_get($json, 'error.code');
        $subcode = data_get($json, 'error.error_subcode');

        if ($message) {
            return Str::limit(TokenMasker::sanitize(trim("{$message} code={$code} subcode={$subcode}")), 500);
        }

        return Str::limit(TokenMasker::sanitize($body), 500);
    }

    private function normalizeLimit(int $limit): int
    {
        return max(1, min($limit, 10));
    }
}
