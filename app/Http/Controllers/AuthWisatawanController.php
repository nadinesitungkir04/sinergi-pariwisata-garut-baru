<?php

namespace App\Http\Controllers;

use App\Models\Wisatawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthWisatawanController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:wisatawans,email',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        Wisatawan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'role' => $request->role,
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Wisatawan::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_nama' => $user->nama,
                'user_role' => $user->role,

                'wisatawan_id' => $user->id,
                'wisatawan_nama' => $user->nama,
            ]);

            if ($user->role == 'admin') {
                return redirect('/admin');
            }

            if ($user->role == 'pemilik_wisata') {
                return redirect('/pemilik-wisata');
            }

            if ($user->role == 'pemilik_penginapan') {
                return redirect('/pemilik-penginapan');
            }

            if ($user->role == 'tour_guide') {
                return redirect('/tour-guide-dashboard');
            }

            return redirect('/wisatawan');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}