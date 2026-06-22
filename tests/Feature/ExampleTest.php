<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_profile_pages_render(): void
    {
        foreach (['/about', '/company-history', '/vision-mission', '/logo-philosophy', '/products', '/services', '/portfolio', '/contact'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }
}
