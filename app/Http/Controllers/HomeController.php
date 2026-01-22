<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home');
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            // Redirect ke dashboard admin
            return view('admin.dashboard');
        } else {
            // Redirect ke dashboard siswa
            return view('siswa.dashboard');
        }
    }
}