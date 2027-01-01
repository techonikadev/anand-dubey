<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_site_page_renders_the_branded_404_page_with_site_header_and_footer(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('Back to home')
            ->assertSee('aria-label="Footer"', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_error_page_still_renders_when_site_settings_cannot_be_loaded(): void
    {
        Schema::drop('settings');

        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertDontSee('aria-label="Footer"', false);
    }

    public function test_missing_admin_page_links_back_to_the_dashboard(): void
    {
        $this->get('/admin/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Go to dashboard')
            ->assertDontSee('Back to home');
    }

    public function test_server_error_renders_the_branded_500_page_without_leaking_details(): void
    {
        config(['app.debug' => false]);

        Route::get('/_test/server-error', fn () => throw new \RuntimeException('Sensitive internal detail'));

        $this->get('/_test/server-error')
            ->assertInternalServerError()
            ->assertSee('Something went wrong')
            ->assertDontSee('Sensitive internal detail');
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function statusPages(): array
    {
        return [
            '401' => [401, 'Sign in required'],
            '403' => [403, 'Access denied'],
            '419' => [419, 'Page expired'],
            '429' => [429, 'Too many requests'],
            '503' => [503, 'Back shortly'],
            'fallback 4xx' => [418, 'Something isn&#039;t right'],
            'fallback 5xx' => [502, 'Server error'],
        ];
    }

    #[DataProvider('statusPages')]
    public function test_each_status_code_renders_its_error_page(int $statusCode, string $expectedTitle): void
    {
        Route::get('/_test/status', fn () => abort($statusCode));

        $this->get('/_test/status')
            ->assertStatus($statusCode)
            ->assertSee($expectedTitle, false)
            ->assertSee((string) $statusCode);
    }
}
