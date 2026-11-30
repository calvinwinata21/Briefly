<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Show dedicated demo account selection page.
     */
    public function showDemoAccounts(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.demo-accounts');
    }

    /**
     * Handle login authentication.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            /** @var User $user */
            $user = Auth::user();

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'Kredensial email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Fast role switcher for development and grading evaluation.
     */
    public function switchRole(Request $request): RedirectResponse
    {
        $rawRole = (string) $request->input('role', '');
        $division = $request->input('division');

        if (str_contains($rawRole, ':')) {
            [$role, $division] = explode(':', $rawRole, 2);
        } else {
            $role = $rawRole;
        }

        $validRoles = ['admin', 'designer', 'requester'];

        if (in_array($role, $validRoles, true)) {
            $query = User::where('role', $role);
            if ($role === 'requester' && is_string($division) && in_array($division, User::REQUESTER_DIVISIONS, true)) {
                $query->where('division', $division);
            }

            $user = $query->first() ?? User::where('role', $role)->first();
            if ($user) {
                Auth::login($user);
                $request->session()->regenerate();

                $roleLabel = $user->division ? "{$user->role} - {$user->division}" : $user->role;

                return $this->redirectBasedOnRole($user)->with('success', "Beralih peran menjadi: {$user->name} ({$roleLabel})");
            }
        }

        return back()->with('error', 'Role tidak valid.');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar.');
    }

    /**
     * Redirect user based on their role.
     */
    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.guidelines'),
            'designer' => redirect()->route('designer.dashboard'),
            default => redirect()->route('requester.create'),
        };
    }
}
