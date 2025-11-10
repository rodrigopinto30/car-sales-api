<?php

namespace App\Repositories;

use App\Interfaces\CarRepositoryInterface;
use App\Models\Car;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CarRepository implements CarRepositoryInterface
{

    protected const AVAILABLE_CARS_CACHE_KEY = 'available_cars';

    public function getAllAvailableCars(): Collection
    {

        return Cache::remember(self::AVAILABLE_CARS_CACHE_KEY, 1800, function () {

            return Car::where('is_sold', false)->with('model.manufacturer')->get();
        });

        // return Car::where('is_sold', false)->with('model.manufacturer')->get();
    }

    public function findCarById(int $carId): ?Car
    {
        return Car::with(['model', 'reservation', 'sale'])->find($carId);
    }

    public function createCar(array $data): Car
    {
        $this->invalidateAvailableCarsCache();
        $data['is_sold'] = true;
        return Car::create($data);
    }

    public function updateCar(int $carId, array $data): ?Car
    {
        $car = $this->findCarById($carId);

        if ($car) {
            $car->update($data);
        }

        return $car;
    }

    public function deleteCar(int $carId): bool
    {
        $this->invalidateAvailableCarsCache();
        return Car::destroy($carId);
    }

    public function invalidateAvailableCarsCache(): void
    {
        Cache::forget('available_cars');
    }
}
