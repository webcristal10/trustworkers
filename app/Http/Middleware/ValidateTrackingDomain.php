<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ValidateTrackingDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $trackingKey = $request->input('tracking_key');

        if (! $trackingKey) {
            return response()->json([
                'status' => 'missing_tracking_key',
                'message' => 'Tracking key is required.',
            ], 422);
        }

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

        return $next($request);
    }
}
