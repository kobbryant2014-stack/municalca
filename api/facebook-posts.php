<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

const FACEBOOK_PROFILE_URL = 'https://www.facebook.com/profile.php?id=100352439267767';
const CACHE_SECONDS = 900;

$limit = max(1, min(3, (int) ($_GET['limit'] ?? 3)));
$cacheDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'cache';
$cacheFile = $cacheDir . DIRECTORY_SEPARATOR . 'facebook-posts-graph.json';

try {
    if (is_file($cacheFile) && (time() - filemtime($cacheFile) < CACHE_SECONDS)) {
        echo (string) file_get_contents($cacheFile);
        exit;
    }

    $config = loadFacebookConfig();
    $token = decryptFacebookToken(
        (string) $config['encrypted_access_token'],
        (string) getenv((string) $config['encryption_key_env'])
    );

    $posts = fetchGraphPosts(
        (string) $config['page_id'],
        (string) $config['api_version'],
        $token,
        $limit
    );

    $payload = [
        'ok' => true,
        'provider' => 'facebook-graph-api',
        'source' => FACEBOOK_PROFILE_URL,
        'updatedAt' => gmdate('c'),
        'posts' => $posts,
    ];

    $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if (!is_dir($cacheDir)) {
        mkdir($cacheDir, 0775, true);
    }

    file_put_contents($cacheFile, $json);
    echo $json;
} catch (Throwable $error) {
    if (is_file($cacheFile)) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            $cached['stale'] = true;
            echo json_encode($cached, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'provider' => 'facebook-graph-api',
        'source' => FACEBOOK_PROFILE_URL,
        'message' => sanitizeSecretText($error->getMessage()),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function loadFacebookConfig(): array
{
    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'facebook.php';

    if (!is_file($path)) {
        throw new RuntimeException('Falta config/facebook.php.');
    }

    $config = require $path;

    if (!is_array($config)) {
        throw new RuntimeException('La configuracion de Facebook no es valida.');
    }

    foreach (['page_id', 'api_version', 'encrypted_access_token', 'encryption_key_env'] as $key) {
        if (!array_key_exists($key, $config)) {
            throw new RuntimeException("Falta la clave {$key} en config/facebook.php.");
        }
    }

    return $config;
}

function decryptFacebookToken(string $encryptedToken, string $key): string
{
    if ($encryptedToken === '') {
        throw new RuntimeException('Falta configurar el token cifrado de Facebook.');
    }

    if ($key === '') {
        throw new RuntimeException('Falta la variable de entorno FACEBOOK_TOKEN_KEY.');
    }

    $payload = json_decode((string) base64_decode($encryptedToken, true), true);

    if (!is_array($payload) || !isset($payload['iv'], $payload['tag'], $payload['value'])) {
        throw new RuntimeException('El token cifrado de Facebook no tiene un formato valido.');
    }

    $plain = openssl_decrypt(
        (string) base64_decode((string) $payload['value'], true),
        'aes-256-gcm',
        hash('sha256', $key, true),
        OPENSSL_RAW_DATA,
        (string) base64_decode((string) $payload['iv'], true),
        (string) base64_decode((string) $payload['tag'], true)
    );

    if (!is_string($plain) || $plain === '') {
        throw new RuntimeException('No se pudo descifrar el token de Facebook.');
    }

    return $plain;
}

function fetchGraphPosts(string $pageId, string $apiVersion, string $token, int $limit): array
{
    $fields = implode(',', [
        'id',
        'message',
        'created_time',
        'full_picture',
        'permalink_url',
        'attachments{media,type,url,title,description}',
        'reactions.summary(true).limit(0)',
        'comments.summary(true).limit(0)',
        'shares',
    ]);

    $url = sprintf('https://graph.facebook.com/%s/%s/posts?%s', rawurlencode($apiVersion), rawurlencode($pageId), http_build_query([
        'fields' => $fields,
        'limit' => $limit,
        'access_token' => $token,
    ]));

    $response = fetchJson($url);
    $items = $response['data'] ?? [];

    if (!is_array($items) || count($items) === 0) {
        throw new RuntimeException('Graph API no devolvio publicaciones.');
    }

    return array_map('normalizeGraphPost', array_slice($items, 0, $limit));
}

function fetchJson(string $url): array
{
    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 18,
            CURLOPT_USERAGENT => 'MunicipalidadCalca/1.0',
        ]);

        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if (!is_string($body) || $body === '') {
            throw new RuntimeException($error !== '' ? sanitizeSecretText($error) : 'Graph API no respondio.');
        }

        $json = json_decode($body, true);

        if ($status >= 400) {
            $message = is_array($json) && isset($json['error']['message'])
                ? (string) $json['error']['message']
                : 'Graph API devolvio un error.';
            throw new RuntimeException(sanitizeSecretText($message));
        }

        return is_array($json) ? $json : [];
    }

    $body = @file_get_contents($url);
    $json = is_string($body) ? json_decode($body, true) : null;

    return is_array($json) ? $json : [];
}

function maskToken(?string $token): string
{
    $token = trim((string) $token, " \t\n\r\0\x0B\"'");

    if (strlen($token) <= 8) {
        return '********';
    }

    return substr($token, 0, 4)
        . str_repeat('*', max(8, strlen($token) - 8))
        . substr($token, -4);
}

function sanitizeSecretText(?string $text): string
{
    $text = (string) $text;

    $text = preg_replace_callback(
        '/(access_token=)([^&\s]+)/i',
        static fn (array $match): string => $match[1] . maskToken(rawurldecode($match[2])),
        $text
    ) ?? $text;

    return preg_replace_callback(
        '/\bEA[A-Za-z0-9_-]{8,}\b/',
        static fn (array $match): string => maskToken($match[0]),
        $text
    ) ?? $text;
}

function normalizeGraphPost(array $post): array
{
    $message = cleanText((string) ($post['message'] ?? ''));
    $created = (string) ($post['created_time'] ?? gmdate('c'));
    $image = (string) ($post['full_picture'] ?? findAttachmentImage($post));
    $url = (string) ($post['permalink_url'] ?? FACEBOOK_PROFILE_URL);

    return [
        'id' => (string) ($post['id'] ?? ''),
        'title' => makePostTitle($message),
        'excerpt' => truncateText($message, 230),
        'message' => $message,
        'image' => $image !== '' ? $image : 'assets/hero/aniversario-calca.png',
        'url' => $url !== '' ? $url : FACEBOOK_PROFILE_URL,
        'date' => (new DateTimeImmutable($created))
            ->setTimezone(new DateTimeZone('America/Lima'))
            ->format(DateTimeInterface::ATOM),
        'stats' => [
            'reactions' => (int) ($post['reactions']['summary']['total_count'] ?? 0),
            'comments' => (int) ($post['comments']['summary']['total_count'] ?? 0),
            'shares' => (int) ($post['shares']['count'] ?? 0),
        ],
    ];
}

function findAttachmentImage(array $post): string
{
    $attachments = $post['attachments']['data'] ?? [];

    if (!is_array($attachments)) {
        return '';
    }

    foreach ($attachments as $attachment) {
        $image = $attachment['media']['image']['src'] ?? '';
        if (is_string($image) && $image !== '') {
            return $image;
        }
    }

    return '';
}

function cleanText(string $text): string
{
    $text = str_replace(["\r\n", "\r"], "\n", trim($text));
    return (string) preg_replace('/[ \t]+/', ' ', $text);
}

function makePostTitle(string $message): string
{
    $lines = preg_split('/\n+/', $message) ?: [];
    $lines = array_values(array_filter(array_map('trim', $lines)));

    foreach ($lines as $line) {
        if ($line === '') {
            continue;
        }

        if (stripos($line, 'NOTA DE PRENSA') !== false) {
            continue;
        }

        return truncateText($line, 105);
    }

    return 'Publicacion reciente de Facebook';
}

function truncateText(string $text, int $length): string
{
    $text = trim((string) preg_replace('/\s+/', ' ', $text));

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($text, 'UTF-8') > $length
            ? rtrim(mb_substr($text, 0, $length, 'UTF-8')) . '...'
            : $text;
    }

    return strlen($text) > $length ? rtrim(substr($text, 0, $length)) . '...' : $text;
}
