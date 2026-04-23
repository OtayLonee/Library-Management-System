@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-6">Library Catalog</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($books as $book)
            @php
                // Check if the current book is in the user's pending requests
                $existingRequest = $myRequests->firstWhere('book_id', $book->id);
            @endphp

            <div class="bg-white p-6 rounded shadow">
                <h2 class="font-bold">{{ $book->title }}</h2>

                @if($existingRequest)
                    {{-- If request exists, show Cancel button --}}
                    <form action="{{ route('student.cancel', $existingRequest->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="bg-red-600 text-white px-4 py-2 rounded">Cancel Request</button>
                    </form>
                @else
                    {{-- If no request, show Request button --}}
                    <form action="{{ route('student.request', $book->id) }}" method="POST">
                        @csrf
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Request to Borrow</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
