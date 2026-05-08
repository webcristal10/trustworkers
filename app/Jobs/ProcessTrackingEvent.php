<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProcessTrackingEvent implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $payload
    ) {}

    public function handle(): void
    {
        DB::table('visitor_events')->insert([
            'event_uuid' => (string) Str::uuid(),
            'session_id' => $this->payload['session_id'],
            'website_id' => $this->payload['website_id'] ?? null,
            'visitor_uuid' => $this->payload['visitor_uuid'],
            'lead_id' => $this->payload['lead_id'],
            'event_name' => $this->payload['event_name'],
            'event_category' => $this->payload['event_category'],
            'page_url' => $this->payload['page_url'],
            'page_path' => $this->payload['page_path'],
            'page_title' => $this->payload['page_title'],
            'referrer' => $this->payload['referrer'],
            'section_key' => $this->payload['section_key'],
            'element_key' => $this->payload['element_key'],
            'element_text' => $this->payload['element_text'],
            'utm_source' => $this->payload['utm_source'],
            'utm_medium' => $this->payload['utm_medium'],
            'utm_campaign' => $this->payload['utm_campaign'],
            'utm_content' => $this->payload['utm_content'],
            'utm_term' => $this->payload['utm_term'],
            'event_data' => json_encode($this->payload['event_data'] ?? []),
            'performance_data' => json_encode($this->payload['performance_data'] ?? []),
            'device_data' => json_encode($this->payload['device_data'] ?? []),
            'geo_data' => json_encode($this->payload['geo_data']),
            'occurred_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
