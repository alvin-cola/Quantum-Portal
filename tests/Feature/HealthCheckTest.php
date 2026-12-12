<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_version_and_build(): void
    {
        config(['portal.version' => '1.2.3', 'portal.build_sha' => 'deadbeef']);

        $this->getJson('/health')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'version' => '1.2.3',
                'build_sha' => 'deadbeef',
                'database' => 'ok',
            ]);
    }
}
