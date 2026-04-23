@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-white text-3xl font-bold mb-8 text-center">Manage Library</h1>

        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}"
            class="inline-block bg-[#303030] text-white px-6 py-2 rounded hover:bg-[#3A3A3A] transition">
            ← Back to Admin Dashboard
            </a>
        </div>

    <div class="bg-white p-6 rounded-lg shadow-xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Book Inventory Management</h1>
            <a href="{{ route('books.create') }}" class="bg-[#303030] hover:bg-[#3A3A3A] text-white px-4 py-2 rounded shadow transition flex items-center">
                <span class="mr-2">+</span> Add New Book
            </a>
        </div>

        <div class="overflow-hidden border border-gray-200 rounded-lg">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-4 text-gray-600 font-semibold">Title</th>
                        <th class="p-4 text-gray-600 font-semibold">Author</th>
                        <th class="p-4 text-gray-600 font-semibold text-center">Status</th>
                        <th class="p-4 text-gray-600 font-semibold text-center">Copies (Available/Total)</th>
                        <th class="p-4 text-gray-600 font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-4 font-medium text-gray-800">{{ $book->title }}</td>
                        <td class="p-4 text-gray-600">{{ $book->author }}</td>

                        <td class="p-4 text-center">
                            @if($book->available_copies > 0)
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Available</span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Out of Stock</span>
                            @endif
                        </td>

                        <td class="p-4 text-center font-mono">
                            {{ $book->available_copies }} / {{ $book->total_copies }}
                        </td>

                        <td class="p-4 flex justify-center gap-3">
                            <a href="{{ route('books.edit', $book->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Edit</a>

                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500 italic">No books in inventory. Add your first book above.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
