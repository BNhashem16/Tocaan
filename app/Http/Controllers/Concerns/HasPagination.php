<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait HasPagination
{
    protected const DEFAULT_PER_PAGE = 15;

    protected function getPerPage(Request $request): int
    {
        return (int) $request->input('per_page', self::DEFAULT_PER_PAGE);
    }
}
