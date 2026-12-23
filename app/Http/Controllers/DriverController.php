<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\Setting;
use App\Models\WalletTransaction;
use App\Support\Pricing;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    private function driver(Request $request): Driver
    {
        $id = $request->session()->get('driver_id');
        $driver = $id ? Driver::find($id) : null;
        $driver = $driver ?: Driver::orderBy('id')->first();
        $request->session()->put('driver_id', $driver->id);

        return $driver;
    }

    public function index(Request $request)
    {
        $driver = $this->driver($request);

        return view('driver.index', [
            'driver' => $driver->load('user'),
            'drivers' => Driver::with('user')->get(),
            'active' => $driver->activeRide(),
            'requests' => Ride::with('rider')->where('status', 'requested')->latest()->take(6)->get(),
            'today' => $this->todayStats($driver),
            'commissionPct' => Setting::get('commission_pct'),
            'cap' => Setting::get('daily_cap'),
        ]);
    }

    public function switchDriver(Request $request, Driver $driver)
    {
        $request->session()->put('driver_id', $driver->id);

        return redirect()->route('driver.index');
    }

    public function toggle(Request $request)
    {
        $driver = $this->driver($request);
        $driver->update(['is_online' => ! $driver->is_online]);

        return redirect()->route('driver.index');
    }

    public function accept(Request $request, Ride $ride)
    {
        $driver = $this->driver($request);
        if ($ride->status === 'requested' && ! $driver->activeRide()) {
            $ride->update(['driver_id' => $driver->id, 'status' => 'accepted', 'accepted_at' => now()]);
        }

        return redirect()->route('driver.ride', $ride);
    }

    public function reject(Request $request, Ride $ride)
    {
        return redirect()->route('driver.index')->with('ok', __('ui.driver.reject_ok'));
    }

    public function show(Request $request, Ride $ride)
    {
        return view('driver.ride', [
            'ride' => $ride->load('rider', 'driver.user'),
            'driver' => $this->driver($request),
            'commissionPct' => Setting::get('commission_pct'),
        ]);
    }

    public function start(Request $request, Ride $ride)
    {
        if ($ride->status === 'accepted') {
            $ride->update(['status' => 'in_progress', 'started_at' => now()]);
        }

        return redirect()->route('driver.ride', $ride);
    }

    public function complete(Request $request, Ride $ride)
    {
        if ($ride->status !== 'in_progress' || ! $ride->driver) {
            return redirect()->route('driver.ride', $ride);
        }

        $driver = $ride->driver;
        $quote = Pricing::estimate($ride->pickup_lat, $ride->pickup_lng, $ride->drop_lat, $ride->drop_lng, $driver);

        $ride->update([
            'status' => 'completed',
            'completed_at' => now(),
            'commission' => $quote['commission'],
            'driver_earning' => $quote['driver_earning'],
        ]);

        WalletTransaction::create([
            'driver_id' => $driver->id,
            'ride_id' => $ride->id,
            'type' => 'earning',
            'amount' => $quote['driver_earning'],
            'note' => __('ui.driver.trip_note') . ' #' . $ride->id,
        ]);

        $driver->increment('balance', $quote['driver_earning']);
        $driver->increment('trips_count');

        return redirect()->route('driver.ride', $ride);
    }

    public function wallet(Request $request)
    {
        $driver = $this->driver($request);

        return view('driver.wallet', [
            'driver' => $driver->load('user'),
            'transactions' => $driver->transactions()->latest()->take(30)->get(),
            'today' => $this->todayStats($driver),
            'cap' => Setting::get('daily_cap'),
            'commissionPct' => Setting::get('commission_pct'),
        ]);
    }

    private function todayStats(Driver $driver): array
    {
        $rides = $driver->rides()->where('status', 'completed')->whereDate('completed_at', today());

        return [
            'trips' => (clone $rides)->count(),
            'gross' => round((float) (clone $rides)->sum('fare'), 2),
            'commission' => round((float) (clone $rides)->sum('commission'), 2),
            'net' => round((float) (clone $rides)->sum('driver_earning'), 2),
        ];
    }
}
