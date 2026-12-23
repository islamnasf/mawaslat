<?php

namespace App\Http\Controllers;

use App\Models\CommissionPayment;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AdminController extends Controller
{
    public function index()
    {
        $completed = Ride::where('status', 'completed');
        $all = Ride::query();

        $stats = [
            'rides_today' => (clone $all)->whereDate('created_at', today())->count(),
            'completed' => (clone $completed)->count(),
            'cancelled' => (clone $all)->where('status', 'cancelled')->count(),
            'gross' => round((float) (clone $completed)->sum('fare'), 2),
            'commission' => round((float) (clone $completed)->sum('commission'), 2),
            'fees' => round((float) (clone $completed)->sum('booking_fee'), 2),
            'drivers' => Driver::count(),
            'online' => Driver::where('is_online', true)->count(),
        ];
        $stats['revenue'] = round($stats['commission'] + $stats['fees'], 2);
        $stats['cancel_rate'] = ($stats['completed'] + $stats['cancelled']) > 0
            ? round($stats['cancelled'] / ($stats['completed'] + $stats['cancelled']) * 100, 1)
            : 0;

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $count = Ride::where('status', 'completed')->whereDate('completed_at', $day->toDateString())->count();
            $days[] = ['label' => $day->translatedFormat('D'), 'value' => $count];
        }
        $max = max(1, max(array_column($days, 'value')));

        return view('admin.dashboard', [
            'payments' => CommissionPayment::with('driver.user')->where('status', 'pending')->latest()->get(),
            'pending' => Driver::with('user')->where('status', 'pending')->orderBy('submitted_at')->get(),
            'stats' => $stats,
            'days' => $days,
            'max' => $max,
            'rides' => Ride::with('rider', 'driver.user')->latest()->take(25)->get(),
            'drivers' => Driver::with('user')->withCount('rides')->get(),
            'settings' => Setting::allValues(),
        ]);
    }

    public function settings(Request $request)
    {
        $data = $request->validate([
            'commission_pct' => ['required', 'numeric', 'min:0', 'max:40'],
            'booking_fee' => ['required', 'numeric', 'min:0', 'max:50'],
            'max_surge' => ['required', 'numeric', 'min:1', 'max:3'],
            'daily_cap' => ['required', 'numeric', 'min:0', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return redirect()->route('admin.index')->with('ok', __('ui.admin.saved'));
    }

    public function reset()
    {
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

        return redirect()->route('admin.index')->with('ok', __('ui.admin.reset_ok'));
    }

    public function approve(Driver $driver)
    {
        $driver->status = 'approved';
        $driver->approved_at = now();
        $driver->review_note = null;
        $driver->save();

        return back()->with('ok', __('ui.admin.approved', ['name' => $driver->user?->name]));
    }

    public function reject(Request $request, Driver $driver)
    {
        $driver->status = 'rejected';
        $driver->review_note = mb_substr((string) $request->input('note', ''), 0, 200);
        $driver->approved_at = null;
        $driver->save();

        return back()->with('ok', __('ui.admin.rejected', ['name' => $driver->user?->name]));
    }

    public function confirmPayment(CommissionPayment $payment)
    {
        $payment->status = 'confirmed';
        $payment->confirmed_at = now();
        $payment->confirmed_by = auth()->id();
        $payment->save();

        return back()->with('ok', __('ui.pay.confirmed'));
    }

    public function rejectPayment(Request $request, CommissionPayment $payment)
    {
        $payment->status = 'rejected';
        $payment->note = mb_substr((string) $request->input('note', ''), 0, 200);
        $payment->confirmed_at = now();
        $payment->confirmed_by = auth()->id();
        $payment->save();

        return back()->with('ok', __('ui.pay.rejected'));
    }
}
