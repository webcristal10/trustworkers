<?php

$file = file_get_contents('app/Http/Controllers/Api/TrackingController.php');

/**
 * FORCE website_id injection in inserts
 */
$file = preg_replace(
    '/DB::table\([\'"]visitor_sessions[\'"]\)->insert\(\[/',
    'DB::table(\'visitor_sessions\')->insert([
    \'website_id\' => request(\'website_id\'),',
    $file
);

$file = preg_replace(
    '/DB::table\([\'"]visitor_events[\'"]\)->insert\(\[/',
    'DB::table(\'visitor_events\')->insert([
    \'website_id\' => request(\'website_id\'),',
    $file
);

file_put_contents('app/Http/Controllers/Api/TrackingController.php', $file);

echo "TrackingController patched\n";
