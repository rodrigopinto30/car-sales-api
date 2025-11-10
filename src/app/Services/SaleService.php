<?php

namespace App\Services;

use App\Interfaces\CarRepositoryInterface;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Exception;

class SaleService
{
    protected CarRepositoryInterface $carRepository;

    public function __construct(CarRepositoryInterface $carRepository)
    {
        $this->carRepository = $carRepository;
    }

    function registerSale(array $saleData): Sale
    {
        $car = $this->carRepository->findCarById($saleData['car_id']);

        if (!$car || $car->is_sold) {
            throw new Exception('Car not found or is already sold.');
        }

        return DB::transaction(function () use ($saleData, $car) {

            $sale = Sale::create($saleData);

            $car->is_sold = true;
            $car->save();

            if ($car->reservation) {
                $car->reservation->status = 'completed';
                $car->reservation->save();
            }

            return $sale;
        });
    }
}
