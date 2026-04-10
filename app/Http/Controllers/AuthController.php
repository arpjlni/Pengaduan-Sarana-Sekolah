<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Siswa;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role'     => 'required|in:admin,siswa',
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->role === 'admin') {
            return $this->loginAdmin($request);
        }

        return $this->loginSiswa($request);
    }

    private function loginAdmin(Request $request)
    {
        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['login' => 'Username atau password salah.'])->withInput();
        }

        session(['role' => 'admin', 'admin_id' => $admin->id, 'admin_username' => $admin->username]);
        return redirect()->route('admin.dashboard');
    }

    private function loginSiswa(Request $request)
    {
        $siswa = Siswa::where('nis', $request->username)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return back()->withErrors(['login' => 'NIS atau password salah.'])->withInput();
        }

        session(['role' => 'siswa', 'siswa_nis' => $siswa->nis, 'siswa_kelas' => $siswa->kelas]);
        return redirect()->route('siswa.dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
