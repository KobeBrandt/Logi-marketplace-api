<?php

namespace Tests\Feature;

use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as Router;
use Tests\TestCase;

class OpenApiTest extends TestCase
{
    public function test_the_spec_is_served_as_json(): void
    {
        $this->get('/api/v1/openapi.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_the_spec_describes_every_endpoint(): void
    {
        $spec = json_decode(file_get_contents(resource_path('openapi.json')), true, flags: JSON_THROW_ON_ERROR);

        $endpoints = collect(Router::getRoutes()->getRoutes())
            ->map(fn (Route $route): string => $route->uri())
            ->filter(fn (string $uri): bool => str_starts_with($uri, 'api/v1/') && $uri !== 'api/v1/openapi.json')
            ->map(fn (string $uri): string => substr($uri, strlen('api/v1')))
            ->all();

        $this->assertEqualsCanonicalizing($endpoints, array_keys($spec['paths']));
    }
}
