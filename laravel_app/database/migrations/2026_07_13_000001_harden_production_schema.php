<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->timestamp('privacy_accepted_at')->nullable()->after('message');
            $table->index(['is_read', 'created_at'], 'contact_messages_retention_idx');
        });

        Schema::table('news', function (Blueprint $table) {
            $table->index(['is_published', 'published_at'], 'news_publication_idx');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->index(['is_published', 'published_at'], 'announcements_publication_idx');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->index(['year', 'type', 'published_at'], 'documents_filter_idx');
        });

        Schema::table('tourism_places', function (Blueprint $table) {
            $table->index(['is_featured', 'sort_order'], 'tourism_featured_idx');
        });

        Schema::table('transparency_links', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'transparency_active_idx');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'conversations_retention_idx');
        });

        Schema::table('chatbot_query_logs', function (Blueprint $table) {
            $table->index('created_at', 'chatbot_query_logs_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('chatbot_query_logs', fn (Blueprint $table) => $table->dropIndex('chatbot_query_logs_created_idx'));
        Schema::table('conversations', fn (Blueprint $table) => $table->dropIndex('conversations_retention_idx'));
        Schema::table('transparency_links', fn (Blueprint $table) => $table->dropIndex('transparency_active_idx'));
        Schema::table('tourism_places', fn (Blueprint $table) => $table->dropIndex('tourism_featured_idx'));
        Schema::table('documents', fn (Blueprint $table) => $table->dropIndex('documents_filter_idx'));
        Schema::table('announcements', fn (Blueprint $table) => $table->dropIndex('announcements_publication_idx'));
        Schema::table('news', fn (Blueprint $table) => $table->dropIndex('news_publication_idx'));

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex('contact_messages_retention_idx');
            $table->dropColumn('privacy_accepted_at');
        });
    }
};
