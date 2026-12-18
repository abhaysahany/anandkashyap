<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\LegacyPasswordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function editPassword(): View
    {
        return view('client.profile.change-password');
    }

    public function updatePassword(Request $request, LegacyPasswordService $passwords): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $client = auth('client')->user();

        if (! $passwords->verifyAndUpgrade($client, $request->input('current_password'))) {
            return redirect()
                ->route('client.password.edit')
                ->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $client->forceFill([
            'password' => Hash::make($request->input('new_password')),
        ])->save();

        return redirect()
            ->route('client.password.edit')
            ->with('success', 'Password changed successfully.');
    }
}
