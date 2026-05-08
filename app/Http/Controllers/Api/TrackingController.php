<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stevebauman\Location\Facades\Location;

class TrackingController extends Controller
{
    public function track(Request $request)
    {
        $sessionUuid = $request->input('session_id') ?: (string) Str::uuid();
        $visitorUuid = $request->input('visitor_id');

        $trackingKey = $request->input('tracking_key');
        $website = null;

        if ($trackingKey) {
            $website = DB::table('websites')
                ->where('tracking_key', $trackingKey)
                ->where('is_active', true)
                ->first();

            if (! $website) {
                return response()->json([
                    'status' => 'invalid_tracking_key',
                    'message' => 'Invalid or inactive tracking key.',
                ], 403);
            }
        }

        $session = DB::table('visitor_sessions')->where('session_uuid', $sessionUuid)->first();

        if (! $session) {
            $sessionId = DB::table('visitor_sessions')->insertGetId([
                'session_uuid' => $sessionUuid,
                'visitor_uuid' => $visitorUuid,
                'website_id' => $website ? $website->id : null,
                'raw_ip_encrypted' => encrypt($request->ip()),
                'ip_hash' => hash('sha256', $request->ip()),
                'user_agent' => $request->userAgent(),
                'first_page_url' => $request->input('page_url'),
                'landing_page_path' => $request->input('page_path'),
                'last_page_url' => $request->input('page_url'),
                'referrer' => $request->input('referrer'),
                'utm_source' => $request->input('utm.source'),
                'utm_medium' => $request->input('utm.medium'),
                'utm_campaign' => $request->input('utm.campaign'),
                'utm_content' => $request->input('utm.content'),
                'utm_term' => $request->input('utm.term'),
                'consent_status' => $request->input('consent_status', 'pending'),
                'started_at' => now(),
                'last_seen_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $sessionId = $session->id;

            DB::table('visitor_sessions')->where('id', $sessionId)->update([
                'website_id' => $website ? $website->id : $session->website_id,
                'last_page_url' => $request->input('page_url'),
                'last_seen_at' => now(),
                'updated_at' => now(),
            ]);

            if ($website && empty($session->website_id)) {
                $session->website_id = $website->id;
            }
        }
$lead = DB::table('leads')
    ->where('session_id', $sessionId)
    ->latest()
    ->first();

$leadId = $lead ? $lead->id : null;
$ip = $request->ip();

if ($ip === '127.0.0.1' || $ip === '::1') {
    $ip = '8.8.8.8';
}

$position = Location::get($ip);

$geoData = null;

if ($position) {
    $geoData = [
        'ip' => $ip,
        'country' => $position->countryName,
        'city' => $position->cityName,
        'lat' => $position->latitude,
        'lng' => $position->longitude,
    ];
}
if ($request->input('event_name') === 'heartbeat') {
    DB::table('visitor_sessions')->where('id', $sessionId)->update([
        'last_seen_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'status' => 'heartbeat_updated',
        'session_id' => $sessionUuid,
    ]);
}
        \App\Jobs\ProcessTrackingEvent::dispatch([
            'session_id' => $sessionId,
            'website_id' => $website ? $website->id : ($session->website_id ?? null),
            'visitor_uuid' => $visitorUuid,
            'lead_id' => $leadId,
            'event_name' => $request->input('event_name', 'page_view'),
            'event_category' => $request->input('event_category', 'page'),
            'page_url' => $request->input('page_url'),
            'page_path' => $request->input('page_path'),
            'page_title' => $request->input('page_title'),
            'referrer' => $request->input('referrer'),
            'section_key' => $request->input('section_key'),
            'element_key' => $request->input('element_key'),
            'element_text' => $request->input('element_text'),
            'utm_source' => $request->input('utm.source'),
            'utm_medium' => $request->input('utm.medium'),
            'utm_campaign' => $request->input('utm.campaign'),
            'utm_content' => $request->input('utm.content'),
            'utm_term' => $request->input('utm.term'),
            'event_data' => $request->input('event_data', []),
            'performance_data' => $request->input('performance_data', []),
            'device_data' => $request->input('device_data', []),
            'geo_data' => $geoData,
        ]);

        return response()->json([
            'status' => 'tracked',
            'session_id' => $sessionUuid,
        ]);


    }
}
