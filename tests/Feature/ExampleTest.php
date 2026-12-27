<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The home page sends visitors to the courses list
     * (which then asks guests to log in).
     */
    public function test_the_home_page_redirects_to_courses(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('courses.index'));
    }
}
