<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ResultatAudit;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $key = 'login:' . $request->ip() . ':' . $request->input('email');

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $secondes = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => __('messages.auth.trop_de_tentatives', ['secondes' => $secondes]),
            ]);
        }

        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            AuditService::log(
                'connexion_refusee', 'User', null, ResultatAudit::Refus,
                ['email' => $request->input('email')], null
            );

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        if (! Auth::user()->actif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => __('messages.auth.compte_desactive'),
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        AuditService::log(
            'connexion_reussie', 'User', Auth::id(), ResultatAudit::Succes, [], Auth::user()->exploitation_id
        );

        return redirect()->intended(route('tableau-de-bord'));
    }

    public function showRegister(): View
    {
        return view('auth.login');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => ['accepted']
        ]);

        // Création d'un utilisateur de base (ex: responsable d'une nouvelle exploitation)
        $user = new User();
        $user->nom = $request->nom;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = Role::Responsable;
        $user->actif = true;
        $user->save();

        Auth::login($user);

        AuditService::log(
            'inscription_reussie', 'User', $user->id, ResultatAudit::Succes, [], $user->exploitation_id
        );

        // Redirection vers l'onboarding au lieu du dashboard
        return redirect()->route('onboarding.show');    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        AuditService::log('deconnexion', 'User', $user?->id, ResultatAudit::Succes, [], $user?->exploitation_id);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}