<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class BookTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private Author $author;
    private Publisher $publisher;

    protected function setUp(): void
    {
        parent::setUp();
        $user          = User::factory()->create();
        $this->token   = JWTAuth::fromUser($user);
        $this->author  = Author::factory()->create();
        $this->publisher = Publisher::factory()->create();
    }

    private function authHeaders(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    public function test_can_list_books(): void
    {
        Book::factory()->count(5)->create([
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ]);

        $response = $this->getJson('/api/books', $this->authHeaders());

        $response->assertStatus(200)
                 ->assertJsonStructure(['status','message','data','meta','links']);
    }

    public function test_can_create_book(): void
    {
        $response = $this->postJson('/api/books', [
            'title'        => 'Test Book',
            'price'        => 85000,
            'stock'        => 50,
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ], $this->authHeaders());

        $response->assertStatus(201)
                 ->assertJson(['status' => true]);
        $this->assertDatabaseHas('books', ['title' => 'Test Book']);
    }

    public function test_cannot_create_book_without_required_fields(): void
    {
        $response = $this->postJson('/api/books', [], $this->authHeaders());
        $response->assertStatus(422)->assertJson(['status' => false]);
    }

    public function test_can_get_book(): void
    {
        $book = Book::factory()->create([
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ]);

        $response = $this->getJson("/api/books/{$book->id}", $this->authHeaders());
        $response->assertStatus(200)->assertJsonPath('data.id', $book->id);
    }

    public function test_can_update_book(): void
    {
        $book = Book::factory()->create([
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ]);

        $response = $this->putJson("/api/books/{$book->id}", [
            'title'        => 'Updated Title',
            'price'        => $book->price,
            'stock'        => $book->stock,
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ], $this->authHeaders());

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Updated Title']);
    }

    public function test_can_delete_book(): void
    {
        $book = Book::factory()->create([
            'author_id'    => $this->author->id,
            'publisher_id' => $this->publisher->id,
        ]);

        $response = $this->deleteJson("/api/books/{$book->id}", [], $this->authHeaders());
        $response->assertStatus(200);
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_books_can_be_filtered_by_author(): void
    {
        $otherAuthor = Author::factory()->create();
        Book::factory()->create(['author_id' => $this->author->id,    'publisher_id' => $this->publisher->id]);
        Book::factory()->create(['author_id' => $otherAuthor->id, 'publisher_id' => $this->publisher->id]);

        $response = $this->getJson("/api/books?author_id={$this->author->id}", $this->authHeaders());
        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertCount(1, $data);
    }
}
