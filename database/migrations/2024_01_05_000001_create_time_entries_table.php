<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->text('description')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('cost', 12, 2)->default(0);
            $table->boolean('is_billable')->default(true);
            $table->boolean('is_invoiced')->default(false);
            $table->foreignId('invoice_item_id')->nullable();
            $table->enum('source', ['timer', 'manual'])->default('timer');
            $table->timestamps();

            $table->index(['user_id', 'started_at']);
            $table->index(['project_id', 'is_billable']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_entries');
    }
};
