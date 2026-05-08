<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    public function index()
    {
        $websites = DB::table('websites')
            ->orderByDesc('id')
            ->get();

        return view('websites.index', compact('websites'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:255'],
        ]);

        DB::table('websites')->insert([
            'name' => $data['name'],
            'domain' => preg_replace('#^https?://#', '', rtrim($data['domain'], '/')),
            'tracking_key' => 'tw_' . Str::random(32),
            'is_active' => true,
            'settings' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/websites')->with('success', 'Website created successfully.');
    }

    public function toggle(int $id)
    {
        $website = DB::table('websites')->where('id', $id)->first();

        abort_if(! $website, 404);

        DB::table('websites')->where('id', $id)->update([
            'is_active' => ! $website->is_active,
            'updated_at' => now(),
        ]);

        return redirect('/websites')->with('success', 'Website status updated.');
    }
}
