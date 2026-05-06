<?php

namespace Database\Factories;

use App\Models\Initiative;
use App\Models\Participation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participation>
 */
class ParticipationFactory extends Factory
{
    protected $model = Participation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'initiative_id' => Initiative::factory(),
            'status' => fake()->randomElement(['registered', 'joined']),
            'points_awarded' => null,
        ];
    }

    public function registered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'registered',
            'points_awarded' => null,
        ]);
    }

    public function attended(int $pointsAwarded): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'attended',
            'points_awarded' => $pointsAwarded,
        ]);
    }
}
