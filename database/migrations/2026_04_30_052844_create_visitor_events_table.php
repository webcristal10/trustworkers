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
    Schema::create('visitor_events', function (Blueprint $table) {
        $table->id();

        $table->uuid('event_uuid')->unique();

        $table->foreignId('session_id')->nullable()->constrained('visitor_sessions')->nullOnDelete();
        $table->uuid('visitor_uuid')->nullable();
        $table->foreignId('lead_id')->nullable();

        $table->string('event_name');
        $table->string('event_category');

        $table->text('page_url')->nullable();
        $table->string('page_path')->nullable();
        $table->string('page_title')->nullable();
        $table->text('referrer')->nullable();

        $table->string('section_key')->nullable();
        $table->string('element_key')->nullable();
        $table->text('element_text')->nullable();

        $table->string('utm_source')->nullable();
        $table->string('utm_medium')->nullable();
        $table->string('utm_campaign')->nullable();
        $table->string('utm_content')->nullable();
        $table->string('utm_term')->nullable();

        $table->jsonb('event_data')->nullable();
        $table->jsonb('performance_data')->nullable();
        $table->jsonb('device_data')->nullable();
        $table->jsonb('geo_data')->nullable();

        $table->timestamp('occurred_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_events');
    }
};
