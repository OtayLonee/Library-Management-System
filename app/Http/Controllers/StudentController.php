<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        // Fetch borrows for the logged-in student, including the book details
        $borrows = Borrow::where('user_id', Auth::id())->with('book')->get();
        return view('student.dashboard', compact('borrows'));
    }

    public function requestBook(Request $request, $bookId)
    {
        // Ensure you are creating the record properly
        \App\Models\Borrow::create([
            'user_id' => auth()->id(),
            'book_id' => $bookId,
            'status' => 'pending' // Make sure this matches your DB column 'status'
        ]);

        return back()->with('success', 'Borrow request sent!');
    }

    public function returnBook($id)
    {
        // 1. Find the borrow record
        $borrow = Borrow::where('user_id', Auth::id())->findOrFail($id);

        // 2. Update status to 'returned'
        $borrow->update(['status' => 'returned']);

        // 3. Increment the book availability
        // Using the relationship 'book' that is already defined in your model
        if ($borrow->book) {
            $borrow->book->increment('available_copies');
        }

        return back()->with('success', 'Book returned successfully.');
    }

    public function cancelRequest($id)
    {
        // Find the record and ensure it belongs to the user
        $borrow = \App\Models\Borrow::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $borrow->delete();
        return back()->with('success', 'Request cancelled.');
    }
}
