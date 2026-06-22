<?php

namespace Tests\Feature;

use Tests\TestCase;

class TaskApiTest extends TestCase
{
    /** @test */
    public function get_semua_tasks_berhasil(): void
    {
        $response = $this->getJson('/api/tasks');
        $response->assertStatus(200)
                 ->assertJson(['success' => true])
                 ->assertJsonStructure(['data', 'total']);
    }

    /** @test */
    public function tambah_task_baru_berhasil(): void
    {
        $response = $this->postJson('/api/tasks', ['title' => 'Task dari PHPUnit']);
        $response->assertStatus(201)
                 ->assertJson(['success' => true])
                 ->assertJsonPath('data.title', 'Task dari PHPUnit')
                 ->assertJsonPath('data.done', false);
    }

    /** @test */
    public function tambah_task_tanpa_title_gagal(): void
    {
        $response = $this->postJson('/api/tasks', ['title' => '']);
        $response->assertStatus(422);
    }

    /** @test */
    public function toggle_status_task_berhasil(): void
    {
        $response = $this->putJson('/api/tasks/1');
        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function toggle_task_tidak_ada_mengembalikan_404(): void
    {
        $response = $this->putJson('/api/tasks/9999');
        $response->assertStatus(404);
    }

    /** @test */
    public function hapus_task_berhasil(): void
    {
        $response = $this->deleteJson('/api/tasks/3');
        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function hapus_task_tidak_ada_mengembalikan_404(): void
    {
        $response = $this->deleteJson('/api/tasks/9999');
        $response->assertStatus(404);
    }
}
