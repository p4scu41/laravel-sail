<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilmResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'film_id' => $this->resource->film_id,
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'release_year' => $this->resource->release_year,
            'rental_duration' => $this->resource->rental_duration,
            'rental_rate' => $this->resource->rental_rate,
            'length' => $this->resource->length,
            'replacement_cost' => $this->resource->replacement_cost,
            'rating' => $this->resource->rating,
            'last_update' => $this->resource->last_update,
            'special_features' => $this->resource->special_features,
            'fulltext' => $this->resource->fulltext,
            'language' => $this->whenLoaded('language', fn () => $this->resource->language->name),
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'actors' => ActorResource::collection($this->whenLoaded('actors')),
        ];
    }
}
