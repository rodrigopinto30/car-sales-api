<?php

namespace App\Interfaces;

use App\Models\Reservation;
use App\Models\Car;


interface ReservationRepositoryInterface
{
    public function createReservation(array $data): Reservation;
    public function findReservationById(int $id): ?Reservation;
    public function cancelReservation(Reservation $reservation): bool;
    public function getActiveReservationForCar(Car $car): ?Reservation;
}
