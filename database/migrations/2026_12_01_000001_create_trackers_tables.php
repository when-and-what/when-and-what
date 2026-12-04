<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trackers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code');
            $table->string('unit', 10)->nullable()->default(null);
            $table->string('icon', 100)->nullable()->default(null);
            $table->string('color', 7)->default('#000000');
            $table->string('dashboard_display', 10)->default('timeline');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'code']);
        });

        Schema::create('tracker_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tracker_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('event_value', 10, 4);
            $table->dateTime('event_time');
            $table->dateTime('ended_at')->nullable();
            $table->boolean('all_day')->default(false);
            $table->string('source', 50)->default('manual');
            $table->string('external_id')->nullable();
            $table->json('meta')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'event_time']);
            $table->unique(['tracker_id', 'source', 'external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracker_events');
        Schema::dropIfExists('trackers');
    }
};
