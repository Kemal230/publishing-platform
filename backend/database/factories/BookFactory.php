<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'          => fake()->sentence(3),
            'isbn'           => '978-' . fake()->unique()->numerify('###-#-###-#####-#'),
            'description'    => fake()->paragraph(3),
            'price'          => fake()->numberBetween(50000, 300000),
            'stock'          => fake()->numberBetween(0, 200),
            'published_date' => fake()->date(),
            'genre'          => fake()->randomElement(['Fiction', 'Non-Fiction', 'Fantasy', 'Science', 'History', 'Biography']),
            'language'       => fake()->randomElement(['Indonesian', 'English']),
            'pages'          => fake()->numberBetween(100, 800),
            'author_id'      => Author::factory(),
            'publisher_id'   => Publisher::factory(),
        ];
    }
}
