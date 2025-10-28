<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    $images = [];
    $files = glob(public_path('images/restaurant_types/*.png', GLOB_BRACE));
    foreach ($files as $file) {
        $filename = basename($file);
        $images[$filename] = $filename;
    }
    dd($files, $images);
});
Route::get('/', function () {
    return view('welcome');
});

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

//test email
Route::get('/test-email', function () {
    $details = [
        'title' => 'Mail from Laravel',
        'body' => 'This is for testing email using smtp.'
    ];

    \Illuminate\Support\Facades\Mail::to('bdlogicalerror@gmail.com')->send(new \App\Mail\TestMail($details));
});

Route::get('/run-artisan/{cmd}', function ($cmd) {
    // Optional: restrict access (e.g., by IP or secret token)
    if (request('key') !== 'munna9071') {
        abort(403);
    }

    try {
        Artisan::call($cmd);
        return response()->json([
            'output' => Artisan::output(),
            'status' => 'ok',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'status' => 'error',
        ]);
    }
});
