<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/last-fed', function () {
    $lastFed = DB::table('feeder_logs')
        ->latest('created_at')
        ->first();

    return response()->json([
        'time' => $lastFed->created_at ?? 'Never'
    ]);
});
