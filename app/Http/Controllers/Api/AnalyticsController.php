<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    private function websiteId(Request $request): ?int
    {
        if ($request->filled('website_id')) {
            return (int) $request->query('website_id');
        }

        if ($request->filled('tracking_key')) {
            return DB::table('websites')
                ->where('tracking_key', $request->query('tracking_key'))
                ->where('is_active', true)
                ->value('id');
        }

        return DB::table('websites')
            ->where('is_active', true)
            ->orderBy('id')
            ->value('id');
    }

    private function sessionsQuery(Request $request)
    {
        $query = DB::table('visitor_sessions');
        $websiteId = $this->websiteId($request);

        if ($websiteId) {
            $query->where('website_id', $websiteId);
        }

        return $query;
    }

    private function eventsQuery(Request $request)
    {
        $query = DB::table('visitor_events');
        $websiteId = $this->websiteId($request);

        if ($websiteId) {
            $query->where('website_id', $websiteId);
        }

        return $query;
    }

    private function leadsQuery(Request $request)
    {
        $query = DB::table('leads')
            ->join('visitor_sessions', 'leads.session_id', '=', 'visitor_sessions.id')
            ->select('leads.*');

        $websiteId = $this->websiteId($request);

        if ($websiteId) {
            $query->where('visitor_sessions.website_id', $websiteId);
        }

        return $query;
    }

    public function overview(Request $request)
    {
        $totalVisitors = $this->sessionsQuery($request)->count();
        $totalLeads = $this->leadsQuery($request)->count();

        $activeUsers = $this->sessionsQuery($request)
            ->where('last_seen_at', '>=', now()->subSeconds(40))
            ->count();

        return response()->json([
            'website_id' => $this->websiteId($request),
            'total_visitors' => $totalVisitors,
            'total_leads' => $totalLeads,
            'conversion_rate' => $totalVisitors > 0 ? round(($totalLeads / $totalVisitors) * 100, 2) : 0,
            'active_users' => $activeUsers,
        ]);
    }

    public function leadsBySection(Request $request)
    {
        return response()->json(
            $this->leadsQuery($request)
                ->select('leads.source_section', DB::raw('COUNT(*) as total'))
                ->groupBy('leads.source_section')
                ->orderByDesc('total')
                ->get()
        );
    }

    public function topClicks(Request $request)
    {
        return response()->json(
            $this->eventsQuery($request)
                ->select('element_text', DB::raw('COUNT(*) as total'))
                ->where('event_name', 'like', '%click%')
                ->whereNotNull('element_text')
                ->groupBy('element_text')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
        );
    }

    public function topSections(Request $request)
    {
        return response()->json(
            $this->eventsQuery($request)
                ->select('section_key', DB::raw('COUNT(*) as total'))
                ->where('event_name', 'section_view')
                ->whereNotNull('section_key')
                ->groupBy('section_key')
                ->orderByDesc('total')
                ->get()
        );
    }

    public function conversionFunnel(Request $request)
    {
        $visitors = $this->sessionsQuery($request)->count();

        $sectionViews = $this->eventsQuery($request)
            ->where('event_name', 'section_view')
            ->count();

        $clicks = $this->eventsQuery($request)
            ->where('event_name', 'like', '%click%')
            ->count();

        $leads = $this->leadsQuery($request)->count();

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

    public function sectionConversion(Request $request)
    {
        $sections = $this->eventsQuery($request)
            ->where('event_name', 'section_view')
            ->whereNotNull('section_key')
            ->distinct()
            ->pluck('section_key');

        $result = [];

        foreach ($sections as $section) {
            $views = $this->eventsQuery($request)
                ->where('event_name', 'section_view')
                ->where('section_key', $section)
                ->count();

            $clicks = $this->eventsQuery($request)
                ->where('event_name', 'like', '%click%')
                ->where('section_key', $section)
                ->count();

            $leads = $this->leadsQuery($request)
                ->where('leads.source_section', $section)
                ->count();

            $result[] = [
                'section' => $section,
                'views' => $views,
                'clicks' => $clicks,
                'leads' => $leads,
                'conversion_rate' => $views > 0 ? round(($leads / $views) * 100, 2) : 0,
            ];
        }

        return response()->json($result);
    }

    public function liveActivity(Request $request)
    {
        return response()->json(
            $this->eventsQuery($request)
                ->latest()
                ->limit(20)
                ->select('event_name', 'event_category', 'page_path', 'section_key', 'created_at')
                ->get()
        );
    }
}
