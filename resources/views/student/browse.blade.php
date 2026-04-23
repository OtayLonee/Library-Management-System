@extends('layouts.app')

@section('content')
<h1 class="text-white text-3xl font-bold mb-6">Library Catalog</h1>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach(\App\Models\Book::all() as $book)
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="font-bold text-lg">{{ $book->title }}</h2>
        <p class="text-gray-600 mb-4">Author: {{ $book->author }}</p>

        <form action="{{ route('student.request', $book->id) }}" method="POST">
            @csrf
            <button class="bg-[#303030] text-white px-4 py-2 rounded hover:bg-[#404040]">Request to Borrow</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
