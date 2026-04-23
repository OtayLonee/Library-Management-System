@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h1 class="text-white text-3xl font-bold mb-2">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-gray-400 mb-8">This is your student dashboard.</p>

        <div class="bg-[#D1D1D1] p-6 rounded-lg mb-6 max-w-2xl mx-auto">
            <h2 class="font-bold mb-4 uppercase text-left">Your Borrowed Books</h2>

            @forelse($borrows as $borrow)
                <div class="bg-white p-4 rounded shadow mb-2 flex justify-between items-center text-left">
                    <span>{{ $borrow->book->title }} ({{ ucfirst($borrow->status) }})</span>

                    {{-- Show button if status is 'approved' or 'active' --}}
                    @if($borrow->status === 'approved' || $borrow->status === 'active')
                        <form action="{{ route('student.return', $borrow->id) }}" method="POST" onsubmit="return confirm('Confirm returning this book?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                Return
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-gray-600 italic">No books borrowed yet.</p>
            @endforelse
        </div>
    </div>
@endsection
