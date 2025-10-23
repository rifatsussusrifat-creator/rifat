<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\support\facades\Auth;


class akun extends Controller
{
  public function register(){
        return view ("akun.register");
    }
    public function registerproses(Request $request){
        $user=User::create([
            'email'=>$request->email,
            'username'=>$request->username,
            'role'=>$request->role,
            'password'=>Hash::make($request->password),
        ]);
        Session::flash('pesan',"selamat anda sudah berhasil daftar akun anda");
        return redirect('register');
    }
   
    public function login()
    {
        if (auth::check()) {
            return redirect('home');
        }else{
            return view('akun.login');
        }
}


    public function loginproses(Request $request)
{
    $data = [
        'username' => $request->input('username'),
        'password' => $request->input('password'),
    ];
    
    if (auth::Attempt($data)) {
        return redirect('home');
    }else{
        session::flash('error', 'username atau Password salah');
        return redirect('/');
    }
}

   

     public function logout()
{
    auth::logout();
    return redirect('/');
}
public function home()
{
    return view('produk.home');
}
}