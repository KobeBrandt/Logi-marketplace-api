<?php

namespace App\Http\Controllers;

use App\Http\Requests\PluginIndexRequest;
use App\Http\Resources\PluginResource;
use App\Services\MarketplacePluginService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PluginController extends Controller
{
    public function __construct(
        private readonly MarketplacePluginService $plugins,
    ) {}

    public function index(PluginIndexRequest $request): AnonymousResourceCollection
    {
        $plugins = $this->plugins->list($request->filters(), $request->sort());

        return PluginResource::collection($this->paginate($plugins, $request));
    }

    public function show(string $name): PluginResource
    {
        $plugin = $this->plugins->find($name);

        if ($plugin === null) {
            abort(404, 'Plugin not found.');
        }

        return new PluginResource($plugin);
    }
}
