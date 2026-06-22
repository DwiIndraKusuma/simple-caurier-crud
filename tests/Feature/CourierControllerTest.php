<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_data_sorted_by_name()
    {
        Courier::factory()->create(['name' => 'Budi']);
        Courier::factory()->create(['name' => 'Andi']);

        $response = $this->getJson('/api/couriers');

        $response->assertOk();
        $names = collect($response->json('data'))->pluck('name');

        $this->assertEquals(['Andi', 'Budi'], $names->toArray());
    }

    public function test_index_can_override_sort_by_registered_at()
    {
        Courier::factory()->create(['name' => 'Budi', 'registered_at' => '2026-01-01']);
        Courier::factory()->create(['name' => 'Andi', 'registered_at' => '2025-01-01']);

        $response = $this->getJson('/api/couriers?sort=registered_at');

        $names = collect($response->json('data'))->pluck('name');

        $this->assertEquals(['Andi', 'Budi'], $names->toArray());
    }

    public function test_index_can_search_by_partial_name_words()
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Citra Dewi']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $names = collect($response->json('data'))->pluck('name');

        $this->assertCount(1, $names);
        $this->assertEquals('Budiono Hadi Agung', $names->first());
    }

    public function test_index_can_filter_by_level()
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $levels = collect($response->json('data'))->pluck('level')->sort()->values();

        $this->assertEquals([2, 3], $levels->toArray());
    }

    public function test_show_returns_courier_detail()
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()->assertJsonFragment(['id' => $courier->id]);
    }

    public function test_store_creates_courier()
    {
        $payload = [
            'name' => 'Joko Susanto',
            'phone' => '081234567890',
            'email' => 'joko@example.com',
            'level' => 3,
            'vehicle_type' => 'Motor',
            'license_plate' => 'AB1234CD',
            'registered_at' => '2026-01-15',
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated();
        $this->assertDatabaseHas('couriers', ['email' => 'joko@example.com']);
    }

    public function test_store_fails_validation_when_data_invalid()
    {
        $response = $this->postJson('/api/couriers', [
            'name' => '',
            'level' => 9,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'phone', 'level', 'registered_at']);
    }

    public function test_update_updates_courier_data()
    {
        $courier = Courier::factory()->create(['name' => 'Nama Lama']);

        $payload = [
            'name' => 'Nama Baru',
            'phone' => '089999999999',
            'email' => $courier->email,
            'level' => 4,
            'vehicle_type' => 'Mobil',
            'license_plate' => 'XY9999ZZ',
            'registered_at' => '2026-02-01',
        ];

        $response = $this->putJson("/api/couriers/{$courier->id}", $payload);

        $response->assertOk();
        $this->assertDatabaseHas('couriers', ['id' => $courier->id, 'name' => 'Nama Baru', 'level' => 4]);
    }

    public function test_destroy_deletes_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}