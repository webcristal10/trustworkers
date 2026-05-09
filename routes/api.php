<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\AnalyticsController;

Route::post('/track', [TrackingController::class, 'track']);
Route::post('/lead', [LeadController::class, 'store']);

Route::get('/analytics/overview', [AnalyticsController::class, 'overview']);
Route::get('/analytics/leads-by-section', [AnalyticsController::class, 'leadsBySection']);
Route::get('/analytics/top-clicks', [AnalyticsController::class, 'topClicks']);
Route::get('/analytics/top-sections', [AnalyticsController::class, 'topSections']);
Route::get('/analytics/conversion-funnel', [AnalyticsController::class, 'conversionFunnel']);
Route::get('/analytics/section-conversion', [AnalyticsController::class, 'sectionConversion']);
Route::get('/analytics/live-activity', [AnalyticsController::class, 'liveActivity']);
Route::get('/analytics/visitor-journeys', [AnalyticsController::class, 'visitorJourneys']);
Route::get('/analytics/insights', [AnalyticsController::class, 'insights']);

Route::get('/active-users', function () {
    return [
        'active_users' => DB::table('visitor_sessions')
            ->where('last_seen_at', '>=', now()->subSeconds(40))
            ->count()
    ];
});

Route::get('/visitor-locations', function () {

    $activeSessions = DB::table('visitor_sessions')
        ->where('last_seen_at', '>=', now()->subSeconds(40))
        ->pluck('id');

    $events = DB::table('visitor_events')
        ->select('session_id', 'geo_data')
        ->whereIn('session_id', $activeSessions)
        ->whereNotNull('geo_data')
        ->orderByDesc('id')
        ->get()
        ->unique('session_id')
        ->values();

    return $events->map(function ($event) {

        $geo = json_decode($event->geo_data, true);

        return [
            'session_id' => $event->session_id,
            'lat' => $geo['lat'] ?? null,
            'lng' => $geo['lng'] ?? null,
            'city' => $geo['city'] ?? null,
            'country' => $geo['country'] ?? null,
        ];
    });

});
