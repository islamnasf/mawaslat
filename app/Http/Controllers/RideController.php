<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\Setting;
use App\Models\User;
use App\Support\Pricing;
use Illuminate\Http\Request;

class RideController extends Controller
{
    private function rider(Request $request): User
    {
        $id = $request->session()->get('rider_id');
        $rider = $id ? User::where('role', 'rider')->find($id) : null;
        $rider = $rider ?: User::where('role', 'rider')->orderBy('id')->first();
        $request->session()->put('rider_id', $rider->id);

        return $rider;
    }

    public function index(Request $request)
    {
        $rider = $this->rider($request);
        $active = Ride::where('rider_id', $rider->id)
            ->whereIn('status', ['requested', 'accepted', 'in_progress'])
            ->latest()->first();
        if ($active) {
            return redirect()->route('rider.ride', $active);
        }

        return view('rider.index', [
            'rider' => $rider,
            'riders' => User::where('role', 'rider')->get(),
            'places' => Pricing::PLACES,
            'history' => Ride::with('driver.user')->where('rider_id', $rider->id)->latest()->take(5)->get(),
            'maxSurge' => Setting::get('max_surge'),
            'commissionPct' => Setting::get('commission_pct'),
            'bookingFee' => Setting::get('booking_fee'),
        ]);
    }

    public function switchRider(Request $request, User $user)
    {
        $request->session()->put('rider_id', $user->id);

        return redirect()->route('rider.index');
    }

    public function estimate(Request $request)
    {
        $data = $request->validate([
            'pickup_lat' => ['required', 'numeric'],
            'pickup_lng' => ['required', 'numeric'],
            'drop_lat' => ['required', 'numeric'],
            'drop_lng' => ['required', 'numeric'],
        ]);

        return response()->json(Pricing::estimate(
            (float) $data['pickup_lat'], (float) $data['pickup_lng'],
            (float) $data['drop_lat'], (float) $data['drop_lng']
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pickup_name' => ['required', 'string', 'max:120'],
            'pickup_lat' => ['required', 'numeric'],
            'pickup_lng' => ['required', 'numeric'],
            'drop_name' => ['required', 'string', 'max:120'],
            'drop_lat' => ['required', 'numeric'],
            'drop_lng' => ['required', 'numeric'],
        ]);

        $rider = $this->rider($request);
        $quote = Pricing::estimate(
            (float) $data['pickup_lat'], (float) $data['pickup_lng'],
            (float) $data['drop_lat'], (float) $data['drop_lng']
        );

        $ride = Ride::create(array_merge($data, [
            'rider_id' => $rider->id,
            'distance_km' => $quote['distance_km'],
            'duration_min' => $quote['duration_min'],
            'surge' => $quote['surge'],
            'fare' => $quote['fare'],
            'booking_fee' => $quote['booking_fee'],
            'status' => 'requested',
        ]));

        return redirect()->route('rider.ride', $ride);
    }

    public function show(Request $request, Ride $ride)
    {
        return view('rider.show', [
            'ride' => $ride->load('driver.user'),
            'rider' => $this->rider($request),
            'commissionPct' => Setting::get('commission_pct'),
            'bookingFee' => Setting::get('booking_fee'),
        ]);
    }

    public function status(Ride $ride)
    {
        $ride->load('driver.user');
        $driver = $ride->driver;

        $position = null;
        if ($driver && $ride->status === 'accepted' && $ride->accepted_at) {
            $elapsed = min(90, max(0, (int) $ride->accepted_at->diffInSeconds(now())));
            $t = $elapsed / 90;
            $startLat = $driver->lat ?: $ride->pickup_lat + 0.02;
            $startLng = $driver->lng ?: $ride->pickup_lng + 0.02;
            $position = [
                'lat' => round($startLat + ($ride->pickup_lat - $startLat) * $t, 6),
                'lng' => round($startLng + ($ride->pickup_lng - $startLng) * $t, 6),
                'eta' => max(0, (int) ceil((1 - $t) * 4)),
            ];
        } elseif ($driver && in_array($ride->status, ['in_progress', 'completed'], true)) {
            $position = ['lat' => $ride->drop_lat, 'lng' => $ride->drop_lng, 'eta' => 0];
        }

        return response()->json([
            'status' => $ride->status,
            'status_label' => __('ui.status.' . $ride->status),
            'driver' => $driver ? [
                'name' => $driver->user->name,
                'car' => $driver->car_model . ' - ' . $driver->car_color,
                'plate' => $driver->plate,
                'rating' => $driver->rating,
                'phone' => $driver->user->phone,
            ] : null,
            'position' => $position,
            'fare' => $ride->fare,
            'commission' => $ride->commission,
            'earning' => $ride->driver_earning,
            'rating' => $ride->rating,
        ]);
    }

    public function simulate(Ride $ride)
    {
        if ($ride->status !== 'requested') {
            return response()->json(['ok' => false, 'status' => $ride->status]);
        }

        $driver = Driver::where('is_online', true)
            ->whereDoesntHave('rides', fn ($q) => $q->whereIn('status', ['accepted', 'in_progress']))
            ->get()
            ->sortBy(fn ($d) => Pricing::haversine($d->lat ?? 30.05, $d->lng ?? 31.24, $ride->pickup_lat, $ride->pickup_lng))
            ->first();

        if (! $driver) {
            return response()->json(['ok' => false, 'reason' => 'no_driver']);
        }

        $ride->update(['driver_id' => $driver->id, 'status' => 'accepted', 'accepted_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function cancel(Request $request, Ride $ride)
    {
        if ($ride->isActive()) {
            $fee = $ride->status === 'accepted' ? 5 : 0;
            $ride->update([
                'status' => 'cancelled',
                'cancelled_by' => 'rider',
                'cancel_reason' => (string) $request->input('reason', ''),
                'cancelled_at' => now(),
            ]);
            $request->session()->flash('cancelled_fee', $fee);
        }

        return redirect()->route('rider.index');
    }

    public function rate(Request $request, Ride $ride)
    {
        $data = $request->validate(['rating' => ['required', 'integer', 'min:1', 'max:5']]);
        $ride->update(['rating' => $data['rating']]);

        if ($ride->driver) {
            $avg = Ride::where('driver_id', $ride->driver_id)->whereNotNull('rating')->avg('rating');
            $ride->driver->update(['rating' => round((float) $avg, 1)]);
        }

        return redirect()->route('rider.ride', $ride);
    }
}
