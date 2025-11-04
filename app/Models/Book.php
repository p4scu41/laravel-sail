<?php

namespace App\Models;

use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use JeroenG\Explorer\Application\Explored;
use Laravel\Scout\Searchable;

class Book extends Model implements Explored
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    use Searchable;

    protected $fillable = [
        'author_id',
        'title',
        'cover_image',
        'description',
        'published_at',
        'status',
        'meta',
    ];

    protected $attributes = [
        'status' => BookStatus::PENDING->value,
        // 'meta' => '{}',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookStatus::class,
            'meta' => AsArrayObject::class,
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'published_at' => $this->published_at,
            'status' => $this->status,
            'meta' => $this->meta,
            'author' => [
                'id' => (int) $this->author->id,
                'name' => $this->author->name,
                'email' => $this->author->email,
                'bio' => $this->author->bio,
            ],
        ];
    }

    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        Log::info('makeAllSearchableUsing -> with');

        return $query->with('author');
    }

    public function makeSearchableUsing(Collection $models): Collection
    {
        Log::info('makeSearchableUsing -> load');

        return $models->load('author');
    }

    /**
     * Mapping properties for Elasticsearch
     *
     * @link https://jeroen-g.github.io/Explorer/mapping.html
     */
    public function mappableAs(): array
    {
        return [
            'id' => 'keyword',
            'title' => 'text',
            'description' => 'text',
            'published_at' => 'date',
            'status' => 'keyword',
            'meta' => 'nested',
            'author' => [
                'id' => 'keyword',
                'name' => 'text',
                'bio' => 'text',
            ],
        ];
    }
}
