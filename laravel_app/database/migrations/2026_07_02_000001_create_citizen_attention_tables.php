<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_offices', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('public_attention')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('contact_email')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tupa_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_office_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('procedure_number')->nullable();
            $table->text('summary')->nullable();
            $table->json('keywords')->nullable();
            $table->unsignedSmallInteger('term_days')->nullable();
            $table->decimal('fee_amount', 10, 2)->nullable();
            $table->string('responsible_office')->nullable();
            $table->string('consultation_office')->nullable();
            $table->string('channel_summary')->nullable();
            $table->boolean('requires_normative_validation')->default(false);
            $table->string('status')->default('active');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['public_office_id', 'status', 'sort_order']);
        });

        Schema::create('tupa_service_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tupa_service_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tupa_service_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tupa_service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('url')->nullable();
            $table->boolean('is_virtual')->default(false);
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tupa_service_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tupa_service_id')->constrained()->cascadeOnDelete();
            $table->string('concept')->default('Derecho de tramite');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency', 3)->default('PEN');
            $table->timestamps();
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_token')->index();
            $table->foreignId('public_office_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tupa_service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel')->default('web_chat');
            $table->string('status')->default('pending_assignment');
            $table->text('initial_message')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('sender_type');
            $table->text('body');
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('conversation_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('public_office_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('assigned_at')->nullable();
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_query_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->foreignId('conversation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('public_office_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tupa_service_id')->nullable()->constrained()->nullOnDelete();
            $table->text('query');
            $table->text('response_summary')->nullable();
            $table->decimal('confidence_score', 4, 2)->default(0);
            $table->boolean('requires_human_attention')->default(false);
            $table->string('ip_hash')->nullable();
            $table->string('user_agent_hash')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_query_logs');
        Schema::dropIfExists('conversation_assignments');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('tupa_service_fees');
        Schema::dropIfExists('tupa_service_channels');
        Schema::dropIfExists('tupa_service_requirements');
        Schema::dropIfExists('tupa_services');
        Schema::dropIfExists('public_offices');
    }
};
