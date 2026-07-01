<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function dashboard()
    {
        if (! session()->get('user_id')) {
            return redirect()->to('/login');
        }
        return view('auth/dashboard', ['userName' => session()->get('user_name')]);
    }
}