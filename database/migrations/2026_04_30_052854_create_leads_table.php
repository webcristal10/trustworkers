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
    Schema::create('leads', function (Blueprint $table) {
        $table->id();

        $table->uuid('lead_uuid')->unique();

        $table->foreignId('session_id')->nullable()->constrained('visitor_sessions')->nullOnDelete();
        $table->uuid('visitor_uuid')->nullable();

        $table->string('name');
        $table->string('phone');

        $table->text('source_page')->nullable();
        $table->string('source_section')->nullable();
        $table->string('interested_service')->nullable();
        $table->string('interested_package')->nullable();

        $table->string('utm_source')->nullable();
        $table->string('utm_medium')->nullable();
        $table->string('utm_campaign')->nullable();
        $table->string('utm_content')->nullable();
        $table->string('utm_term')->nullable();
        $table->text('referrer')->nullable();

        $table->string('country')->nullable();
        $table->string('city')->nullable();
        $table->text('raw_ip_encrypted')->nullable();
        $table->string('ip_hash')->nullable();

        $table->integer('lead_score')->default(0);
        $table->string('status')->default('new');
        $table->text('admin_note')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
