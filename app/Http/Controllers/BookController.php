<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // GET /api/books
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $books
        ]);
    }

    // GET /api/books/{id}
    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail buku ditemukan',
            'data' => $book
        ]);
    }

    // POST /api/books
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'year' => 'required|integer|min:1900',
            'stock' => 'required|integer|min:0'
        ]);

        $book = Book::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    // PUT /api/books/{id}
    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'year' => 'required|integer|min:1900',
            'stock' => 'required|integer|min:0'
        ]);

        $book->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil diperbarui',
            'data' => $book
        ]);
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil dihapus',
            'data' => null
        ]);
    }
}