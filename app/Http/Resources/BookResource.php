<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * @var \App\Models\Book
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'cover_image' => $this->resource->cover_image,
            'description' => $this->resource->description,
            'published_at' => $this->resource->published_at,
            'status' => $this->resource->status,
            'meta' => $this->resource->meta,
            'author' => $this->whenLoaded(
                'author',
                fn () => new AuthorResource($this->resource->author)
            ),
        ];
    }
}
