<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function loginAdminPage()
    {
        return view('adminWeb.loginAdminPage');
    }

    public function loginAdminAct(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'email|required',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak sesuai!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Pasword minimal 6 karakter!',
        ]);

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            if (!in_array($user->role, [1, 2])) {
                Auth::logout();
                return back()->withErrors(['loginFailed' => 'Anda tidak memiliki akses admin!']);
            }

            $request->session()
                ->regenerate();

            return redirect()
                ->intended('/dashboardAdmin')
                ->with(['success', 'Selamat datang, ' . $user->name]);
        }

        return back()
            ->withErrors(['loginFailed' => 'Email atau password salah!'])
            ->onlyInput();
    }

    public function logoutAdminAct(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/loginAdmin');
    }

    public function dashboardAdmin()
    {
        return view('adminWeb.dashboardAdmin');
    }

    //== CLIENT LOGIN ==//

    public function loginClient()
    {
        return view('clientWeb.login');
    }

    public function registerClient()
    {
        return view('clientWeb.register');
    }

    public function actRegisterClient(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|string|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'required|string|max:500',
        ], [
            // Pesan validasi untuk field name
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',

            // Pesan validasi untuk field email
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar, gunakan email lain.',
            'email.string' => 'Email harus berupa teks.',
            'email.max' => 'Email maksimal 255 karakter.',

            // Pesan validasi untuk field password
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',

            // Pesan validasi untuk field alamat
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
        ]);

        try {
            $userCreate = User::create([
                'role' => 0,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'alamat' => $request->alamat,
            ]);

            if ($userCreate) {
                return redirect()->back()->with('successRegister', 'Registrasi berhasil! silahkan hubungin admin untuk mendapatkan konfirmasi melalui email');
            }

            return redirect()->back()->with('failedRegister', 'Registrasi gagal. Silakan periksa kembali data Anda.');
        } catch (\Exception $e) {
            return redirect()->back()->with('failedRegister', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function actLoginClient(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi!',
            'email.email'       => 'Format email tidak sesuai!',
            'password.required' => 'Password wajib diisi!',
            'password.min'      => 'Password minimal 6 karakter!',
        ]);

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            if (!in_array($user->role, [0])) {
                Auth::logout();
                return back()->withErrors([
                    'loginFailed' => 'Gagal login, silakan periksa kembali data Anda.'
                ]);
            }

            if (!in_array($user->isActive, [1])) {
                Auth::logout();
                return back()->withErrors([
                    'accountNotConfirmedYet' => 'Akun Anda belum terkonfirmasi oleh admin. Silakan hubungi admin.'
                ]);
            }

            $request->session()->regenerate();

            return redirect()
                ->intended('/dashboard')
                ->with('success', 'Selamat datang, ' . $user->name);
        }

        // Jika login gagal
        return back()
            ->withErrors(['loginFailed' => 'Email atau password salah!'])
            ->onlyInput();
    }

    public function logoutAct(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
