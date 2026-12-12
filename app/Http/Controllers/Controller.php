<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarketplaceIndexRequest;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    /**
     * Cut the requested page out of a full list of marketplace items.
     */
    protected function paginate(array $items, MarketplaceIndexRequest $request): LengthAwarePaginator
    {
        $page = $request->page();
        $perPage = $request->perPage();

        return new LengthAwarePaginator(
            array_slice($items, ($page - 1) * $perPage, $perPage),
            count($items),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );
    }
}
