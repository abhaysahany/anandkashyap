<?php

namespace App\Services;

use App\Mail\PasswordResetMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class PasswordResetService
{
    private const PORTALS = [
        'admin' => [
            'name' => 'Admin Panel',
            'login_route' => 'admin.login',
            'name_attr' => 'user_name',
            'identifier_attr' => 'user_name',
            'fallback_name' => 'Administrator',
        ],
        'member' => [
            'name' => 'Member Portal',
            'login_route' => 'client.login',
            'name_attr' => 'name',
            'identifier_attr' => 'mobile',
            'fallback_name' => 'Valued Member',
        ],
    ];

    /**
     * Generate a 6-character strong password, persist its hash, and send the branded reset email.
     * Wrapped in a transaction so a mail failure rolls back the password change.
     */
    public function resetAndSendPassword(Model $account, string $email, string $portalType): string
    {
        if (! array_key_exists($portalType, self::PORTALS)) {
            throw new InvalidArgumentException("Unsupported portal type [{$portalType}] for password reset.");
        }

        $portal = self::PORTALS[$portalType];
        $newPassword = $this->generateStrongPassword(6);
        $accountName = (string) ($account->getAttribute($portal['name_attr']) ?: $portal['fallback_name']);
        $loginIdentifier = (string) ($account->getAttribute($portal['identifier_attr']) ?: $email);
        $loginUrl = route($portal['login_route']);
        $websiteUrl = (string) config('app.website_url', 'https://anandkashyapassociates.com/');

        DB::transaction(function () use (
            $account,
            $email,
            $portalType,
            $portal,
            $accountName,
            $loginIdentifier,
            $newPassword,
            $loginUrl,
            $websiteUrl
        ): void {
            $account->forceFill([
                'password' => Hash::make($newPassword),
            ])->save();

            Mail::to($email)->send(new PasswordResetMail(
                portalType: $portalType,
                portalName: $portal['name'],
                accountName: $accountName,
                loginIdentifier: $loginIdentifier,
                newPassword: $newPassword,
                loginUrl: $loginUrl,
                websiteUrl: $websiteUrl,
            ));
        });

        return $newPassword;
    }

    /**
     * Generate a random password guaranteeing uppercase, lowercase, digit, and special character.
     */
    public function generateStrongPassword(int $length = 6): string
    {
        $pools = [
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            'abcdefghijklmnopqrstuvwxyz',
            '0123456789',
            '@#$%&*!?',
        ];

        if ($length < count($pools)) {
            throw new InvalidArgumentException('Password length must accommodate all character classes.');
        }

        $chars = [];
        foreach ($pools as $pool) {
            $chars[] = $pool[random_int(0, strlen($pool) - 1)];
        }

        $allChars = implode('', $pools);
        $allMax = strlen($allChars) - 1;
        for ($i = count($chars); $i < $length; $i++) {
            $chars[] = $allChars[random_int(0, $allMax)];
        }

        // Fisher-Yates shuffle with CSPRNG so required character classes appear in random positions.
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }
}
