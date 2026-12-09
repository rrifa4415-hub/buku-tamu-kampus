<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->name(),
            'identity_number' => fake()->numerify('##########'),
            'institution' => fake()->randomElement(['UIN Alauddin', 'Universitas Hasanuddin', 'Politeknik Negeri', 'Masyarakat Umum']),
            'category' => fake()->randomElement(Guest::CATEGORIES),
            'phone' => fake()->numerify('08##########'),
            'message' => fake()->optional()->sentence(),
        ];
    }
}
