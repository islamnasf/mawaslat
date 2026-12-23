<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ride;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'drivers' => Driver::with('user')->get(),
            'ridesCount' => Ride::where('status', 'completed')->count(),
        ]);
    }
}
