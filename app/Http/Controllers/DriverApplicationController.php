<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverApplicationController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'driver', 403);

        return view('driver.apply', ['driver' => $user->driver]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'driver', 403);

        $data = $request->validate([
            'car_model' => ['required', 'string', 'max:60'],
            'car_color' => ['required', 'string', 'max:30'],
            'plate' => ['required', 'string', 'max:20'],
            'license_no' => ['required', 'string', 'max:30'],
        ]);

        $driver = Driver::firstOrNew(['user_id' => $user->id]);
        $driver->fill($data);
        $driver->status = 'pending';
        $driver->submitted_at = now();
        $driver->is_online = false;
        $driver->save();

        return redirect()->route('driver.apply')->with('ok', __('ui.driver_app.sent'));
    }
}
