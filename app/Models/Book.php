<?php

namespace App\Models;

use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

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

    protected function casts() : array
    {
        return [
            'status' => BookStatus::class,
            'meta' => AsArrayObject::class,
        ];
    }

    public function author() : BelongsTo {
        return $this->belongsTo(Author::class);
    }
}
