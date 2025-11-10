<?php

namespace App\Observers;

use App\Models\Car;
use App\Repositories\CarRepository;

class CarObserver
{
    protected $carRepository;

    public function __construct(CarRepository $carRepository)
    {
        $this->carRepository = $carRepository;
    }

    /**
     * Se ejecuta después de que un Coche ha sido actualizado (ej. is_sold = true).
     */
    public function updated(Car $car): void
    {
        // Si el estado de venta cambia (is_sold), invalidamos el caché.
        if ($car->isDirty('is_sold')) {
            $this->carRepository->invalidateAvailableCarsCache();
        }
    }

    /**
     * Se ejecuta después de que un Coche ha sido creado.
     */
    public function created(Car $car): void
    {
        $this->carRepository->invalidateAvailableCarsCache();
    }
}
