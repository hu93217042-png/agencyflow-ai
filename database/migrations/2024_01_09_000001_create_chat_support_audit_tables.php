<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Chat Conversations
        if (!Schema::hasTable('chat_conversations')) {
            Schema::create('chat_conversations', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->unsignedBigInteger('agency_id');
                $table->string('name')->nullable();
                $table->boolean('is_group')->default(false);
                $table->string('last_message_preview', 255)->nullable();
                $table->timestamp('last_message_at')->nullable();
                $table->timestamps();
            });
        }
        // Chat Participants
        if (!Schema::hasTable('chat_participants')) {
            Schema::create('chat_participants', function (Blueprint $table) {
                $table->id();
                $table->string('conversation_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamp('last_read_at')->nullable();
                $table->timestamps();
                $table->unique(['conversation_id','user_id']);
            });
        }
        // Chat Messages
        if (!Schema::hasTable('chat_messages')) {
            Schema::create('chat_messages', function (Blueprint $table) {
                $table->id();
                $table->string('conversation_id');
                $table->unsignedBigInteger('sender_id');
                $table->text('content')->nullable();
                $table->text('attachment')->nullable();
                $table->unsignedBigInteger('reply_to')->nullable();
                $table->timestamps();
                $table->index(['conversation_id','created_at']);
            });
        }
        // Support Tickets
        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('agency_id');
                $table->string('ticket_number', 20)->unique();
                $table->string('subject');
                $table->string('category', 50)->default('technical');
                $table->string('priority', 20)->default('medium');
                $table->string('status', 30)->default('open');
                $table->unsignedBigInteger('reporter_id');
                $table->unsignedBigInteger('assignee_id')->nullable();
                $table->timestamp('last_reply_at')->nullable();
                $table->timestamps();
                $table->index('agency_id');
            });
        }
        // Support Replies
        if (!Schema::hasTable('support_replies')) {
            Schema::create('support_replies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ticket_id');
                $table->unsignedBigInteger('user_id');
                $table->text('body');
                $table->boolean('is_staff')->default(false);
                $table->timestamps();
            });
        }
        // Audit Logs
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('agency_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('action', 50);
                $table->string('model_type', 100)->nullable();
                $table->unsignedBigInteger('model_id')->nullable();
                $table->string('model_name', 255)->nullable();
                $table->text('changes')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
                $table->index(['agency_id','created_at']);
                $table->index('user_id');
            });
        }
    }
    public function down(): void {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('support_replies');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_participants');
        Schema::dropIfExists('chat_conversations');
    }
};
