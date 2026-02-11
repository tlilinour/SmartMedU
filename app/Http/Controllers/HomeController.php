<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Si l'utilisateur est déjà connecté, rediriger vers le bon dashboard
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'doctor') {
                return redirect()->route('doctor.dashboard');
            } else {
                return redirect()->route('student.dashboard');
            }
        }
        
        // Si non connecté, afficher la page d'accueil
        return view('home');
    }

    public function redirect()
    {
        return $this->index();
    }
}