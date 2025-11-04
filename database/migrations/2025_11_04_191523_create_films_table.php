<?php

use App\Enums\Rating;
use App\Models\Actor;
use App\Models\Category;
use App\Models\Film;
use App\Models\Language;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actor', function (Blueprint $table) {
            $table->id('actor_id');
            $table->text('first_name');
            $table->text('last_name');
            $table->dateTime('last_update');
        });

        Schema::create('category', function (Blueprint $table) {
            $table->id('category_id');
            $table->text('name');
            $table->dateTime('last_update')->default(new Expression('now()'));
        });

        Schema::create('language', function (Blueprint $table) {
            $table->id('language_id');
            $table->text('name');
            $table->dateTime('last_update')->default(new Expression('now()'));
        });

        Schema::create('films', function (Blueprint $table) {
            $table->id('film_id');
            $table->text('title');
            $table->text('description');
            $table->year('release_year');
            $table->foreignIdFor(Language::class);
            $table->integer('original_language_id');
            $table->smallInteger('rental_duration');
            $table->float('rental_rate');
            $table->smallInteger('length');
            $table->float('replacement_cost');
            $table->enum('rating', array_column(Rating::cases(), 'value'));;
            $table->dateTime('last_update')->default(new Expression('now()'));;
            $table->text('special_features');
            $table->vector('fulltext');
        });

        Schema::create('film_actor', function (Blueprint $table) {
            $table->foreignIdFor(Actor::class);
            $table->foreignIdFor(Film::class);
            $table->dateTime('last_update')->default(new Expression('now()'));;
        });

        Schema::create('film_category', function (Blueprint $table) {
            $table->foreignIdFor(Film::class);
            $table->foreignIdFor(Category::class);
            $table->dateTime('last_update')->default(new Expression('now()'));;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
