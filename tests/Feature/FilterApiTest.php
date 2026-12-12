<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FilterApiTest extends TestCase
{
    public function test_filters_list_each_value_once_in_order(): void
    {
        Cache::put('marketplace.plugins', [
            ['categories' => ['Utility', 'Gaming'], 'platforms' => ['Windows']],
            ['categories' => ['Gaming'], 'platforms' => ['MacOS', 'Windows']],
        ]);
        Cache::put('marketplace.icon_packs', [['categories' => []]]);
        Cache::put('marketplace.profiles', [
            ['categories' => ['Audio'], 'platforms' => ['Windows'], 'devices' => ['MX Creative Keypad', 'Actions Ring']],
        ]);

        $this->getJson('/api/v1/filters')
            ->assertOk()
            ->assertExactJson(['data' => [
                'plugins' => ['categories' => ['Gaming', 'Utility'], 'platforms' => ['MacOS', 'Windows']],
                'iconPacks' => ['categories' => []],
                'profiles' => [
                    'categories' => ['Audio'],
                    'platforms' => ['Windows'],
                    'devices' => ['Actions Ring', 'MX Creative Keypad'],
                ],
            ]]);
    }
}
