<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Car;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReservationFeatureTest extends TestCase
{
    /** @test */ //
    public function unauthenticated_user_cannot_create_reservation(): void
    {

        $car = Car::factory()->create();

        $response = $this->postJson('/api/reservations', [
            'car_id' => $car->id,
            'client_id' => 1,
            'deposit_amount' => 500,
            'reservation_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(401);
    }

    /** @test */ //
    public function cannot_reserve_a_car_that_is_already_sold(): void
    {
        $soldCar = Car::factory()->sold()->create();
        $client = User::factory()->client()->create();

        $response = $this->actingAs($client, 'api')->postJson('/api/reservations', [
            'car_id' => $soldCar->id,
            'client_id' => $client->id,
            'deposit_amount' => 500,
            'reservation_date' => now()->format('Y-m-d')
        ]);

        $response->assertStatus(400)
            ->assertJsonFragment(['error' => 'The car has already been sold and cannot be reserved']);
    }

    /** @test */ //
    public function cannot_reserve_a_car_that_has_an_active_reservation(): void
    {

        $clientA = User::factory()->client()->create();

        $existingReservation = Reservation::factory()->active()->create();
        $reservedCarId = $existingReservation->car_id;

        $clientB = User::factory()->client()->create();
        $response = $this->actingAs($clientB, 'api')->postJson('/api/reservations', [
            'car_id' => $reservedCarId,
            'client_id' => $clientB->id,
            'deposit_amount' => 600,
            'reservation_date' => now()->addDays(1)->format('Y-m-d'),
        ]);

        $response->assertStatus(400)
            ->assertJsonFragment(['error' => 'The car already has an active reservation.']);

        $this->assertDatabaseCount('reservations', 1);
    }
}
