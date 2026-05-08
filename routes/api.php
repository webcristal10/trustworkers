<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\AnalyticsController;



Route::post('/track', [TrackingController::class, 'track']);
Route::get('/active-users', function () {
    return \Illuminate\Support\Facades\DB::table('visitor_sessions')
        ->where('last_seen_at', '>=', now()->subSeconds(10))
        ->count();
});
Route::post('/lead', [LeadController::class, 'store']);
Route::get('/analytics/overview', [AnalyticsController::class, 'overview']);
Route::get('/analytics/leads-by-section', [AnalyticsController::class, 'leadsBySection']);
Route::get('/analytics/top-clicks', [AnalyticsController::class, 'topClicks']);
Route::get('/analytics/top-sections', [AnalyticsController::class, 'topSections']);
Route::get('/analytics/conversion-funnel', [AnalyticsController::class, 'conversionFunnel']);
Route::get('/analytics/section-conversion', [AnalyticsController::class, 'sectionConversion']);
Route::get('/analytics/live-activity', function () {
    return DB::table('visitor_events')
        ->orderByDesc('id')
        ->limit(10)
        ->get(['event_name', 'page_path']);
});
Route::get('/analytics/geo', function () {
    return DB::table('visitor_events')
        ->whereNotNull('geo_data')
        ->get(['geo_data']);
});

Route::get('/visitor-locations', function () {
    $activeSessions = \Illuminate\Support\Facades\DB::table('visitor_sessions')
        ->where('last_seen_at', '>=', now()->subSeconds(40))
        ->pluck('id');

    return \Illuminate\Support\Facades\DB::table('visitor_events')
        ->whereIn('session_id', $activeSessions)
        ->whereNotNull('geo_data')
        ->orderByDesc('id')
        ->get()
        ->unique('session_id')
        ->map(function ($event) {
            $geo = json_decode($event->geo_data, true);

            return [
                'session_id' => $event->session_id,
                'lat' => $geo['lat'] ?? null,
                'lng' => $geo['lng'] ?? null,
                'city' => $geo['city'] ?? null,
                'country' => $geo['country'] ?? null,
            ];
        })
        ->values();
});
