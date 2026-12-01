<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'nik_nisn' => 'required|string|max:255|unique:applicants,nik_nisn',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:16000',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'applicant',
            ]);

            Applicant::create([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'nik_nisn' => $validated['nik_nisn'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'account_status' => 'pending',
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Masuk untuk melihat status verifikasi akun.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'admin') {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        if (!$user->applicant) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Profil pendaftar tidak ditemukan.');
        }

        if ($user->applicant->account_status !== 'approved') {
            $request->session()->forget('url.intended');

            return redirect()->route('applicant.account-status');
        }

        $intended = $request->session()->pull('url.intended');
        if (is_string($intended) && str_starts_with($intended, url('/applicant').'/')) {
            return redirect()->to($intended);
        }

        return redirect()->route('applicant.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Berhasil keluar.');
    }
}
