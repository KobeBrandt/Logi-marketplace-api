<?php

namespace App\Http\Requests;

class ProfileIndexRequest extends MarketplaceIndexRequest
{
    protected function filterNames(): array
    {
        return ['search', 'platform', 'category', 'device'];
    }
}
