<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientDetail;
use App\Services\LegacyPasswordService;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }

        return view('client.auth.login');
    }

    public function login(Request $request, LegacyPasswordService $passwords): RedirectResponse
    {
        $credentials = $request->validate([
            'mobile' => ['required', 'string', 'max:15'],
            'password' => ['required', 'string'],
        ]);

        $client = ClientDetail::where('mobile', trim($credentials['mobile']))->first();

        if (! $client || ! $passwords->verifyAndUpgrade($client, $credentials['password'])) {
            return back()
                ->withInput($request->only('mobile', 'remember'))
                ->withErrors(['mobile' => 'Mobile and Password do not match. Please try again.']);
        }

        if (! $client->isActive()) {
            return back()
                ->withInput($request->only('mobile'))
                ->withErrors(['mobile' => 'Your account is blocked. Please contact the firm.']);
        }

        Auth::guard('client')->login($client, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('client.dashboard'));
    }

    public function showForgotPasswordForm(): View|RedirectResponse
    {
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }

        return view('client.auth.forgot-password');
    }

    public function sendNewPassword(Request $request, PasswordResetService $resets): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100'],
        ]);

        $matches = ClientDetail::where('email', trim($data['email']))->get();

        if ($matches->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'No client account found with this email address.']);
        }

        if ($matches->count() > 1) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Multiple client accounts share this email address. Please contact the firm to set a unique email.']);
        }

        $client = $matches->first();

        if (! $client->isActive()) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Your account is blocked. Please contact the firm.']);
        }

        try {
            $resets->resetAndSendPassword($client, $client->email, 'member');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['email' => 'Unable to send reset email right now. Please try again later.']);
        }

        return redirect()
            ->route('client.login')
            ->with('success', 'A new password has been sent to your registered email address.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('client')->logout();

        if (! Auth::guard('admin')->check()) {
            $request->session()->invalidate();
        }

        $request->session()->regenerateToken();

        return redirect()->route('client.login');
    }
}
