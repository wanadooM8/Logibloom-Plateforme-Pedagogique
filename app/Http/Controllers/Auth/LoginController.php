<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Professeur;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('auth/Login', [
            'status' => $request->session()->get('status'),
        ]);
    }

    public function requestPasswordResetForm(Request $request): Response
    {
        return Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
            'requestUrl' => route('professor.password.email'),
        ]);
    }

    public function sendPasswordResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::broker('professeurs')->sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['email' => __($status)]);
        }

        return back()->with(
            'status',
            'Si un compte correspond à cette adresse, un lien de réinitialisation lui a été envoyé.',
        );
    }

    public function showPasswordResetForm(Request $request, string $token): Response
    {
        return Inertia::render('auth/ResetPassword', [
            'email' => $request->query('email', ''),
            'token' => $token,
            'passwordRules' => PasswordRule::defaults()->toPasswordRulesString(),
            'resetUrl' => route('professor.password.update'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::default()],
        ]);

        $status = Password::broker('professeurs')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Professeur $professeur, string $password): void {
                $professeur->forceFill(['mot_de_passe' => $password])->save();
                event(new PasswordReset($professeur));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __($status)]);
        }

        return redirect()->route('professeur.login')
            ->with('status', 'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->intended('/accueil');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('professeur')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}
