<?php

namespace App\Services;

use App\Interfaces\ReservationRepositoryInterface;
use App\Interfaces\CarRepositoryInterface;
use App\Models\Reservation;
use Exception;

class ReservationService
{

    protected ReservationRepositoryInterface $reservationRepository;
    protected CarRepositoryInterface $carRepository;

    protected function __construct(ReservationRepositoryInterface $reservationRepository, CarRepositoryInterface $carRepository)
    {
        $this->$reservationRepository = $reservationRepository;
        $this->carRepository = $carRepository;
    }

    public function createReservation(array $data)
    {

        $car = $this->carRepository->findCarById($data['car_model_id']);

        if (!$car) {
            throw new Exception('Car not found');
        }

        if ($car->is_sold) {
            throw new Exception('The car has already been sold and cannot be reserved.');
        }

        if ($this->reservationRepository->getActiveReservationForCar($car)) {
            throw new Exception('The car already has an active reservation.');
        }

        return $this->reservationRepository->createReservation($data);
    }

    public function cancelReservation(int $reservationId): bool
    {
        $reservation = $this->reservationRepository->findReservationById($reservationId);

        if (!$reservation) {
            throw new Exception('Reservation not found.');
        }

        if ($reservation->status === 'completed' || $reservation->status === 'pending') {
            throw new Exception("Cannot cancel a reservation that is already $reservation->status.");
        }

        return $this->reservationRepository->cancelReservation($reservation);
    }
}
