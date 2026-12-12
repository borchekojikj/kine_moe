<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The address without a page goes to the films.
     */
    public function test_the_front_page_leads_to_the_films(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/home');
    }
}
