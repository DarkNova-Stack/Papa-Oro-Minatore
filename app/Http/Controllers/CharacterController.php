<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CharacterController extends Controller
{
    // ==================== ADMIN ====================

    public function create()
    {
        $books = Book::orderBy('book_number')->get(['id', 'title', 'book_number']);

        return view('dashboard.dashboard-characters-form', compact('books'));
    }

    public function searchAjax(Request $request)
    {
        $query = $request->get('q', '');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $characters = Character::where('name', 'like', "%{$query}%")
            ->orWhere('role', 'like', "%{$query}%")
            ->limit(8)
            ->get(['id', 'name', 'slug', 'role', 'image']);

        return response()->json($characters);
    }

    public function edit(Character $character)
    {
        $books = Book::orderBy('book_number')->get(['id', 'title', 'book_number']);

        return view('dashboard.dashboard-characters-form', compact('character', 'books'));
    }

    public function adminIndex(Request $request)
    {
        $query = Character::with('book')->orderBy('display_order');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        $characters = $query->paginate(10)->withQueryString();
        $books = Book::orderBy('book_number')->get(['id', 'title', 'book_number']);

        return view('dashboard.dashboard-characters', compact('characters', 'books'));
    }

    public function store(Request $request)
    {
        $isActive = $request->input('status') === 'active';

        $rules = [
            'name'          => 'required|string|max:255|unique:characters,name',
            'role'          => 'required|string|max:255',
            'display_order' => 'required|integer',
            'status'        => 'required|in:active,coming_soon',
        ];

        if ($isActive) {
            $rules['book_id']            = 'required|exists:books,id';
            $rules['image']              = 'required|mimes:jpg,jpeg,png,webp|max:5120';
            $rules['bio']                = 'required|string|max:160';
            $rules['personality_traits'] = 'required|string|max:255';
        } else {
            $rules['book_id']            = 'nullable|exists:books,id';
            $rules['image']              = 'nullable|mimes:jpg,jpeg,png,webp|max:5120';
            $rules['bio']                = 'nullable|string|max:160';
            $rules['personality_traits'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        if (!$isActive) {
            $validated['bio']                = $validated['bio'] ?? '';
            $validated['personality_traits'] = $validated['personality_traits'] ?? '';
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('characters', 'public');
        }

        Character::create($validated);

        return redirect()->route('admin.characters.index')->with('success', 'Character created.');
    }

    public function update(Request $request, Character $character)
    {
        $isActive = $request->input('status') === 'active';

        $rules = [
            'name'          => 'required|string|max:255|unique:characters,name,' . $character->id,
            'role'          => 'required|string|max:255',
            'display_order' => 'required|integer',
            'status'        => 'required|in:active,coming_soon',
        ];

        if ($isActive) {
            $rules['book_id']            = 'required|exists:books,id';
            $rules['image']              = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
            $rules['bio']                = 'required|string|max:160';
            $rules['personality_traits'] = 'required|string|max:255';
        } else {
            $rules['book_id']            = 'nullable|exists:books,id';
            $rules['image']              = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
            $rules['bio']                = 'nullable|string|max:160';
            $rules['personality_traits'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        if (!$isActive) {
            $validated['bio']                = $validated['bio'] ?? '';
            $validated['personality_traits'] = $validated['personality_traits'] ?? '';
        }

        if ($request->hasFile('image')) {
            if ($character->image) {
                Storage::disk('public')->delete($character->image);
            }
            $validated['image'] = $request->file('image')->store('characters', 'public');
        }

        $character->update($validated);

        return redirect()->route('admin.characters.index')->with('success', 'Character updated.');
    }

    public function destroy(Character $character)
    {
        if ($character->image) {
            Storage::disk('public')->delete($character->image);
        }
        $character->delete();

        return redirect()->route('admin.characters.index')->with('success', 'Character deleted.');
    }

    // ==================== FRONTEND ====================

    public function index()
    {
        $characters = Character::with('book')
            ->orderBy('display_order')
            ->get();

        return view('characters', compact('characters'));
    }
}
