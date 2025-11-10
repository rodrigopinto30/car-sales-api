<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'client_id',
        'reservation_date',
        'deposit_amount',
        'status'
    ];

    protected $casts = [
        'reservation_date' => 'datetime',
        'deposit_amount' => 'decimal:2'
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function sale(): HasOne
    {
        return $this->hasOne(Sale::class);
    }
}
