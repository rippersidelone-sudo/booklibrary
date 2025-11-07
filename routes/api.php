<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use Illuminate\Http\Request;

Route::get('/author/{id}/books', function (int $id, Request $request) {
    return response()->json(
        Book::query()
            ->where('author_id', $id)
            ->select('id', 'title')
            ->orderBy('title')
            ->get()
    );
});
