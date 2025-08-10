<?php

namespace Database\Factories;

use App\Models\RoomTour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoomTour>
 */
class RoomTourFactory extends Factory
{

    protected $model = RoomTour::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'image_detail' => 'room_tours/details/sample.jpg', // bisa diubah sesuai kebutuhan dummy
            'image_cover' => 'room_tours/covers/sample.jpg',
        ];
    }
}
