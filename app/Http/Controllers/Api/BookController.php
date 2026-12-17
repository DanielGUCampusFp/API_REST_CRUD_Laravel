<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // LISTAR TODOS LOS LIBROS
    public function index()
    {
        $books = Book::all();

        return response()->json($books, 200);
    }

    // MOSTRAR UN LIBRO POR ID
    public function show(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        return response()->json($book, 200);
    }

    // CREAR UN LIBRO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'genre' => 'required|string|max:255',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Libro creado correctamente',
            'book' => $book
        ], 201);
    }

    // ACTUALIZAR UN LIBRO (PUT / PATCH)
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'genre' => 'sometimes|required|string|max:255',
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Libro actualizado correctamente',
            'book' => $book
        ], 200);
    }

    // ELIMINAR UN LIBRO
    public function destroy(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Libro eliminado correctamente'
        ], 200);
    }

    // AMPLIACIÓN 1: BÚSQUEDA POR AUTOR (?author=...)
    public function search(Request $request)
    {
        $author = $request->input('author');

        if (!$author) {
            return response()->json([
                'message' => 'Debes indicar el parámetro author'
            ], 400);
        }

        $books = Book::where('author', 'LIKE', '%' . $author . '%')->get();

        return response()->json($books, 200);
    }

    // AMPLIACIÓN 2: FILTRADO POR GÉNERO (?name=...)
    public function genre(Request $request)
    {
        $name = $request->input('name');

        if (!$name) {
            return response()->json([
                'message' => 'Debes indicar el parámetro name'
            ], 400);
        }

        $books = Book::where('genre', $name)->get();

        return response()->json($books, 200);
    }

    // AMPLIACIÓN 3: LIBROS DISPONIBLES (stock > 0)
    public function available()
    {
        $books = Book::where('stock', '>', 0)->get();

        return response()->json($books, 200);
    }
}