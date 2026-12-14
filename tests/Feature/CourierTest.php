<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default()
    {
        Courier::factory()->create(['name' => 'Zainal Abidin']);
        Courier::factory()->create(['name' => 'Andi Pratama']);
        Courier::factory()->create(['name' => 'Budi Santoso']);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'phone', 'email', 'level', 'vehicle_type', 'license_plate', 'is_active', 'created_at', 'updated_at'],
                ],
                'links',
                'meta',
            ])
            ->assertJsonCount(2, 'data');

        $names = collect($response->json('data'))->pluck('name')->all();
        $this->assertEquals(['Andi Pratama', 'Budi Santoso'], $names);
    }

    public function test_index_can_override_sort_by_registration_date()
    {
        $older = Courier::factory()->create(['name' => 'Andi', 'created_at' => now()->subDays(5)]);
        $newer = Courier::factory()->create(['name' => 'Zaki', 'created_at' => now()]);

        $response = $this->getJson('/api/couriers?sort_by=created_at&sort_dir=desc');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id')->all();
        $this->assertEquals([$newer->id, $older->id], $ids);
    }

    public function test_index_can_search_multi_word_name()
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Siti Aminah']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_can_filter_by_multiple_levels()
    {
        Courier::factory()->create(['name' => 'Level 1', 'level' => 1]);
        Courier::factory()->create(['name' => 'Level 2', 'level' => 2]);
        Courier::factory()->create(['name' => 'Level 3', 'level' => 3]);
        Courier::factory()->create(['name' => 'Level 4', 'level' => 4]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $levels = collect($response->json('data'))->pluck('level')->all();
        $this->assertEqualsCanonicalizing([2, 3], $levels);
    }

    public function test_show_returns_all_courier_data()
    {
        $courier = Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 3,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.name', 'Budiono Hadi Agung')
            ->assertJsonPath('data.level', 3)
            ->assertJsonPath('data.phone', $courier->phone);
    }

    public function test_store_validates_input_and_saves_to_database()
    {
        $invalid = $this->postJson('/api/couriers', [
            'name' => '',
            'level' => 9,
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone', 'level']);

        $payload = [
            'name' => 'Rudi Hartono',
            'phone' => '081234567890',
            'email' => 'rudi@example.com',
            'level' => 4,
            'vehicle_type' => 'motor',
            'license_plate' => 'B 1234 XYZ',
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Rudi Hartono')
            ->assertJsonPath('data.level', 4);

        $this->assertDatabaseHas('couriers', [
            'name' => 'Rudi Hartono',
            'phone' => '081234567890',
            'level' => 4,
        ]);
    }

    public function test_update_validates_input_and_updates_database()
    {
        $courier = Courier::factory()->create([
            'name' => 'Nama Lama',
            'level' => 1,
        ]);

        $invalid = $this->putJson("/api/couriers/{$courier->id}", [
            'level' => 0,
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['level']);

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => 'Nama Baru',
            'level' => 5,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.level', 5);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Nama Baru',
            'level' => 5,
        ]);
    }

    public function test_destroy_deletes_courier_from_database()
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}
