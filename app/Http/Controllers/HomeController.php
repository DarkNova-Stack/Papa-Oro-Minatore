<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Character;
use App\Models\Activity;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $books = Book::where('status', '!=', 'draft')
            ->orderBy('id')
            ->take(4)
            ->get();

        // REMOVED: ->where('is_active', true) — fetch ALL so view can show Coming Soon
        $characters = Character::orderBy('id')->take(4)->get();
        $activities = Activity::orderBy('id')->get();

        return view('index', compact('books', 'characters', 'activities'));
    }
}
