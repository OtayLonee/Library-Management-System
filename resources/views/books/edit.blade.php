@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Book</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Title</label>
            <input type="text" name="title" value="{{ $book->title }}"
                   class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Author</label>
            <input type="text" name="author" value="{{ $book->author }}"
                   class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold mb-1">Total Copies</label>
            <input type="number" name="total_copies" value="{{ $book->total_copies }}"
                   class="w-full p-2 border rounded" required>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Update Book
            </button>
            <a href="{{ route('books.index') }}" class="flex-1 text-center bg-gray-200 py-2 rounded hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
