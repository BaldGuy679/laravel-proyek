<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    /** @test */
    public function health_endpoint_mengembalikan_200(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertStatus(200);
    }

    /** @test */
    public function health_endpoint_mengembalikan_status_healthy(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertJson(['status' => 'healthy']);
    }

    /** @test */
    public function health_endpoint_menyertakan_nama_framework(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertJson(['framework' => 'Laravel']);
    }

    /** @test */
    public function health_endpoint_menyertakan_versi_laravel(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertJsonStructure(['version']);
    }
}
