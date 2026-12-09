<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $topics = ['Teknologi Informasi', 'Kewirausahaan', 'Kepemimpinan', 'Literasi Digital', 'Kesehatan Mental'];
        $formats = ['Seminar Nasional', 'Workshop', 'Pelatihan', 'Webinar', 'Diskusi Panel'];

        return [
            'name' => fake()->randomElement($formats).' '.fake()->randomElement($topics),
            'date' => fake()->dateTimeBetween('-6 months', '+3 months')->format('Y-m-d'),
            'location' => fake()->randomElement(['Aula Utama Kampus', 'Gedung Serbaguna', 'Ruang Teater', 'Hall Perpustakaan']),
            'organizer' => fake()->randomElement(['BEM Kampus', 'Himpunan Mahasiswa', 'Fakultas Sains dan Teknologi', 'Panitia Dies Natalis']),
            'status' => fake()->randomElement(Event::STATUSES),
        ];
    }
}
