<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Resources\BookResource;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // GET /api/books - Get all books
    public function index()
    {
        $books = Book::latest()->paginate(5);

        return BookResource::make(
            true,
            'List Data Books',
            $books
        );
    }

    // POST /api/books - Create a new book
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string',
            'year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::create($validator->validated());

        return BookResource::make(
            true,
            'Book created successfully',
            $book
        );
    }

    // GET /api/books/{id} - Get a book by ID
    public function show($id)
    {
        $book = Book::find($id);

        return BookResource::make(
            true,
            'Book found',
            $book
        );
    }

    // UPDATE (PUT) /api/books/{id} - Update a book
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string',
            'year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::find($id);
        $book->update($validator->validated());

        return BookResource::make(
            true,
            'Book updated successfully',
            $book
        );
    }

    // DELETE /api/books/{id} - Delete a book
    public function destroy($id)
    {
        $book = Book::find($id);
        $book->delete();

        return BookResource::make(
            true,
            'Book deleted successfully',
            null
        );
    }
}
