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

    public function insights(Request $request)
    {
        $views = $this->eventsQuery($request)
            ->select('section_key', DB::raw('COUNT(*) as views'))
            ->where('event_name', 'section_view')
            ->whereNotNull('section_key')
            ->groupBy('section_key')
            ->pluck('views', 'section_key');

        $clicks = $this->eventsQuery($request)
            ->select('section_key', DB::raw('COUNT(*) as clicks'))
            ->where('event_name', 'like', '%click%')
            ->whereNotNull('section_key')
            ->groupBy('section_key')
            ->pluck('clicks', 'section_key');

        $leads = $this->leadsQuery($request)
            ->select('leads.source_section', DB::raw('COUNT(*) as leads'))
            ->whereNotNull('leads.source_section')
            ->groupBy('leads.source_section')
            ->pluck('leads', 'source_section');

        $sections = collect($views->keys())
            ->merge($clicks->keys())
            ->merge($leads->keys())
            ->unique()
            ->values();

        $rows = $sections->map(function ($section) use ($views, $clicks, $leads) {
            $viewCount = (int) ($views[$section] ?? 0);
            $clickCount = (int) ($clicks[$section] ?? 0);
            $leadCount = (int) ($leads[$section] ?? 0);

            return [
                'section' => $section,
                'views' => $viewCount,
                'clicks' => $clickCount,
                'leads' => $leadCount,
                'click_rate' => $viewCount > 0 ? round(($clickCount / $viewCount) * 100, 2) : 0,
                'lead_rate' => $viewCount > 0 ? round(($leadCount / $viewCount) * 100, 2) : 0,
            ];
        })->values();

        $insights = [];

        $bestLeadSection = $rows
            ->filter(fn ($row) => $row['views'] > 0 && $row['leads'] > 0)
            ->sortByDesc('lead_rate')
            ->first();

        if ($bestLeadSection) {
            $insights[] = [
                'type' => 'success',
                'title' => 'Best converting section',
                'message' => "{$bestLeadSection['section']} is currently your strongest lead-generating section with {$bestLeadSection['lead_rate']}% view-to-lead rate.",
                'section' => $bestLeadSection['section'],
                'metric' => $bestLeadSection['lead_rate'] . '%',
            ];
        }

        $weakSection = $rows
            ->filter(fn ($row) => $row['views'] >= 5 && $row['clicks'] == 0 && $row['leads'] == 0)
            ->sortByDesc('views')
            ->first();

        if ($weakSection) {
            $insights[] = [
                'type' => 'warning',
                'title' => 'High views but no action',
                'message' => "{$weakSection['section']} is getting attention but not generating clicks or leads. Review the CTA, copy, or offer here.",
                'section' => $weakSection['section'],
                'metric' => $weakSection['views'] . ' views',
            ];
        }

        $strongClickSection = $rows
            ->filter(fn ($row) => $row['views'] > 0 && $row['clicks'] > 0)
            ->sortByDesc('click_rate')
            ->first();

        if ($strongClickSection) {
            $insights[] = [
                'type' => 'opportunity',
                'title' => 'Strong engagement signal',
                'message' => "{$strongClickSection['section']} has the highest click engagement at {$strongClickSection['click_rate']}%. Consider placing a stronger lead capture near this section.",
                'section' => $strongClickSection['section'],
                'metric' => $strongClickSection['click_rate'] . '%',
            ];
        }

        $clickedButNoLead = $rows
            ->filter(fn ($row) => $row['clicks'] >= 3 && $row['leads'] == 0)
            ->sortByDesc('clicks')
            ->first();

        if ($clickedButNoLead) {
            $insights[] = [
                'type' => 'danger',
                'title' => 'Clicks not turning into leads',
                'message' => "{$clickedButNoLead['section']} is getting clicks but no leads. The next step after click may be confusing, slow, or weak.",
                'section' => $clickedButNoLead['section'],
                'metric' => $clickedButNoLead['clicks'] . ' clicks',
            ];
        }

        if (empty($insights)) {
            $insights[] = [
                'type' => 'neutral',
                'title' => 'Collecting intelligence',
                'message' => 'Not enough activity yet. Keep tracking visitors and this panel will detect conversion opportunities automatically.',
                'section' => null,
                'metric' => 'Learning',
            ];
        }

        return response()->json([
            'insights' => $insights,
            'sections' => $rows,
        ]);
    }

    public function sectionConversion(Request $request)
    {
        $views = $this->eventsQuery($request)
            ->select('section_key', DB::raw('COUNT(*) as views'))
            ->where('event_name', 'section_view')
            ->whereNotNull('section_key')
            ->groupBy('section_key')
            ->pluck('views', 'section_key');

        $clicks = $this->eventsQuery($request)
            ->select('section_key', DB::raw('COUNT(*) as clicks'))
            ->where('event_name', 'like', '%click%')
            ->whereNotNull('section_key')
            ->groupBy('section_key')
            ->pluck('clicks', 'section_key');

        $leads = $this->leadsQuery($request)
            ->select('leads.source_section', DB::raw('COUNT(*) as leads'))
            ->whereNotNull('leads.source_section')
            ->groupBy('leads.source_section')
            ->pluck('leads', 'source_section');

        $sections = collect($views->keys())
            ->merge($clicks->keys())
            ->merge($leads->keys())
            ->unique()
            ->values();

        $result = [];

        foreach ($sections as $section) {
            $viewCount = (int) ($views[$section] ?? 0);
            $clickCount = (int) ($clicks[$section] ?? 0);
            $leadCount = (int) ($leads[$section] ?? 0);

            $result[] = [
                'section' => $section,
                'views' => $viewCount,
                'clicks' => $clickCount,
                'leads' => $leadCount,
                'conversion_rate' => $viewCount > 0
                    ? round(($leadCount / $viewCount) * 100, 2)
                    : 0,
            ];
        }

        return response()->json($result);
    }

    public function visitorJourneys(Request $request)
    {
        $limit = min((int) $request->query('limit', 20), 100);

        $sessions = $this->sessionsQuery($request)
            ->select(
                'id',
                'session_uuid',
                'visitor_uuid',
                'landing_page_path',
                'last_page_url',
                'referrer',
                'utm_source',
                'utm_medium',
                'utm_campaign',
                'started_at',
                'last_seen_at'
            )
            ->orderByDesc('last_seen_at')
            ->limit($limit)
            ->get();

        if ($sessions->isEmpty()) {
            return response()->json([]);
        }

        $sessionIds = $sessions->pluck('id');

        $events = $this->eventsQuery($request)
            ->whereIn('session_id', $sessionIds)
            ->select(
                'id',
                'session_id',
                'lead_id',
                'event_name',
                'event_category',
                'page_path',
                'page_title',
                'section_key',
                'element_key',
                'element_text',
                'event_data',
                'created_at'
            )
            ->orderBy('created_at')
            ->get()
            ->groupBy('session_id');

        $leads = $this->leadsQuery($request)
            ->whereIn('leads.session_id', $sessionIds)
            ->select(
                'leads.id',
                'leads.session_id',
                'leads.name',
                'leads.phone',
                'leads.source_page',
                'leads.source_section',
                'leads.created_at'
            )
            ->orderBy('leads.created_at')
            ->get()
            ->groupBy('session_id');

        $result = $sessions->map(function ($session) use ($events, $leads) {
            $sessionEvents = $events->get($session->id, collect());
            $sessionLeads = $leads->get($session->id, collect());

            $journey = $sessionEvents->map(function ($event) {
                return [
                    'type' => $event->event_name,
                    'category' => $event->event_category,
                    'page_path' => $event->page_path,
                    'page_title' => $event->page_title,
                    'section' => $event->section_key,
                    'element_key' => $event->element_key,
                    'element_text' => $event->element_text,
                    'lead_id' => $event->lead_id,
                    'event_data' => $event->event_data ? json_decode($event->event_data, true) : null,
                    'time' => $event->created_at,
                ];
            })->values();

            foreach ($sessionLeads as $lead) {
                $journey->push([
                    'type' => 'lead_submit',
                    'category' => 'conversion',
                    'page_path' => $lead->source_page,
                    'page_title' => null,
                    'section' => $lead->source_section,
                    'element_key' => null,
                    'element_text' => 'Lead submitted',
                    'lead_id' => $lead->id,
                    'event_data' => [
                        'name' => $lead->name,
                        'phone' => $lead->phone,
                    ],
                    'time' => $lead->created_at,
                ]);
            }

            $journey = $journey->sortBy('time')->values();

            return [
                'session_id' => $session->id,
                'session_uuid' => $session->session_uuid,
                'visitor_uuid' => $session->visitor_uuid,
                'landing_page_path' => $session->landing_page_path,
                'last_page_url' => $session->last_page_url,
                'referrer' => $session->referrer,
                'utm' => [
                    'source' => $session->utm_source,
                    'medium' => $session->utm_medium,
                    'campaign' => $session->utm_campaign,
                ],
                'started_at' => $session->started_at,
                'last_seen_at' => $session->last_seen_at,
                'converted' => $sessionLeads->isNotEmpty(),
                'lead_count' => $sessionLeads->count(),
                'event_count' => $sessionEvents->count(),
                'journey' => $journey,
            ];
        });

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
