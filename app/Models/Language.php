<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Language extends Model
{
    protected $table = 'language';

    protected $primaryKey = 'language_id';

    protected $fillable = [
        'name',
        'last_update',
    ];

    function films(): HasMany
    {
        return $this->hasMany(Film::class, 'language_id', 'language_id');
    }
}
