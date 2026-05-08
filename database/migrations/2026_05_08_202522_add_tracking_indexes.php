<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->index('session_uuid');
            $table->index('last_seen_at');
            $table->index('visitor_uuid');
        });

        Schema::table('visitor_events', function (Blueprint $table) {
            $table->index('event_name');
            $table->index('session_id');
            $table->index('occurred_at');
            $table->index('lead_id');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index('session_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->dropIndex(['session_uuid']);
            $table->dropIndex(['last_seen_at']);
            $table->dropIndex(['visitor_uuid']);
        });

        Schema::table('visitor_events', function (Blueprint $table) {
            $table->dropIndex(['event_name']);
            $table->dropIndex(['session_id']);
            $table->dropIndex(['occurred_at']);
            $table->dropIndex(['lead_id']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['session_id']);
            $table->dropIndex(['created_at']);
        });
    }
};
