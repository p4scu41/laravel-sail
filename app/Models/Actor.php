<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Actor extends Model
{
    protected $table = 'actor';

    protected $primaryKey = 'actor_id';

    protected $appends = ['full_name'];

    protected $fillable = [
        'first_name',
        'last_name',
        'last_update',
    ];

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => ($attributes['first_name'] . ' ' . $attributes['last_name'])
        );
    }

    function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'film_actor', 'actor_id', 'film_id');
    }
}
