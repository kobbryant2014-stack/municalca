<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Este script solo debe ejecutarse por consola.\n");
    exit(1);
}

fwrite(STDERR, "Uso descontinuado: no pases tokens como argumentos de consola.\n");
fwrite(STDERR, "Usa el flujo seguro de Laravel:\n");
fwrite(STDERR, "cd C:\\xampp\\htdocs\\muni_calca\\laravel_app\n");
fwrite(STDERR, "php artisan token:encrypt facebook\n");

exit(1);
