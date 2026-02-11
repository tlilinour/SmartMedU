<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation de base
        $validationRules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        // Ajouter les règles spécifiques pour les médecins
        if ($request->role === 'doctor') {
            $validationRules['medical_license'] = ['required', 'string', 'max:100', 'unique:users,medical_license'];
            $validationRules['specialty'] = ['required', 'string', 'max:100'];
        }

        $request->validate($validationRules);

        // Données de base pour tous les utilisateurs
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ];

        // ✅ MODIFICATION : Les médecins sont directement actifs
        if ($request->role === 'doctor') {
            $userData['medical_license'] = $request->medical_license;
            $userData['specialty'] = $request->specialty;
            $userData['status'] = 'active'; // ✅ Changé de 'pending' à 'active'
        }

        $user = User::create($userData);

        event(new Registered($user));

        Auth::login($user);

        // Redirection selon le rôle
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'doctor') {
            // ✅ MODIFICATION : Message de succès sans mention de validation admin
            return redirect()->route('doctor.dashboard')->with('success', 'Votre compte médecin a été créé avec succès!');
        } else {
            return redirect()->route('student.dashboard');
        }
    }
}