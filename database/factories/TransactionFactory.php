<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Event;
use App\Enums\GuestType;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $guestType = $this->faker->randomElement([GuestType::Umum, GuestType::Instansi]);
        
        return [
            'event_id' => Event::factory(),
            'guest_name' => $this->faker->name(),
            'guest_type' => $guestType,
            'institution_name' => $guestType === GuestType::Instansi ? $this->faker->company() : null,
            'total_tickets' => $this->faker->numberBetween(1, 5),
        ];
    }
}
