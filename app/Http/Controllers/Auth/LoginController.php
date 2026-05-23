<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'status' => 'active',
        ])) {
            return back()
                ->withErrors(['email' => 'Invalid credentials or inactive account.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $role = Auth::user()->role?->role_name ?? '';
        $request->session()->put('role', $role);

        return match ($role) {
            'admin', 'super_admin' => redirect()->route('admin.users'),
            'dswd' => redirect()->route('dswd.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
