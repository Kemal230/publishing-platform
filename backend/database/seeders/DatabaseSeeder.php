<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed demo users
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name'     => 'Demo User',
            'email'    => 'demo@example.com',
            'password' => Hash::make('password'),
        ]);

        // Seed Publishers
        $publishers = [
            [
                'name'             => 'Gramedia Pustaka Utama',
                'email'            => 'info@gramedia.com',
                'phone'            => '021-53650110',
                'address'          => 'Jl. Palmerah Barat No.29-33, Jakarta',
                'website'          => 'https://www.gramedia.com',
                'established_year' => 1974,
            ],
            [
                'name'             => 'Mizan Publishing',
                'email'            => 'info@mizan.com',
                'phone'            => '022-7033520',
                'address'          => 'Jl. Cinambo No.135, Bandung',
                'website'          => 'https://www.mizan.com',
                'established_year' => 1983,
            ],
            [
                'name'             => 'Penguin Random House',
                'email'            => 'contact@penguinrandomhouse.com',
                'phone'            => '+1-212-782-9000',
                'address'          => '1745 Broadway, New York, NY 10019',
                'website'          => 'https://www.penguinrandomhouse.com',
                'established_year' => 2013,
            ],
            [
                'name'             => 'Erlangga',
                'email'            => 'info@erlangga.co.id',
                'phone'            => '021-4710492',
                'address'          => 'Jl. H. Baping Raya No.100, Jakarta',
                'website'          => 'https://www.erlangga.co.id',
                'established_year' => 1952,
            ],
        ];

        $publisherModels = [];
        foreach ($publishers as $pub) {
            $publisherModels[] = Publisher::create($pub);
        }

        // Seed Authors
        $authors = [
            [
                'name'        => 'Andrea Hirata',
                'email'       => 'andrea@example.com',
                'bio'         => 'Indonesian author best known for his debut novel Laskar Pelangi.',
                'birth_date'  => '1967-10-24',
                'nationality' => 'Indonesian',
            ],
            [
                'name'        => 'Tere Liye',
                'email'       => 'tereliye@example.com',
                'bio'         => 'Popular Indonesian author known for his inspirational novels.',
                'birth_date'  => '1979-05-21',
                'nationality' => 'Indonesian',
            ],
            [
                'name'        => 'J.K. Rowling',
                'email'       => 'jkrowling@example.com',
                'bio'         => 'British author, best known for the Harry Potter series.',
                'birth_date'  => '1965-07-31',
                'nationality' => 'British',
            ],
            [
                'name'        => 'George Orwell',
                'email'       => 'orwell@example.com',
                'bio'         => 'English novelist and essayist, known for Animal Farm and 1984.',
                'birth_date'  => '1903-06-25',
                'nationality' => 'British',
            ],
            [
                'name'        => 'Pramoedya Ananta Toer',
                'email'       => 'pramoedya@example.com',
                'bio'         => 'Indonesian author of the Buru Quartet.',
                'birth_date'  => '1925-02-06',
                'nationality' => 'Indonesian',
            ],
        ];

        $authorModels = [];
        foreach ($authors as $author) {
            $authorModels[] = Author::create($author);
        }

        // Seed Books
        $books = [
            [
                'title'          => 'Laskar Pelangi',
                'isbn'           => '978-979-22-2478-3',
                'description'    => 'A heartwarming story about ten children in Belitung Island pursuing their dreams.',
                'price'          => 85000,
                'stock'          => 150,
                'published_date' => '2005-09-26',
                'genre'          => 'Fiction',
                'language'       => 'Indonesian',
                'pages'          => 534,
                'author_id'      => $authorModels[0]->id,
                'publisher_id'   => $publisherModels[0]->id,
            ],
            [
                'title'          => 'Sang Pemimpi',
                'isbn'           => '978-979-22-2479-0',
                'description'    => 'Sequel to Laskar Pelangi, following Ikal and Arai as they dream of studying in Paris.',
                'price'          => 75000,
                'stock'          => 80,
                'published_date' => '2006-01-01',
                'genre'          => 'Fiction',
                'language'       => 'Indonesian',
                'pages'          => 292,
                'author_id'      => $authorModels[0]->id,
                'publisher_id'   => $publisherModels[0]->id,
            ],
            [
                'title'          => 'Hafalan Shalat Delisa',
                'isbn'           => '978-979-781-555-7',
                'description'    => 'A touching story set during the 2004 Indian Ocean earthquake and tsunami.',
                'price'          => 65000,
                'stock'          => 95,
                'published_date' => '2005-03-01',
                'genre'          => 'Fiction',
                'language'       => 'Indonesian',
                'pages'          => 177,
                'author_id'      => $authorModels[1]->id,
                'publisher_id'   => $publisherModels[1]->id,
            ],
            [
                'title'          => 'Bumi',
                'isbn'           => '978-602-03-1498-7',
                'description'    => 'Fantasy adventure about a girl who discovers she has extraordinary powers.',
                'price'          => 95000,
                'stock'          => 120,
                'published_date' => '2014-01-01',
                'genre'          => 'Fantasy',
                'language'       => 'Indonesian',
                'pages'          => 440,
                'author_id'      => $authorModels[1]->id,
                'publisher_id'   => $publisherModels[0]->id,
            ],
            [
                'title'          => 'Harry Potter and the Philosopher\'s Stone',
                'isbn'           => '978-0-7475-3269-9',
                'description'    => 'A young boy discovers he is a wizard and attends Hogwarts School of Witchcraft and Wizardry.',
                'price'          => 150000,
                'stock'          => 200,
                'published_date' => '1997-06-26',
                'genre'          => 'Fantasy',
                'language'       => 'English',
                'pages'          => 309,
                'author_id'      => $authorModels[2]->id,
                'publisher_id'   => $publisherModels[2]->id,
            ],
            [
                'title'          => '1984',
                'isbn'           => '978-0-452-28423-4',
                'description'    => 'A dystopian novel set in a totalitarian society controlled by Big Brother.',
                'price'          => 120000,
                'stock'          => 70,
                'published_date' => '1949-06-08',
                'genre'          => 'Dystopian',
                'language'       => 'English',
                'pages'          => 328,
                'author_id'      => $authorModels[3]->id,
                'publisher_id'   => $publisherModels[2]->id,
            ],
            [
                'title'          => 'Animal Farm',
                'isbn'           => '978-0-452-28424-1',
                'description'    => 'A satirical allegory of Soviet totalitarianism.',
                'price'          => 85000,
                'stock'          => 60,
                'published_date' => '1945-08-17',
                'genre'          => 'Satire',
                'language'       => 'English',
                'pages'          => 112,
                'author_id'      => $authorModels[3]->id,
                'publisher_id'   => $publisherModels[2]->id,
            ],
            [
                'title'          => 'Bumi Manusia',
                'isbn'           => '978-979-22-0975-9',
                'description'    => 'First novel of the Buru Quartet, set in colonial Dutch East Indies.',
                'price'          => 90000,
                'stock'          => 45,
                'published_date' => '1980-01-01',
                'genre'          => 'Historical Fiction',
                'language'       => 'Indonesian',
                'pages'          => 535,
                'author_id'      => $authorModels[4]->id,
                'publisher_id'   => $publisherModels[0]->id,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Demo credentials:');
        $this->command->info('  Admin: admin@example.com / password');
        $this->command->info('  Demo:  demo@example.com  / password');
    }
}
