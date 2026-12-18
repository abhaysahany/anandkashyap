<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ClientDetail;
use App\Services\LegacyPasswordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request, LegacyPasswordService $passwords): JsonResponse
    {
        $credentials = $request->validate([
            'mobile' => ['required', 'string', 'max:15'],
            'password' => ['required', 'string'],
        ]);

        $client = ClientDetail::where('mobile', $credentials['mobile'])->first();

        if (!$client || !$passwords->verifyAndUpgrade($client, $credentials['password'])) {
            return response()->json([
                'code' => '2',
                'message' => 'Mobile and Password did not match. Please try again',
                'data' => null,
            ], 401);
        }

        if (!$client->isActive()) {
            return response()->json([
                'code' => '2',
                'message' => 'Your account is blocked.',
                'data' => null,
            ], 403);
        }

        $token = $client->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'code' => '1',
            'message' => 'Mobile and password matched',
            'token' => $token,
            'data' => $client,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'code' => '1',
            'message' => 'Logged out successfully',
        ]);
    }
}
