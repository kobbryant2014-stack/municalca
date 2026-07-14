<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SystemPruneCommand extends Command
{
    protected $signature = 'system:prune';

    protected $description = 'Delete expired operational records according to the retention policy';

    public function handle(): int
    {
        $deleted = 0;

        $deleted += $this->deleteOlderThan('chatbot_query_logs', 'created_at', config('maintenance.chatbot_log_days'));

        if (Schema::hasTable('conversations')) {
            $deleted += DB::table('conversations')
                ->whereIn('status', ['closed', 'resolved'])
                ->where('created_at', '<', now()->subDays((int) config('maintenance.conversation_days')))
                ->delete();
        }

        if (Schema::hasTable('contact_messages')) {
            $deleted += DB::table('contact_messages')
                ->where('is_read', true)
                ->where('created_at', '<', now()->subDays((int) config('maintenance.contact_message_days')))
                ->delete();
        }

        if (Schema::hasTable('failed_jobs')) {
            $deleted += DB::table('failed_jobs')
                ->where('failed_at', '<', now()->subDays((int) config('maintenance.failed_job_days')))
                ->delete();
        }

        if (Schema::hasTable('sessions')) {
            $maxAge = ((int) config('session.lifetime') * 60)
                + ((int) config('maintenance.session_grace_days') * 86400);
            $deleted += DB::table('sessions')->where('last_activity', '<', now()->timestamp - $maxAge)->delete();
        }

        if (Schema::hasTable('cache')) {
            $deleted += DB::table('cache')->where('expiration', '<=', now()->timestamp)->delete();
        }

        $this->info("Operational records deleted: {$deleted}");

        return self::SUCCESS;
    }

    private function deleteOlderThan(string $table, string $column, int $days): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return DB::table($table)->where($column, '<', now()->subDays($days))->delete();
    }
}
