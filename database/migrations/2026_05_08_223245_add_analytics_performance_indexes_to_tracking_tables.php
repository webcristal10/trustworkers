<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitor_events', function (Blueprint $table) {
            $table->index(
                ['website_id', 'section_key'],
                'visitor_events_website_section_index'
            );

            $table->index(
                ['website_id', 'event_name', 'section_key'],
                'visitor_events_website_event_section_index'
            );

            $table->index(
                ['website_id', 'created_at', 'event_name'],
                'visitor_events_website_created_event_index'
            );
        });

        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->index(
                ['website_id', 'last_seen_at'],
                'visitor_sessions_website_last_seen_index'
            );
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index(
                ['source_section'],
                'leads_source_section_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('visitor_events', function (Blueprint $table) {
            $table->dropIndex('visitor_events_website_section_index');
            $table->dropIndex('visitor_events_website_event_section_index');
            $table->dropIndex('visitor_events_website_created_event_index');
        });

        Schema::table('visitor_sessions', function (Blueprint $table) {
            $table->dropIndex('visitor_sessions_website_last_seen_index');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('leads_source_section_index');
        });
    }
};
