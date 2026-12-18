<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientDetail;
use App\Services\LegacyPasswordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

        $client = ClientDetail::where('mobile', $credentials['mobile'])->first();

        if (!$client || !$passwords->verifyAndUpgrade($client, $credentials['password'])) {
            return back()
                ->withInput($request->only('mobile', 'remember'))
                ->withErrors(['mobile' => 'Mobile and Password do not match. Please try again.']);
        }

        if (!$client->isActive()) {
            return back()
                ->withInput($request->only('mobile'))
                ->withErrors(['mobile' => 'Your account is blocked. Please contact the firm.']);
        }

        Auth::guard('client')->login($client, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('client.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('client')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.login');
    }
}
