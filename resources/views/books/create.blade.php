@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('books.index') }}"
           class="inline-block bg-[#303030] text-white px-6 py-2 rounded hover:bg-[#3A3A3A] transition">
           ← Back to Inventory
        </a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-xl">
        <h1 class="text-2xl font-bold mb-6 border-b pb-2">Add New Book</h1>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Title</label>
                <input type="text" name="title" placeholder="e.g., Introduction to Information Systems"
                       class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-[#303030] focus:outline-none" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Author</label>
                <input type="text" name="author" placeholder="e.g., John Doe"
                       class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-[#303030] focus:outline-none" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Total Copies</label>
                <input type="number" name="total_copies" placeholder="1" min="1"
                       class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-[#303030] focus:outline-none" required>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-green-600 text-white py-2 rounded hover:bg-green-700 transition font-semibold">
                    Save Book
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
