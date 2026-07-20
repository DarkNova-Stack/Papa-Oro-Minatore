<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        $books = $query->orderBy('book_number', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.dashboard-books', compact('books'));
    }

    public function create()
    {
        return view('dashboard.dashboard-books-create');
    }

    public function store(Request $request)
    {
        $isAvailable = $request->input('status') === 'available';

        $rules = [
            'title' => 'required|string|max:255|unique:books,title',
            'subtitle' => 'required|string|max:255',
            'book_number' => 'required|integer|unique:books,book_number',
            'status' => 'required|in:available,coming_soon',
        ];

        if ($isAvailable) {
            $rules['short_description'] = 'required|string';
            $rules['description'] = 'required|string';
            $rules['age_range'] = 'required|string|max:50';
            $rules['buy_link'] = 'required|url|max:500';
            $rules['themes'] = 'required|string';
            $rules['cover_image'] = 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        } else {
            $rules['short_description'] = 'nullable|string';
            $rules['description'] = 'nullable|string';
            $rules['age_range'] = 'nullable|string|max:50';
            $rules['buy_link'] = 'nullable|url|max:500';
            $rules['themes'] = 'nullable|string';
            $rules['cover_image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $validated = $request->validate($rules);

        if (! $isAvailable) {
            $validated['short_description'] = $validated['short_description'] ?? '';
            $validated['description'] = $validated['description'] ?? '';
            $validated['age_range'] = $validated['age_range'] ?? '';
            $validated['buy_link'] = $validated['buy_link'] ?? '';
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('books', 'public');
        }

        $validated['themes'] = $request->filled('themes')
            ? array_values(array_filter(array_map('trim', explode(',', $request->themes))))
            : [];

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book created successfully.');
    }

    public function edit(Book $book)
    {
        return view('dashboard.dashboard-books-edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $isAvailable = $request->input('status') === 'available';

        $rules = [
            'title'       => 'required|string|max:255|unique:books,title,' . $book->id,
            'subtitle'    => 'required|string|max:255',
            'book_number' => 'required|integer|unique:books,book_number,' . $book->id,
            'status'      => 'required|in:available,coming_soon',
        ];

        if ($isAvailable) {
            $rules['short_description'] = 'required|string';
            $rules['description']       = 'required|string';
            $rules['age_range']         = 'required|string|max:50';
            $rules['buy_link']          = 'required|url|max:500';
            $rules['themes']            = 'required|string';
            $rules['cover_image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        } else {
            $rules['short_description'] = 'nullable|string';
            $rules['description']       = 'nullable|string';
            $rules['age_range']         = 'nullable|string|max:50';
            $rules['buy_link']          = 'nullable|url|max:500';
            $rules['themes']            = 'nullable|string';
            $rules['cover_image']       = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $validated = $request->validate($rules);

        if (!$isAvailable) {
            $validated['short_description'] = $validated['short_description'] ?? '';
            $validated['description']       = $validated['description'] ?? '';
            $validated['age_range']         = $validated['age_range'] ?? '';
            $validated['buy_link']          = $validated['buy_link'] ?? '';
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('books', 'public');
        }

        $validated['themes'] = $request->filled('themes')
            ? array_values(array_filter(array_map('trim', explode(',', $request->themes))))
            : [];

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
