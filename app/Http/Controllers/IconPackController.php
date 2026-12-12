<?php

namespace App\Http\Controllers;

use App\Http\Requests\IconPackIndexRequest;
use App\Http\Resources\IconPackResource;
use App\Services\MarketplacePluginService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IconPackController extends Controller
{
    public function __construct(
        private readonly MarketplacePluginService $marketplace,
    ) {}

    public function index(IconPackIndexRequest $request): AnonymousResourceCollection
    {
        $iconPacks = $this->marketplace->iconPacks($request->filters(), $request->sort());

        return IconPackResource::collection($this->paginate($iconPacks, $request));
    }

    public function show(string $name): IconPackResource
    {
        $iconPack = $this->marketplace->findIconPack($name);

        if ($iconPack === null) {
            abort(404, 'Icon pack not found.');
        }

        return new IconPackResource($iconPack);
    }
}
