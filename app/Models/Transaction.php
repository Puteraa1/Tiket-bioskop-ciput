<?php
namespace App\Models;

use App\Casts\BlockCipherCast; // <-- 1. Tambahkan import ini
use App\Enums\GuestType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'event_id',
        'guest_name',
        'guest_type',
        'institution_name',
        'total_tickets',
        'snap_token',
        'payment_status',
    ];

    protected $casts = [
        'guest_type'       => GuestType::class,
        'total_tickets'    => 'integer',
        'guest_name'       => BlockCipherCast::class, // <-- 2. Enkripsi otomatis nama pemesan
        'institution_name' => BlockCipherCast::class, // <-- 3. Enkripsi otomatis nama instansi
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
