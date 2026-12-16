<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'show_time' => $this->faker->dateTimeBetween('+1 day', '+14 days'),
            'ticket_price' => $this->faker->randomElement([25000, 30000, 35000, 40000, 50000]),
            'seat_rows' => $this->faker->numberBetween(5, 12),
            'seat_columns' => $this->faker->numberBetween(6, 15),
        ];
    }
}
