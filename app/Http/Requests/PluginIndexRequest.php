<?php

namespace App\Http\Requests;

class PluginIndexRequest extends MarketplaceIndexRequest
{
    protected function filterNames(): array
    {
        return ['search', 'platform', 'category'];
    }

    protected function sortOptions(): array
    {
        return [...parent::sortOptions(), 'downloads'];
    }
}
