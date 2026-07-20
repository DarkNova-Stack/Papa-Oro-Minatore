<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
class BookController extends Controller
{
    public function index()
    {
        $books = Book::paginate(5);

        return view('The_Book', compact('books'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);

        return view('single-book', compact('book'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $books = Book::query()
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('subtitle', 'like', "%{$query}%")
                        ->orWhere('short_description', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->orderBy('book_number', 'asc')
            ->limit(10)
            ->get(['id', 'book_number', 'title', 'subtitle', 'status']);

        return response()->json($books);

    }

    public function searchAjax(Request $request)
    {
        try {
            $query = $request->get('q', '');

            if (strlen($query) < 2) {
                return response()->json([]);
            }

            $perPage = 5;

            // Find matching books
            $books = Book::where('title', 'like', "%{$query}%")
                ->orWhere('subtitle', 'like', "%{$query}%")
                ->limit(10)
                ->get(['id', 'title', 'subtitle', 'cover_image']);

            // Calculate which page each book is on
            $allIds = Book::orderBy('id')->pluck('id');
            $idPositions = $allIds->flip(); // [id => index]

            $books->transform(function ($book) use ($idPositions, $perPage) {
                $index = $idPositions[$book->id] ?? 0;
                $book->page = (int) floor($index / $perPage) + 1;

                return $book;
            });

            return response()->json($books);

        } catch (\Exception $e) {
            \Log::error('Search AJAX error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
