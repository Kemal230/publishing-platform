<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PublisherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'             => fake()->company(),
            'email'            => fake()->unique()->companyEmail(),
            'phone'            => fake()->phoneNumber(),
            'address'          => fake()->address(),
            'website'          => 'https://www.' . fake()->domainName(),
            'established_year' => fake()->numberBetween(1950, 2020),
        ];
    }
}
