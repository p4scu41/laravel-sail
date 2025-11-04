<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Film extends Model
{
    protected $table = 'film';

    protected $primaryKey = 'film_id';

    protected $fillable = [
        'title',
        'description',
        'release_year',
        'language_id',
        'original_language_id',
        'rental_duration',
        'rental_rate',
        'length',
        'replacement_cost',
        'rating',
        'last_update',
        'special_features',
        'fulltext',
    ];

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'language_id', 'language_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'film_category', 'film_id', 'category_id');
    }

    public function actors(): BelongsToMany
    {
        return $this->belongsToMany(Actor::class, 'film_actor', 'film_id', 'actor_id');
    }
}
