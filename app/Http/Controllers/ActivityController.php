<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\DigitalProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    // ==================== ADMIN ====================

    public function adminIndex(Request $request)
    {
        $query = Activity::orderBy('display_order');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        $activities = $query->paginate(10)->withQueryString();

        return view('dashboard.dashboard-activities', compact('activities'));
    }

    public function searchAjax(Request $request)
    {
        $query = $request->get('q', '');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $activities = Activity::where('name', 'like', "%{$query}%")
            ->orWhere('short_description', 'like', "%{$query}%")
            ->limit(8)
            ->get(['id', 'name', 'slug', 'status', 'image']);

        return response()->json($activities);
    }

    public function create()
    {
        return view('dashboard.dashboard-activities-form');
    }

    public function store(Request $request)
    {
        $isActive = $request->input('status') === 'active';

        $rules = [
            'name' => 'required|string|max:255|unique:activities,name',
            'display_order' => 'required|integer',
            'status' => 'required|in:active,coming_soon',
        ];

        if ($isActive) {
            $rules['short_description'] = 'required|string|max:255';
            $rules['full_description'] = 'required|string';
            $rules['image'] = 'required|image|mimes:png,jpg,jpeg,webp|max:5120';
        } else {
            $rules['short_description'] = 'nullable|string|max:255';
            $rules['full_description'] = 'nullable|string';
            $rules['image'] = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
        }

        $validated = $request->validate($rules);

        if (! $isActive) {
            $validated['short_description'] = $validated['short_description'] ?? '';
            $validated['full_description'] = $validated['full_description'] ?? '';
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        Activity::create($validated);

        return redirect()->route('admin.activities.index')->with('success', 'Activity created.');
    }

    public function edit(Activity $activity)
    {
        return view('dashboard.dashboard-activities-form', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $isActive = $request->input('status') === 'active';

        $rules = [
            'name'          => 'required|string|max:255|unique:activities,name,' . $activity->id,
            'display_order' => 'required|integer',
            'status'        => 'required|in:active,coming_soon',
        ];

        if ($isActive) {
            $rules['short_description'] = 'required|string|max:255';
            $rules['full_description']  = 'required|string';
            $rules['image']             = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
        } else {
            $rules['short_description'] = 'nullable|string|max:255';
            $rules['full_description']  = 'nullable|string';
            $rules['image']             = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
        }

        $validated = $request->validate($rules);

        if (!$isActive) {
            $validated['short_description'] = $validated['short_description'] ?? '';
            $validated['full_description']  = $validated['full_description'] ?? '';
        }

        if ($request->hasFile('image')) {
            if ($activity->image) {
                Storage::disk('public')->delete($activity->image);
            }
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($validated);

        return redirect()->route('admin.activities.index')->with('success', 'Activity updated.');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Activity deleted.');
    }

    // ==================== FRONTEND ====================

    public function index()
    {
        $activities = Activity::orderBy('display_order')->get();

        return view('activities', compact('activities'));
    }

    public function show($slug)
    {
        $activity = Activity::where('slug', $slug)->firstOrFail();

        return view('activity-category', compact('activity'));
    }

    public function shop()
    {
        $categories = Activity::where('status', 'active')
            ->orderBy('display_order')
            ->get(['id', 'name', 'slug']);

        $products = DigitalProduct::with(['activity', 'book'])
            ->where('status', 'published')
            ->orderBy('id', 'desc')
            ->get();

        return view('shop', compact('categories', 'products'));
    }
}
