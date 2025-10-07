<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// buat middleware
// php artisan make:middleware AdminMiddleware
// php artisan make:middleware PetugasMiddleware
// php artisan make:middleware UserMiddleware
// tambahkan config middleware di file "bootstrap/app.php"

class AuthApiController extends Controller
{
    public function indexUser(){
        return view('main.user');
    }

    public function indexPetugas(){
        return view('main.petugas');
    }

    public function indexAdmin(){
        return view('main.admin');
    }

    public function login(){
        return view('main.login');
    }

    public function loginProses(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $login = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if(Auth::attempt($login)){
            if(Auth::user()->level === 'admin'){
                return redirect('/index/admin')->with('success', Auth::user()->name . " Anda Berhasil Login");
            }else if(Auth::user()->level === 'petugas'){
                return redirect('/index/petugas')->with('success', Auth::user()->name . " Anda Berhasil Login");
            }else{
                return redirect('/index/user')->with('success', Auth::user()->name . " Anda Berhasil Login");
            }
        }else{
            return redirect('/login')->with('error','Email atau Password Anda salah');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect('/login')->with('success','Anda telah logout');
    }
}
