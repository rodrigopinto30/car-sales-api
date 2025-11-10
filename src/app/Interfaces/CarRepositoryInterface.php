<?php

namespace App\Interfaces;

use App\Models\Car;
use Illuminate\Database\Eloquent\Collection;

interface CarRepositoryInterface
{
    public function getAllAvailableCars(): Collection;
    public function findCarById(int $carId): ?Car;
    public function createCar(array $data): Car;
    public function updateCar(int $carId, array $data): ?Car;
    public function deleteCar(int $carId): bool;
}
