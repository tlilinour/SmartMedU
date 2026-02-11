<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveDoctor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Vérifier seulement si c'est un médecin
        if (!$user || $user->role !== 'doctor') {
            return redirect('/login');
        }

        // ✅ SUPPRIMER toutes les vérifications de statut
        // Les médecins peuvent accéder directement sans validation admin
        
        return $next($request);
    }
}