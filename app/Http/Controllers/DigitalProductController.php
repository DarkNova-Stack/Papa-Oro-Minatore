<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Book;
use App\Models\DigitalProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DigitalProductController extends Controller
{
    public function adminIndex(Request $request)
    {
        $query = DigitalProduct::with(['activity', 'book'])->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->get('search').'%');
        }

        if ($request->filled('category') && $request->get('category') !== 'all') {
            $query->whereHas('activity', function ($q) use ($request) {
                $q->where('slug', $request->get('category'));
            });
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Activity::orderBy('display_order')->get(['id', 'name', 'slug']);

        return view('dashboard.dashboard-digital-products', compact('products', 'categories'));
    }

    public function searchAjax(Request $request)
    {
        $query = $request->get('q', '');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = DigitalProduct::with(['activity:id,name', 'book:id,title,book_number'])
            ->where('title', 'like', "%{$query}%")
            ->orWhere('tags', 'like', "%{$query}%")
            ->limit(8)
            ->get(['id', 'title', 'slug', 'price', 'preview_image', 'activity_id', 'book_id']);

        return response()->json($products);
    }

    public function create()
    {
        $categories = Activity::orderBy('display_order')->get(['id', 'name']);
        $books = Book::orderBy('book_number')->get(['id', 'title', 'book_number']);

        return view('dashboard.dashboard-digital-products-form', compact('categories', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:digital_products,title',
            'activity_id' => 'required|exists:activities,id',
            'book_id' => 'required|exists:books,id',
            'preview_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sample_file' => 'required|file|max:102400',
            'digital_file' => 'required|file|max:102400',
            'price' => 'required|numeric|min:0.51|max:999999.99',
            'tags' => 'required|string|max:255',
            'download_limit' => 'required|integer|min:0',
        ]);

        $validated['featured'] = $request->boolean('featured');
        $validated['cart_enabled'] = $request->boolean('cart_enabled');
        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('preview_image')) {
            $validated['preview_image'] = $request->file('preview_image')->store('products/previews', 'public');
        }
        if ($request->hasFile('sample_file')) {
            $validated['sample_file'] = $request->file('sample_file')->store('products/samples', 'public');
        }
        if ($request->hasFile('digital_file')) {
            $validated['digital_file'] = $request->file('digital_file')->store('products/files', 'public');
        }

        DigitalProduct::create($validated);

        return redirect()->route('admin.digital-products.index')->with('success', 'Product created successfully.');
    }

    public function edit(DigitalProduct $digitalProduct)
    {
        $categories = Activity::orderBy('display_order')->get(['id', 'name']);
        $books = Book::orderBy('book_number')->get(['id', 'title', 'book_number']);

        return view('dashboard.dashboard-digital-products-form', compact('digitalProduct', 'categories', 'books'));
    }

    public function update(Request $request, DigitalProduct $digitalProduct)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:digital_products,title,' . $digitalProduct->id,
            'activity_id' => 'required|exists:activities,id',
            'book_id' => 'required|exists:books,id',
            'preview_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sample_file' => 'nullable|file|max:102400',
            'digital_file' => 'nullable|file|max:102400',
            'price' => 'required|numeric|min:0.51|max:999999.99',
            'tags' => 'required|string|max:255',
            'download_limit' => 'required|integer|min:0',
        ]);

        $validated['featured'] = $request->boolean('featured');
        $validated['cart_enabled'] = $request->boolean('cart_enabled');

        if ($request->hasFile('preview_image')) {
            if ($digitalProduct->preview_image) {
                Storage::disk('public')->delete($digitalProduct->preview_image);
            }
            $validated['preview_image'] = $request->file('preview_image')->store('products/previews', 'public');
        }

        if ($request->hasFile('sample_file')) {
            if ($digitalProduct->sample_file) {
                Storage::disk('public')->delete($digitalProduct->sample_file);
            }
            $validated['sample_file'] = $request->file('sample_file')->store('products/samples', 'public');
        }

        if ($request->hasFile('digital_file')) {
            if ($digitalProduct->digital_file) {
                Storage::disk('public')->delete($digitalProduct->digital_file);
            }
            $validated['digital_file'] = $request->file('digital_file')->store('products/files', 'public');
        }

        $digitalProduct->update($validated);

        return redirect()->route('admin.digital-products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(DigitalProduct $digitalProduct)
    {
        if ($digitalProduct->preview_image) {
            Storage::disk('public')->delete($digitalProduct->preview_image);
        }
        if ($digitalProduct->sample_file) {
            Storage::disk('public')->delete($digitalProduct->sample_file);
        }
        if ($digitalProduct->digital_file) {
            Storage::disk('public')->delete($digitalProduct->digital_file);
        }

        $digitalProduct->delete();

        return redirect()->route('admin.digital-products.index')->with('success', 'Product deleted.');
    }

    public function toggleFeatured(DigitalProduct $digitalProduct)
    {
        $digitalProduct->update(['featured' => ! $digitalProduct->featured]);

        return response()->json(['featured' => $digitalProduct->featured]);
    }

    public function shop()
    {
        $categories = Activity::where('status', 'active')
            ->orderBy('display_order')
            ->get(['id', 'name', 'slug']);

        $products = DigitalProduct::with(['activity', 'book'])
            ->orderBy('id', 'desc')
            ->get();

        return view('shop', compact('categories', 'products'));
    }
}
