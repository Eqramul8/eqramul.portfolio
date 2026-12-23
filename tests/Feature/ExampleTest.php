<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_renders_the_portfolio_and_laravel_asset_urls(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Eqramul Hasan Tomal | Full-Stack Software Engineer', false)
            ->assertSee(url('/'), false)
            ->assertSee(asset('assets/css/style.css'), false)
            ->assertSee(asset('assets/js/main.js'), false);
    }
}
