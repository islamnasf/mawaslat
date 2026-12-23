<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:rider,driver'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => mb_strtolower($data['email']),
            'phone' => $data['phone'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'driver') {
            return redirect()->route('driver.apply')->with('ok', __('ui.auth.registered_driver'));
        }

        return redirect()->route('rider.index')->with('ok', __('ui.auth.registered_rider'));
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['email' => mb_strtolower($data['email']), 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => __('ui.auth.bad_credentials')])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }
        if ($user->role === 'driver') {
            $driver = $user->driver;
            if (! $driver || $driver->status !== 'approved') {
                return redirect()->route('driver.apply');
            }

            return redirect()->route('driver.index');
        }

        return redirect()->route('rider.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
