<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

class akun extends Controller
{
    public function register()
    {
        return view("akun.register");
    }

    public function registerproses(Request $request)
    {
        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);
        Session::flash('pesan', "Selamat anda sudah berhasil daftar akun anda");
        return redirect('register');
    }

    public function login()
    {
        if (Auth::check()) {
            return redirect('home');
        } else {
            return view('akun.login');
        }
    }

    public function loginproses(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $user = User::where('username', $username)->first();

        if (!$user) {
            Session::flash('error', 'User tidak ditemukan');
            return redirect('/');
        }

        if (Hash::check($password, $user->password)) {
            Auth::login($user);
            return redirect('home');
        } else {
            Session::flash('error', 'Password salah');
            return redirect('/');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function home()
    {
        $jumlahProduk = Produk::count();
        return view('produk.home', compact('jumlahProduk'));
    }
}
