<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // MAIN DASHBOARD
    public function index()
    {
        $temp = DB::table('temperature_readings')->latest()->first();
        $ph   = DB::table('ph_readings')->latest()->first();
        $tur  = DB::table('turbidity_readings')->latest()->first();

        $lastFed = DB::table('feeder_logs')
            ->orderBy('created_at', 'desc')
            ->first();
        return view('dashboard', compact('temp', 'ph', 'tur', 'lastFed'));
    }

    // TEMPERATURE PAGE
    public function temperature()
    {
        $data = DB::table('temperature_readings')
            ->orderBy('created_at')
            ->get();

        return view('temperature', compact('data'));
    }

    // PH PAGE
    public function ph()
    {
        $data = DB::table('ph_readings')
            ->orderBy('created_at')
            ->get();

        return view('ph', compact('data'));
    }

    // TURBIDITY PAGE
    public function turbidity()
    {
        $data = DB::table('turbidity_readings')
            ->orderBy('created_at')
            ->get();

        return view('turbidity', compact('data'));
    }
}
