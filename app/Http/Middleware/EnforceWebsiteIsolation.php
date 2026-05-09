<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnforceWebsiteIsolation
{
    public function handle(Request $request, Closure $next)
    {
        // 1. website_id mandatory check
        if (!$request->has('website_id')) {
            return response()->json([
                'status' => 'blocked',
                'message' => 'website_id is required'
            ], 403);
        }

        // 2. validate website exists + active
        $website = DB::table('websites')
            ->where('id', $request->website_id)
            ->where('is_active', true)
            ->first();

        if (!$website) {
            return response()->json([
                'status' => 'blocked',
                'message' => 'Invalid website context'
            ], 403);
        }

        return $next($request);
    }
}
