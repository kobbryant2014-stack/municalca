<?php

declare(strict_types=1);

if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
    fwrite(STDERR, "GD with WebP support is required.\n");
    exit(1);
}

$assetRoot = dirname(__DIR__).DIRECTORY_SEPARATOR.'laravel_app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'assets';
$profiles = [
    'hero' => [1920, 1080, 82],
    'tourism' => [1280, 960, 82],
    'institutional-links' => [900, 240, 84],
    'partners' => [600, 400, 84],
    'brand' => [640, 640, 86],
];

if (! is_dir($assetRoot)) {
    fwrite(STDERR, "Asset directory not found: {$assetRoot}\n");
    exit(1);
}

$written = 0;
$sourceBytes = 0;
$targetBytes = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($assetRoot, FilesystemIterator::SKIP_DOTS));

foreach ($iterator as $file) {
    if (! $file->isFile()) {
        continue;
    }

    $extension = strtolower($file->getExtension());

    if (! in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
        continue;
    }

    $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($assetRoot) + 1));
    $group = explode('/', $relativePath)[0] ?? '';

    if (! isset($profiles[$group]) || ($group === 'brand' && $file->getBasename() !== 'escudo-calca.png')) {
        continue;
    }

    [$maxWidth, $maxHeight, $quality] = $profiles[$group];
    $contents = file_get_contents($file->getPathname());
    $source = $contents !== false ? @imagecreatefromstring($contents) : false;

    if ($source === false) {
        fwrite(STDERR, "Skipped unreadable image: {$relativePath}\n");

        continue;
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $scale = min(1, $maxWidth / $width, $maxHeight / $height);
    $targetWidth = max(1, (int) round($width * $scale));
    $targetHeight = max(1, (int) round($height * $scale));
    $target = imagecreatetruecolor($targetWidth, $targetHeight);

    imagealphablending($target, false);
    imagesavealpha($target, true);
    $transparent = imagecolorallocatealpha($target, 0, 0, 0, 127);
    imagefilledrectangle($target, 0, 0, $targetWidth, $targetHeight, $transparent);
    imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

    $targetPath = preg_replace('/\.(?:jpe?g|png)$/i', '.webp', $file->getPathname());

    if ($targetPath === null || ! imagewebp($target, $targetPath, $quality)) {
        fwrite(STDERR, "Failed to write: {$relativePath}\n");
        imagedestroy($source);
        imagedestroy($target);

        continue;
    }

    clearstatcache(true, $targetPath);
    $written++;
    $sourceBytes += $file->getSize();
    $targetBytes += filesize($targetPath) ?: 0;
    printf("%s -> %s (%dx%d)\n", $relativePath, basename($targetPath), $targetWidth, $targetHeight);

    imagedestroy($source);
    imagedestroy($target);
}

$saving = $sourceBytes > 0 ? round((1 - ($targetBytes / $sourceBytes)) * 100, 1) : 0;
printf("Converted %d image(s). Transfer-size reduction: %s%%.\n", $written, $saving);
