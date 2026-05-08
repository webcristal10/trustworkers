<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitor_events', function (Blueprint $table) {
            $table->foreignId('website_id')
                ->nullable()
                ->after('session_id')
                ->constrained('websites')
                ->nullOnDelete();

            $table->index(['website_id', 'event_name']);
            $table->index(['website_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('visitor_events', function (Blueprint $table) {
            $table->dropIndex(['website_id', 'event_name']);
            $table->dropIndex(['website_id', 'created_at']);
            $table->dropConstrainedForeignId('website_id');
        });
    }
};
