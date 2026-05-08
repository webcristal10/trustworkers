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
    Schema::create('consent_logs', function (Blueprint $table) {
        $table->id();

        $table->uuid('consent_uuid')->unique();

        $table->foreignId('session_id')->nullable()->constrained('visitor_sessions')->nullOnDelete();
        $table->uuid('visitor_uuid')->nullable();

        $table->string('consent_status')->default('pending');
        $table->boolean('analytics_consent')->default(false);
        $table->boolean('marketing_consent')->default(false);
        $table->boolean('necessary_consent')->default(true);

        $table->string('consent_version')->default('v1');
        $table->string('policy_version')->default('v1');

        $table->text('raw_ip_encrypted')->nullable();
        $table->string('ip_hash')->nullable();
        $table->text('user_agent')->nullable();

        $table->timestamp('accepted_at')->nullable();
        $table->timestamp('rejected_at')->nullable();
        $table->timestamp('withdrawn_at')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consent_logs');
    }
};
