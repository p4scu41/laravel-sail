<?php

namespace Database\Factories;

use App\Enums\BookStatus;
use App\Models\Author;
use Database\Seeders\BookSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    public static $author_ids;

    public static $book_statuses;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        if (!static::$author_ids) {
            static::$author_ids = Author::all('id')->pluck('id')->toArray();
        }

        if (!static::$book_statuses) {
            static::$book_statuses = array_column(BookStatus::cases(), 'value');
        }

        return [
            'author_id' => Arr::random(static::$author_ids),
            'title' => fake()->sentence(),
            'cover_image' => preg_replace(['/via.placeholder.com/', "/\/[\w]+\?/"], ['placehold.co', '?'], fake()->imageUrl()),
            'description' => fake()->sentence(),
            'published_at' => fake()->date(),
            'status' => Arr::random(static::$book_statuses),
            'meta' => json_encode(['pages' => fake()->numberBetween(100, 500)]),
        ];
    }


}
