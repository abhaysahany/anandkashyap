<?php

namespace App\Policies;

use App\Models\CaseDetail;
use App\Models\ClientDetail;

class CasePolicy
{
    /**
     * Ensure a client can only view cases belonging to their mobile number.
     */
    public function view(ClientDetail $client, CaseDetail $case): bool
    {
        return $client->mobile === $case->client_mobile;
    }
}
