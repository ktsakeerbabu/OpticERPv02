<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_public_logo_can_be_served_without_storage_symlink(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('logos/test-logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"></svg>');

        $response = $this->get(route('public.media', ['path' => 'logos/test-logo.svg']));

        $response->assertOk();
        $response->assertHeader('content-type', 'image/svg+xml');
    }
}
