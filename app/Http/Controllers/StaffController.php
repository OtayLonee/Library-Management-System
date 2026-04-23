<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // Show Dashboard with Stats
    public function index() {
        return view('staff.dashboard'); // Ensure this points to the file we just created
    }

    // List all Borrow Requests
    public function requests()
    {
        // Ensure you are fetching ALL pending requests
        $requests = \App\Models\Borrow::with(['user', 'book'])
            ->where('status', 'pending')
            ->get();

        return view('staff.requests', compact('requests'));
    }

    // Approve Borrow Request
    public function approve($id) {
        $borrow = Borrow::findOrFail($id);
        $book = Book::findOrFail($borrow->book_id);

        if ($book->available_copies > 0) {
            $borrow->update(['status' => 'approved']);
            $book->decrement('available_copies');
            return back()->with('success', 'Borrow request approved!');
        }
        return back()->with('error', 'No copies available!');
    }

    // Confirm Return
    public function confirmReturn($id) {
        $borrow = Borrow::findOrFail($id);
        $book = Book::findOrFail($borrow->book_id);

        $borrow->update(['status' => 'returned']);
        $book->increment('available_copies');
        return back()->with('success', 'Book returned and inventory updated.');
    }

    public function viewBorrowed()
    {
        // Fetch pending requests
        $requests = \App\Models\Borrow::where('status', 'pending')
                        ->with(['user', 'book'])
                        ->get();

        // Fetch active loans (approved)
        $activeLoans = \App\Models\Borrow::where('status', 'approved')
                        ->with(['user', 'book'])
                        ->get();

        return view('staff.borrowed', compact('requests', 'activeLoans'));
    }
}
