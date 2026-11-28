<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Menampilkan halaman register
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    // Proses registrasi applicant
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
            'address' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {

            // Membuat akun user
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'applicant',
            ]);

            // Membuat profil applicant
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

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan tunggu verifikasi admin.');
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Admin langsung diarahkan ke dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Memastikan applicant mempunyai profil
        $applicant = $user->applicant;

        if (!$applicant) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Profil applicant tidak ditemukan.');
        }

        // Akun applicant belum diverifikasi
        if ($applicant->account_status === 'pending') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Akun kamu masih menunggu verifikasi admin.');
        }

        // Akun applicant ditolak
        if ($applicant->account_status === 'rejected') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Pendaftaran akun kamu ditolak oleh admin.');
        }

        return redirect()->route('applicant.dashboard');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Berhasil logout.');
    }

    // Redirect berdasarkan role
    private function redirectByRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $applicant = $user->applicant;

        if (!$applicant || $applicant->account_status !== 'approved') {
            Auth::logout();

            return redirect()->route('login');
        }

        return redirect()->route('applicant.dashboard');
    }
}