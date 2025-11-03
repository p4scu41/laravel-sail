<?php

use App\Enums\BookStatus;
use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Arr;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Sanctum::actingAs(User::factory()->create());
});

test('index', function () {
    $author = Author::factory()->create();
    $book = Book::factory()->create();

    $response = $this->get(route('books.index'));

    $response->assertOk()
        ->assertJson([
            'data' => [
                [
                    'id' => $book->id,
                    'title' => $book->title,
                    'cover_image' => $book->cover_image,
                    'description' => $book->description,
                    'published_at' => $book->published_at,
                    'status' => $book->status->value,
                    'meta' => $book->meta->getArrayCopy(),
                    'author' => [
                        'id' => $author->id,
                        'name' => $author->name,
                        'bio' => $author->bio,
                    ],
                ],
            ],
        ]);
});

test('store', function () {
    $author = Author::factory()->create();
    $data = [
        'author_id' => $author->id,
        'title' => 'My New Book',
        'cover_image' => 'https://placehold.co/200?text=NewBook',
        'description' => 'A fantastic book',
        'published_at' => '2025-10-21',
        'status' => BookStatus::AVAILABLE->value,
        'meta' => '{"pages":123}',
    ];

    $response = $this->post(route('books.store'), $data);

    $response->assertCreated()
        ->assertJson([
            'data' => [
                ...Arr::except($data, ['author_id', 'meta']),
                'meta' => json_decode($data['meta'], true),
                'author' => [
                    'id' => $data['author_id'],
                ],
            ],
        ]);

    $this->assertDatabaseHas('books', $data);
});

test('show', function () {
    $author = Author::factory()->create();
    $book = Book::factory()->create();

    $response = $this->get(route('books.show', $book));

    $response->assertOk()
        ->assertJson([
            'data' => [
                'id' => $book->id,
                'title' => $book->title,
                'cover_image' => $book->cover_image,
                'description' => $book->description,
                'published_at' => $book->published_at,
                'status' => $book->status->value,
                'meta' => $book->meta->getArrayCopy(),
                'author' => [
                    'id' => $author->id,
                    'name' => $author->name,
                    'bio' => $author->bio,
                ],
            ],
        ]);
});

test('update', function () {
    $author = Author::factory()->create();
    $book = Book::factory()->create();
    $data = [
        'title' => 'My Book Updated',
        'cover_image' => 'https://placehold.co/200?text=UpdatedBook',
        'description' => 'A great book',
        'published_at' => '2025-11-01',
        'status' => BookStatus::OUT_OF_STOCK->value,
        'meta' => '{"pages":123}',
    ];

    $response = $this->put(route('books.update', $book), $data);

    $response->assertOk()
        ->assertJson([
            'data' => [
                ...Arr::except($data, ['meta']),
                'meta' => json_decode($data['meta'], true),
            ],
        ]);

    $this->assertDatabaseHas('books', $data);
});

test('destroy', function () {
    $author = Author::factory()->create();
    $book = Book::factory()->create();

    $response = $this->delete(route('books.destroy', $book));

    $response->assertNoContent();

    $this->assertModelMissing($book);
});
