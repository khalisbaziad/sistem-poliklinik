<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani autentikasi pengguna untuk aplikasi dan
    | mengarahkan mereka ke layar beranda (home). Controller ini menggunakan
    | trait untuk menyediakan fungsinya ke aplikasi Anda secara instan.
    |
    */

    use AuthenticatesUsers;

    /**
     * Ke mana harus mengarahkan pengguna setelah login.
     * Kita arahkan ke /home agar diproses oleh logic role di web.php
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Buat instance controller baru.
     *
     * @return void
     */
    public function __construct()
    {
        // Middleware guest memastikan user yang sudah login tidak bisa akses halaman login lagi
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}