<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'show_time',
        'ticket_price',
        'seat_rows',
        'seat_columns',
        'aisle_config',
    ];

    protected $casts = [
        'show_time' => 'datetime',
        'ticket_price' => 'decimal:2',
        'seat_rows' => 'integer',
        'seat_columns' => 'integer',
        'aisle_config' => 'array',
    ];

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getTotalSeatsAttribute(): int
    {
        return $this->seat_rows * $this->seat_columns;
    }

    public function getBookedSeatsCountAttribute(): int
    {
        return $this->seats()->where('status', 'booked')->count();
    }

    public function getAisleColumnsAttribute(): array
    {
        return $this->aisle_config['after_columns'] ?? [];
    }

    public function getAisleRowsAttribute(): array
    {
        return $this->aisle_config['after_rows'] ?? [];
    }
}
