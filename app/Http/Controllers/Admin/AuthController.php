<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserDetail;
use App\Services\LegacyPasswordService;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        $captchaSvg = $this->createCaptchaSvg();

        return view('admin.auth.login', compact('captchaSvg'));
    }

    public function captcha(): Response
    {
        return response($this->createCaptchaSvg(), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    public function login(Request $request, LegacyPasswordService $passwords): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string', 'max:10'],
        ]);

        $expectedCaptcha = (string) $request->session()->pull('admin_captcha', '');
        if ($expectedCaptcha === '' || strtoupper(trim($credentials['captcha'])) !== strtoupper($expectedCaptcha)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['captcha' => 'Invalid security code. Please enter the characters shown.']);
        }

        $identifier = trim($credentials['username']);
        $admin = UserDetail::where(function ($query) use ($identifier) {
            $query->where('user_name', $identifier)
                ->orWhere('email', $identifier);
        })->first();

        if (! $admin || ! $passwords->verifyAndUpgrade($admin, $credentials['password'])) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Username and Password do not match. Please try again.']);
        }

        if (! $admin->isActive()) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Your account has been deactivated. Please contact Superadmin.']);
        }

        Auth::guard('admin')->login($admin, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showForgotPasswordForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.forgot-password');
    }

    public function sendNewPassword(Request $request, PasswordResetService $resets): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100'],
        ]);

        $admin = UserDetail::where('email', trim($data['email']))->first();

        if (! $admin) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'No admin account found with this email address.']);
        }

        if (! $admin->isActive()) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact Superadmin.']);
        }

        try {
            $resets->resetAndSendPassword($admin, $admin->email, 'admin');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['email' => 'Unable to send reset email right now. Please try again later.']);
        }

        return redirect()
            ->route('admin.login')
            ->with('success', 'A new password has been sent to your registered email address.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Generate a single-use alphanumeric SVG captcha stored in the session.
     */
    private function createCaptchaSvg(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        session(['admin_captcha' => $code]);

        $letters = '';
        for ($i = 0; $i < 5; $i++) {
            $x = 22 + ($i * 30) + random_int(-2, 2);
            $y = 33 + random_int(-3, 3);
            $angle = random_int(-14, 14);
            $letters .= sprintf(
                '<text x="%d" y="%d" fill="#F8F7F3" font-family="Georgia, serif" font-size="24" font-weight="700" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $angle,
                $x,
                $y,
                $code[$i]
            );
        }

        $noiseLines = '';
        for ($i = 0; $i < 4; $i++) {
            $noiseLines .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="rgba(197,161,108,0.45)" stroke-width="1.2"/>',
                random_int(0, 40),
                random_int(5, 45),
                random_int(130, 180),
                random_int(5, 45)
            );
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="180" height="48" viewBox="0 0 180 48" role="img" aria-label="Security Captcha">'
            .'<rect width="180" height="48" rx="4" fill="#101827"/>'
            .'<rect x="1" y="1" width="178" height="46" rx="3" fill="none" stroke="rgba(197,161,108,0.4)"/>'
            .$noiseLines
            .$letters
            .'</svg>';
    }
}
