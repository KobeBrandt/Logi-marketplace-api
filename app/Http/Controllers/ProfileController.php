<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileIndexRequest;
use App\Http\Resources\ProfileResource;
use App\Services\MarketplacePluginService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProfileController extends Controller
{
    public function __construct(
        private readonly MarketplacePluginService $marketplace,
    ) {}

    public function index(ProfileIndexRequest $request): AnonymousResourceCollection
    {
        $profiles = $this->marketplace->profiles($request->filters(), $request->sort());

        return ProfileResource::collection($this->paginate($profiles, $request));
    }

    public function show(string $name): ProfileResource
    {
        $profile = $this->marketplace->findProfile($name);

        if ($profile === null) {
            abort(404, 'Profile not found.');
        }

        return new ProfileResource($profile);
    }
}
