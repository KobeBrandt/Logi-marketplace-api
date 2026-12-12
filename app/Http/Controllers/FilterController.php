<?php

namespace App\Http\Controllers;

use App\Services\MarketplacePluginService;
use Illuminate\Http\JsonResponse;

class FilterController extends Controller
{
    public function index(MarketplacePluginService $marketplace): JsonResponse
    {
        return response()->json(['data' => $marketplace->filterOptions()]);
    }
}
