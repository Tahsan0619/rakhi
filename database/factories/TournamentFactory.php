<?php

namespace Database\Factories;

use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

class TournamentFactory extends Factory
{
    protected $model = Tournament::class;

    public function definition()
    {
        $entryFee = $this->faker->randomElement([100, 250, 500, 1000, 2500]);
        
        return [
            'name' => 'Tournament - ' . $this->faker->words(3, true),
            'game' => $this->faker->randomElement(['PUBG', 'Free Fire', 'Mobile Legends', 'VALORANT', 'Dota 2']),
            'entry_fee' => $entryFee,
            'prize_pool' => $entryFee * $this->faker->numberBetween(10, 50),
            'max_slots' => $this->faker->randomElement([16, 32, 64, 128]),
            'start_date' => $this->faker->dateTimeBetween('+1 day', '+30 days'),
            'status' => 'upcoming',
            'rules' => $this->faker->paragraph(),
            'created_by' => 1,
        ];
    }

    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
                'start_date' => now(),
            ];
        });
    }

    public function completed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'start_date' => now()->subDays(7),
            ];
        });
    }
}
