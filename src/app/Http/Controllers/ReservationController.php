<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Interfaces\ReservationRepositoryInterface;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class ReservationController extends Controller
{

    protected ReservationService $reservationServie;

    public function __construct(ReservationService $reservation_service)
    {
        $this->reservationServie = $reservation_service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReservationRequest $request)
    {
        try {
            $data = $request->validated();

            if (!isset($data['client_id'])) {
                $data['client_id'] = auth()->id();
            }

            $reservation = $this->reservationServie->createReservation($data);

            return response()->json([
                'message' => 'Reservation created successfully.',
                'data' => $reservation->load(['car', 'client'])
            ], 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        //
    }
}
