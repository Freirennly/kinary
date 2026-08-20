<?php

namespace Database\Factories;

use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Umkm>
 */
class UmkmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Kuliner', 'Kerajinan', 'Fashion', 'Jasa', 'Pertanian'];
        $name = 'UMKM ' . $this->faker->company();
        
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'category' => $this->faker->randomElement($categories),
            'description' => $this->faker->paragraph(),
            'address' => $this->faker->streetAddress(),
            // Dummy coordinates bounded around Desa Karanganyar for realistic development testing
            'latitude' => $this->faker->latitude(-7.40, -7.38),
            'longitude' => $this->faker->longitude(109.76, 109.78),
            'phone' => $this->faker->phoneNumber(),
            'whatsapp' => $this->faker->phoneNumber(),
            'instagram' => '@' . $this->faker->userName(),
            'opening_hours' => '08:00 - 17:00',
            'image' => null, // Placeholder for local storage later
            'is_active' => true,
        ];
    }
}
