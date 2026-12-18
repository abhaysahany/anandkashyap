<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /** @var array<int, int> */
    protected const ALLOWED_PER_PAGE = [10, 25, 50];

    protected const DEFAULT_PER_PAGE = 10;

    /**
     * Resolve a validated page size (10, 25, or 50; default 10) from the request.
     */
    protected function resolvePerPage(Request $request, string $param = 'per_page'): int
    {
        $perPage = (int) $request->query($param, self::DEFAULT_PER_PAGE);

        return in_array($perPage, self::ALLOWED_PER_PAGE, true)
            ? $perPage
            : self::DEFAULT_PER_PAGE;
    }
}
