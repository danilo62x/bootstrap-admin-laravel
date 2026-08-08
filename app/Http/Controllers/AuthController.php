<?php

namespace App\Http\Controllers;

use App\Support\MockUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.login');
    }

    public function login(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = $users->authenticate($data['email'], $data['password']);
        if (!$user) {
            return back()->withErrors(['global' => 'E-mail ou senha inválidos'])->withInput();
        }

        $request->session()->put('user', $user);
        $redirect = $request->input('redirect') ?: '/dashboard';
        return redirect($redirect);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('user');
        return redirect()->route('login');
    }

    // ─── Register (mock) ─────────────────────────────────────────
    public function showRegister(): View
    {
        return view('pages.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
            'acceptTerms' => 'accepted',
        ]);

        // Mock: no persistence — redirect to login with a success flash.
        return redirect()->route('login')
            ->with('status', 'Conta criada com sucesso! Faça login para continuar.');
    }

    // ─── Forgot password (mock) ──────────────────────────────────
    public function showForgotPassword(): View
    {
        return view('pages.forgot-password');
    }

    public function forgotPassword(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email']);

        return back()->with('sentTo', $data['email']);
    }

    // ─── Reset password (mock) ───────────────────────────────────
    public function showResetPassword(): View
    {
        return view('pages.reset-password');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        return redirect()->route('login')
            ->with('status', 'Senha redefinida com sucesso! Faça login com a nova senha.');
    }
}
