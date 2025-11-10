<?php

namespace App\Repositories;

use App\Interfaces\ReservationRepositoryInterface;
use App\Models\Reservation;
use App\Models\Car;

class ReservationRepository implements ReservationRepositoryInterface
{

    public function createReservation(array $data): Reservation
    {
        $data['status'] = $data['status'] ?? 'pending';
        return Reservation::create($data);
    }

    public function findReservationById(int $id): ?Reservation
    {
        return Reservation::with(['car', 'client'])->find($id);
    }

    public function cancelReservation(Reservation $reservation): bool
    {
        $reservation->status = 'cancelled';
        return $reservation->save();
    }

    public function getActiveReservationForCar(Car $car): ?Reservation
    {
        return $car->reservation()
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();
    }
}
