<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class SystemHealthCommand extends Command
{
    protected $signature = 'system:health';

    protected $description = 'Check database connectivity, writable paths and available disk space';

    public function handle(): int
    {
        $checks = [
            'database' => $this->databaseIsHealthy(),
            'storage' => is_writable(storage_path()),
            'cache' => is_writable(base_path('bootstrap/cache')),
            'disk' => $this->diskHasCapacity(),
        ];

        if (! $this->getOutput()->isQuiet()) {
            foreach ($checks as $name => $healthy) {
                $this->line(sprintf('[%s] %s', $healthy ? 'OK' : 'FAIL', $name));
            }
        }

        return in_array(false, $checks, true) ? self::FAILURE : self::SUCCESS;
    }

    private function databaseIsHealthy(): bool
    {
        try {
            DB::select('select 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function diskHasCapacity(): bool
    {
        $freeBytes = disk_free_space(storage_path());

        if ($freeBytes === false) {
            return false;
        }

        $minimumBytes = (float) config('maintenance.minimum_free_disk_gb', 10) * 1024 * 1024 * 1024;

        return $freeBytes >= $minimumBytes;
    }
}
