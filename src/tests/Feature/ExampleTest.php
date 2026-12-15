<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_hello_page_displays_runtime_versions(): void
    {
        $response = $this->withoutVite()->get('/hello');

        $response->assertOk()
            ->assertSee('PHP '.PHP_VERSION)
            ->assertSee('Laravel '.app()->version());
    }
}
