<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => false]); // as in production
    }

    public function test_404_page(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()
            ->assertSee('This page could not be found')->assertSee('Back to the home page');
    }

    public function test_500_page_hides_technical_details(): void
    {
        Route::get('/_test-crash', fn () => throw new RuntimeException('secret SQL details'));

        $this->get('/_test-crash')->assertStatus(500)
            ->assertSee('Something went wrong on our side')
            ->assertDontSee('secret SQL details')
            ->assertDontSee('RuntimeException');
    }

    public function test_503_maintenance_page(): void
    {
        Route::get('/_test-down', fn () => abort(503));

        $this->get('/_test-down')->assertStatus(503)->assertSee('The site is under maintenance');
    }
}
