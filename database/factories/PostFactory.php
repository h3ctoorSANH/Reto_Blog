<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
    $compañeros = ['Andrea', 'Rubén', 'Nico', 'Darius', 'Eduardo'];

    return [
        'titulo' => fake()->sentence(),
        'contenido' => fake()->paragraphs(3, true), 
        'autor' => fake()->randomElement($compañeros), 
        'fecha' => fake()->dateTimeBetween('-1 year', 'now'),
    ];
}
}
