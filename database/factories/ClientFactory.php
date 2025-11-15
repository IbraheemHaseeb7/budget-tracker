<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'website' => fake()->url(),
            'external_links' => fake()->url(),
            // 'parent_id' => Client::factory()->create()->id,
            'property_finder_expiry' => fake()->dateTime(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'address' => fake()->address(),
            'info' => fake()->words(asText: true),
            'settings' => fake()->words(asText: true),
            'zipcode' => fake()->numberBetween(10000, 99999),
        ];
    }
}
