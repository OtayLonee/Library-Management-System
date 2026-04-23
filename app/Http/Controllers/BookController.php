<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. If the user is a student, show the Catalog
        if ($user->role === 'student') {
            $books = \App\Models\Book::all();
            $myRequests = \App\Models\Borrow::where('user_id', $user->id)
                            ->where('status', 'pending')
                            ->get();
            return view('student.library', compact('books', 'myRequests'));
        }

        // 2. If the user is staff or admin, show the Management table
        $books = \App\Models\Book::all();
        return view('books.index', compact('books'));
    }

    public function create() {
        return view('books.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'total_copies' => 'required|integer',
        ]);

        // When creating, total copies = available copies
        $validated['available_copies'] = $validated['total_copies'];

        Book::create($validated);
        return redirect()->route('books.index')->with('success', 'Book added!');
    }

    public function edit(Book $book) {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book) {
        $request->validate(['title' => 'required', 'author' => 'required', 'total_copies' => 'required|integer']);

        // Update logic: If total copies changed, adjust available copies proportionally
        $difference = $request->total_copies - $book->total_copies;
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'total_copies' => $request->total_copies,
            'available_copies' => $book->available_copies + $difference
        ]);

        return redirect()->route('books.index')->with('success', 'Book updated!');
    }

    public function destroy(Book $book) {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
