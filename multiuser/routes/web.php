<?php

use App\Http\Controllers\AuthApiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// route khusus akun guest
Route::middleware(['guest'])->group(function(){
    Route::get('/login',[AuthApiController::class,'login'])->name('login');
    Route::post('/login/proses',[AuthApiController::class,'loginProses']);
});

// route redirect lihat lebih detail di "app/Http/Admin|Petugas|User|Middleware.php"
Route::get('/home', function(){
    if(Auth::user()->level === 'admin'){
        return redirect('/index/admin');
    }else if(Auth::user()->level === 'petugas'){
        return redirect('/index/petugas');
    }else{
        return redirect('/index/user');
    }
});

// route untuk user
Route::middleware(['auth','user'])->group(function(){
    Route::get('/index/user',[AuthApiController::class,'indexUser']);
});

// route untuk admin
Route::middleware(['auth','admin'])->group(function(){
    Route::get('/index/admin',[AuthApiController::class,'indexAdmin']);
});

// route untuk petugas
Route::middleware(['auth','petugas'])->group(function(){
    Route::get('/index/petugas',[AuthApiController::class,'indexPetugas']);
});

// di simpan diluar middleware agar user| admin| petugas bisa akses
Route::get('/logout',[AuthApiController::class,'logout']);