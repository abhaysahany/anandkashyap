<?php

namespace App\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class LegacyPasswordService
{
    /**
     * Verify a user's password against either a modern hash or a legacy plaintext password.
     * On legacy plaintext match, automatically rehash and persist using Hash::make().
     */
    public function verifyAndUpgrade(Authenticatable&Model $user, string $plainInput): bool
    {
        $stored = (string) $user->getAuthPassword();

        if ($stored === '') {
            return false;
        }

        // Check if stored password is already hashed with a supported algorithm (e.g., Bcrypt/Argon)
        $info = password_get_info($stored);
        if (!empty($info['algo'])) {
            if (!Hash::check($plainInput, $stored)) {
                return false;
            }

            if (Hash::needsRehash($stored)) {
                $user->forceFill(['password' => Hash::make($plainInput)])->save();
            }

            return true;
        }

        // Legacy plaintext fallback (timing-safe comparison)
        if (!hash_equals($stored, $plainInput)) {
            return false;
        }

        $user->forceFill(['password' => Hash::make($plainInput)])->save();

        return true;
    }
}
