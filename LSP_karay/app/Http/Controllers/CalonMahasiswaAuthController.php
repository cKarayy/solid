<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CalonMahasiswaAuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|unique:calon_mahasiswa,email',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',          // harus ada huruf kecil
                'regex:/[A-Z]/',          // harus ada huruf besar
                'regex:/[0-9]/',          // harus ada angka
                'regex:/[@$!%*?&#^]/',    // harus ada simbol
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain uppercase, lowercase, number, and special character.',
        ]);

        CalonMahasiswa::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'student',          // <-- default calon mahasiswa
            // 'status_verifikasi' => 'pending',   // kalau kolom ini ada & ingin default
        ]);

        return redirect('/login')->with('success', 'Account created! Please wait for admin verification.');
    }


    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // cari user berdasarkan email
        $user = CalonMahasiswa::where('email', $request->email)->first();

        // cek kalau email / password salah
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Invalid email or password'])
                ->withInput();
        }

        // kalau dia STUDENT, wajib sudah terverifikasi
        if ($user->role === 'student') {

            if ($user->status_verifikasi === 'rejected') {
                return back()
                    ->withErrors(['status' => 'Your account has been rejected by the admin.'])
                    ->withInput();
            }

            if ($user->status_verifikasi !== 'verified') {
                return back()
                    ->withErrors(['status' => 'Your account has not been verified by admin yet.'])
                    ->withInput();
            }
        }


        // login-kan user (guard default: web)
        auth()->login($user);

        // redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        // default: student
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        auth()->logout();

        // Invalidate session & regenerate
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }

    public function showStatusCheckForm()
    {
        // pertama kali buka halaman, belum ada hasil
        return view('mhs.status');
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $mahasiswa = CalonMahasiswa::where('email', $request->email)->first();

        if (! $mahasiswa) {
            return back()
                ->withErrors(['email' => 'No registration found for this email.'])
                ->withInput();
        }

        return view('mhs.status', [
            'mahasiswa' => $mahasiswa,
        ]);
    }
}
