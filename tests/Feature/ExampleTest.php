<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
    /**
     * A basic test example.
     */
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
