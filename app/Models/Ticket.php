<?php

namespace App\Models;

use App\Services\BlockCipherService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'transaction_id',
        'seat_id',
        'secure_token',
        'cancelled_at',
        'checked_in_at',
        'checked_in_by',
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
        'checked_in_at' => 'datetime',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at');
    }

    /**
     * Dekripsi secure_token menggunakan AES-256-CBC untuk memverifikasi keaslian tiket
     */
    public function getDecryptedPayloadAttribute(): ?array
    {
        if (empty($this->secure_token)) {
            return null;
        }

        return (new BlockCipherService())->decryptData($this->secure_token);
    }
}