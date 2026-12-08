<?php

namespace App\Http\Controllers;

use App\Enums\BookStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        // TODO 27: get ONLY the logged user's books, newest first (see concept 19)
        //          hint: $request->user()->books()->latest()->get()
        $books = $request->user()->books()->latest()->get();
        // TODO 28: return the view 'books.index' passing $books
        //          hint: compact('books')
        return view('books.index', compact('books'));
    }
    
    public function create(): View
    {
        // TODO 29: return the view 'books.create' passing BookStatus::cases()
        //          as 'statuses' (see concept 20)
        return view('books.create', ['statuses' => BookStatus::cases()]);
    }
    
    public function store(Request $request): RedirectResponse
    {
        // TODO 30: validate and save the result in $data:
        //   title  (required, string, max 255)
        //   author (required, string, max 255)
        //   status (required, Rule::enum(BookStatus::class))
        //   rating (nullable, integer, between 1 and 5)
        //   notes  (nullable, string)
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(BookStatus::class)],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'notes' => ['nullable', 'string'],
        ]);
        // TODO 31: create the book through the logged user's relationship
        //          (see concept 19)
        $request->user()->books()->create($data);
        // TODO 32: redirect to the route 'books.index' with a flash message
        //          'success' => 'Book added!' (see concept 21)
        return to_route('books.index')->with(['success' => 'Book added!']);
    }
}