<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use JeroenG\Explorer\Infrastructure\Scout\ElasticEngine;

class BookSearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $result = BookResource::collection(Book::search($request->input('term'))->paginate());

        \Log::info('Elastic Debug', ElasticEngine::debug()->array());

        return $result;
    }
}
