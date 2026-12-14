<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloudFrontHttpsTest extends TestCase
{
    use RefreshDatabase;

    public function test_links_use_https_when_cloudfront_reports_https(): void
    {
        $httpLink = rtrim(config('app.url'), '/').'/announcements';
        $httpsLink = preg_replace('#^http://#', 'https://', $httpLink);

        $this->get('/', ['CloudFront-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee($httpsLink, false);
    }

    public function test_plain_http_requests_are_unchanged(): void
    {
        $httpLink = rtrim(config('app.url'), '/').'/announcements';

        $this->get('/')
            ->assertOk()
            ->assertSee($httpLink, false);
    }
}
