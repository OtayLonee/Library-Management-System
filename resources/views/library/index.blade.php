{{-- @extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app') --}}
@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Library Catalog</h1>
        <p class="text-gray-400">Select a book below to request a loan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($books as $book)
            <div class="bg-[#2C2C2E] p-6 rounded-2xl border border-[#404040] shadow-lg flex flex-col justify-between transition hover:border-gray-500">
                <div>
                    <h2 class="text-xl font-bold text-white mb-1">{{ $book->title }}</h2>
                    <p class="text-gray-400 text-sm mb-4 italic">{{ $book->author }}</p>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#404040] pt-4">
                    <span class="text-sm font-semibold {{ $book->available_copies > 0 ? 'text-green-400' : 'text-red-400' }}">
                        {{ $book->available_copies > 0 ? $book->available_copies . ' Available' : 'Out of Stock' }}
                    </span>

                    @if($book->available_copies > 0)
                        <form action="{{ route('library.borrow', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-white text-black px-4 py-2 rounded-lg font-bold hover:bg-gray-200 transition text-sm">
                                Borrow
                            </button>
                        </form>
                    @else
                        <button disabled class="bg-gray-600 text-gray-400 px-4 py-2 rounded-lg cursor-not-allowed text-sm">
                            Unavailable
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full p-12 text-center text-gray-500 bg-[#2C2C2E] rounded-2xl border border-[#404040]">
                No books available in the library at this moment.
            </div>
        @endforelse
    </div>
@endsection
