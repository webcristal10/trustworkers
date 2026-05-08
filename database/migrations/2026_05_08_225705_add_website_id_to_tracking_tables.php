<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('visitor_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('visitor_sessions', 'website_id')) {
                $table->unsignedBigInteger('website_id')->index()->nullable();
            }
        });

        Schema::table('visitor_events', function (Blueprint $table) {
            if (!Schema::hasColumn('visitor_events', 'website_id')) {
                $table->unsignedBigInteger('website_id')->index()->nullable();
            }
        });

        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'website_id')) {
                $table->unsignedBigInteger('website_id')->index()->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('visitor_sessions', fn($t) => $t->dropColumn('website_id'));
        Schema::table('visitor_events', fn($t) => $t->dropColumn('website_id'));
        Schema::table('leads', fn($t) => $t->dropColumn('website_id'));
    }
};
