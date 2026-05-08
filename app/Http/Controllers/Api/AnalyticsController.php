<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;


class AnalyticsController extends Controller
{
    public function overview()
    {
        $totalVisitors = DB::table('visitor_sessions')->count();
        $totalLeads = DB::table('leads')->count();

        $conversionRate = $totalVisitors > 0
            ? round(($totalLeads / $totalVisitors) * 100, 2)
            : 0;

        $activeUsers = DB::table('visitor_sessions')
            ->where('last_seen_at', '>=', now()->subSeconds(10))
            ->count();


        return response()->json([
            'total_visitors' => $totalVisitors,
            'total_leads' => $totalLeads,
            'conversion_rate' => $conversionRate,
            'active_users' => $activeUsers,
        ]);

    }
    public function leadsBySection()
{
    $data = DB::table('leads')
        ->select('source_section', DB::raw('COUNT(*) as total'))
        ->groupBy('source_section')
        ->orderByDesc('total')
        ->get();

    return response()->json($data);
}

public function topClicks()
{
    $data = DB::table('visitor_events')
        ->select('element_text', DB::raw('COUNT(*) as total'))
        ->where('event_name', 'like', '%click%')
        ->whereNotNull('element_text')
        ->groupBy('element_text')
        ->orderByDesc('total')
        ->limit(10)
        ->get();

    return response()->json($data);
}
public function topSections()
{
    $data = DB::table('visitor_events')
        ->select('section_key', DB::raw('COUNT(*) as total'))
        ->where('event_name', 'section_view')
        ->whereNotNull('section_key')
        ->groupBy('section_key')
        ->orderByDesc('total')
        ->get();

    return response()->json($data);
}
public function conversionFunnel()
{
    $visitors = DB::table('visitor_sessions')->count();

    $sectionViews = DB::table('visitor_events')
        ->where('event_name', 'section_view')
        ->count();

    $clicks = DB::table('visitor_events')
        ->where('event_name', 'like', '%click%')
        ->count();

    $leads = DB::table('leads')->count();

    return response()->json([
        [
            'step' => 'Visitors',
            'key' => 'visitors',
            'total' => $visitors,
            'rate_from_previous' => 100,
        ],
        [
            'step' => 'Section Views',
            'key' => 'section_views',
            'total' => $sectionViews,
            'rate_from_previous' => $visitors > 0 ? round(($sectionViews / $visitors) * 100, 2) : 0,
        ],
        [
            'step' => 'Clicks',
            'key' => 'clicks',
            'total' => $clicks,
            'rate_from_previous' => $sectionViews > 0 ? round(($clicks / $sectionViews) * 100, 2) : 0,
        ],
        [
            'step' => 'Leads',
            'key' => 'leads',
            'total' => $leads,
            'rate_from_previous' => $clicks > 0 ? round(($leads / $clicks) * 100, 2) : 0,
        ],
    ]);
}
public function sectionConversion()
{
    $sections = DB::table('visitor_events')
        ->where('event_name', 'section_view')
        ->whereNotNull('section_key')
        ->distinct()
        ->pluck('section_key');

    $result = [];

    foreach ($sections as $section) {

        $views = DB::table('visitor_events')
            ->where('event_name', 'section_view')
            ->where('section_key', $section)
            ->count();

        $clicks = DB::table('visitor_events')
            ->where('event_name', 'like', '%click%')
            ->where('section_key', $section)
            ->count();

        $leads = DB::table('leads')
            ->where('source_section', $section)
            ->count();

        $result[] = [
            'section' => $section,
            'views' => $views,
            'clicks' => $clicks,
            'leads' => $leads,
            'conversion_rate' => $views > 0 ? round(($leads / $views) * 100, 2) : 0
        ];
    }

    return response()->json($result);
}
}
