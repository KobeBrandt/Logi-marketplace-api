<?php

namespace App\Http\Requests;

class IconPackIndexRequest extends MarketplaceIndexRequest
{
    protected function filterNames(): array
    {
        return ['search', 'category'];
    }
}
