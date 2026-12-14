<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloudFrontHttpsTest extends TestCase
{
    use RefreshDatabase;

    public function test_links_use_https_when_cloudfront_reports_https(): void
    {
        $this->get('/', ['CloudFront-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('https://localhost/announcements', false);
    }

    public function test_plain_http_requests_are_unchanged(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('http://localhost/announcements', false);
    }
}
