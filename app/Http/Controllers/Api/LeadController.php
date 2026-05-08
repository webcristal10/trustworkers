<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $session = DB::table('visitor_sessions')
            ->where('session_uuid', $request->input('session_id'))
            ->first();

        $leadId = DB::table('leads')->insertGetId([
            'lead_uuid' => (string) Str::uuid(),
            'session_id' => $session->id ?? null,
            'visitor_uuid' => $request->input('visitor_id'),
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'source_page' => $request->input('page_url'),
            'source_section' => $request->input('section'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

            DB::table('visitor_events')
    ->where('session_id', $session->id)
    ->update([
        'lead_id' => $leadId
    ]);

        return response()->json([
            'status' => 'lead_saved',
            'lead_id' => $leadId
        ]);
    }
}
