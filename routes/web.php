<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\WebsiteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/websites', [WebsiteController::class, 'index']);
Route::post('/websites', [WebsiteController::class, 'store']);
Route::post('/websites/{id}/toggle', [WebsiteController::class, 'toggle']);


Route::get('/tw.js', function () {

    $path = public_path('js/trustworkers-tracker.js');

    abort_unless(file_exists($path), 404);

    return response(file_get_contents($path), 200)
        ->header('Content-Type', 'application/javascript')
        ->header('Cache-Control', 'public, max-age=3600');
});
