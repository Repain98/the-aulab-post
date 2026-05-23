<?php

namespace App\Http\Controllers;
class PublicController extends Controller
{
    public function homepage()
    {
        return view('welcome');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }
}
