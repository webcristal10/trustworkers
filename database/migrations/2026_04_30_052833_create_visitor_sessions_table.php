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
    Schema::create('visitor_sessions', function (Blueprint $table) {
        $table->id();

        $table->uuid('session_uuid')->unique();
        $table->uuid('visitor_uuid')->nullable();

        $table->text('raw_ip_encrypted')->nullable();
        $table->string('ip_hash')->nullable();
        $table->text('user_agent')->nullable();

        $table->string('country')->nullable();
        $table->string('city')->nullable();
        $table->string('region')->nullable();
        $table->string('timezone')->nullable();
        $table->string('isp')->nullable();

        $table->string('device_type')->nullable();
        $table->string('browser')->nullable();
        $table->string('browser_version')->nullable();
        $table->string('os')->nullable();
        $table->string('os_version')->nullable();
        $table->integer('screen_width')->nullable();
        $table->integer('screen_height')->nullable();
        $table->string('language')->nullable();

        $table->text('first_page_url')->nullable();
        $table->string('landing_page_path')->nullable();
        $table->text('last_page_url')->nullable();
        $table->text('referrer')->nullable();

        $table->string('utm_source')->nullable();
        $table->string('utm_medium')->nullable();
        $table->string('utm_campaign')->nullable();
        $table->string('utm_content')->nullable();
        $table->string('utm_term')->nullable();

        $table->string('consent_status')->nullable();
        $table->boolean('is_bot')->default(false);
        $table->boolean('is_returning')->default(false);

        $table->timestamp('started_at')->nullable();
        $table->timestamp('last_seen_at')->nullable();
        $table->timestamp('ended_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_sessions');
    }
};
