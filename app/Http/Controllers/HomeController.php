<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();
        
        if (!$user->role) {
            return redirect('/dashboard');
        }
        
        switch ($user->role->name) {
            case 'admin':
                return redirect('/admin');
            case 'manager':
                return redirect('/management');
            case 'agent':
                return redirect('/agent');
            default:
                return redirect('/dashboard');
        }
    }
    
    public function dashboard()
    {
        $user = auth()->user();
        
        if (!$user->role) {
            return view('dashboard');
        }
        
        switch ($user->role->name) {
            case 'admin':
                return redirect('/admin');
            case 'manager':
                return redirect('/management');
            case 'agent':
                return redirect('/agent');
            default:
                return view('dashboard');
        }
    }
}