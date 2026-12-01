<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showChildLogin(): View
    {
        return view('auth.child-login');
    }

    public function loginChild(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'participant_code' => ['required', 'string', 'max:32'],
            'pin' => ['required', 'string', 'min:4', 'max:12'],
        ], [
            'participant_code.required' => 'Kode peserta wajib diisi.',
            'pin.required' => 'PIN wajib diisi.',
            'pin.min' => 'PIN minimal 4 karakter.',
        ]);

        $code = strtoupper(trim($credentials['participant_code']));
        $throttleKey = 'child-login:' . Str::lower($code) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('participant_code'))
                ->withErrors(['participant_code' => "Terlalu banyak percobaan PIN. Coba lagi dalam {$seconds} detik."]);
        }

        $child = Child::with('user')
            ->where('participant_code', $code)
            ->first();

        if (! $child) {
            $isStaffUsername = User::where('username', trim($credentials['participant_code']))
                ->whereIn('role', ['admin', 'teacher'])
                ->exists();

            if ($isStaffUsername) {
                return back()
                    ->withInput($request->only('participant_code'))
                    ->withErrors(['participant_code' => 'Akun Guru/Admin silakan masuk melalui tombol "Login Guru / Admin" di bawah.']);
            }
        }

        if (! $child || ! $child->user || ! Hash::check($credentials['pin'], $child->user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('participant_code'))
                ->withErrors(['participant_code' => 'Kode peserta atau PIN tidak sesuai.']);
        }

        if ($child->status !== 'active' || ! $child->user->isActive()) {
            return back()
                ->withInput($request->only('participant_code'))
                ->withErrors(['participant_code' => 'Akun peserta sedang nonaktif. Hubungi kakak pembina/guru.']);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($child->user, true);
        $request->session()->regenerate();

        return redirect()->route('child.home');
    }

    public function showStaffLogin(): View
    {
        return view('auth.staff-login');
    }

    public function loginStaff(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $username = trim($credentials['username']);
        $throttleKey = 'staff-login:' . Str::lower($username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."]);
        }

        $user = User::where('username', $username)
            ->whereIn('role', ['admin', 'teacher'])
            ->first();

        if (! $user) {
            $isChildCode = Child::where('participant_code', strtoupper($username))->exists();
            if ($isChildCode) {
                return back()
                    ->withInput($request->only('username'))
                    ->withErrors(['username' => 'Kode peserta anak silakan masuk melalui halaman Login Anak.']);
            }
        }

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan.']);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('teacher.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $isStaff = Auth::user()?->isAdmin() || Auth::user()?->isTeacher();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $isStaff
            ? redirect()->route('staff.login')
            : redirect()->route('login');
    }
}
