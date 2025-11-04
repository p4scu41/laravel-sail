<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class BookSearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $cache_key = 'books'.Arr::query($request->query());

        return Cache::remember($cache_key, now()->addMinute(), function () use ($request) {
            return BookResource::collection(Book::search($request->input('term'))->paginate());
        });
    }
}
