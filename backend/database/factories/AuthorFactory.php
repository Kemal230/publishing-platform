<?php
// database/factories/AuthorFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->name(),
            'email'       => fake()->unique()->safeEmail(),
            'bio'         => fake()->paragraph(),
            'birth_date'  => fake()->date('Y-m-d', '-20 years'),
            'nationality' => fake()->randomElement(['Indonesian', 'British', 'American', 'Japanese']),
        ];
    }
}
