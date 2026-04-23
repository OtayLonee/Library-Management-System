@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold text-white mb-4">Welcome, Staff Member</h1>
    <p class="text-gray-400">This is your staff management dashboard.</p>

        <div class="bg-[#D1D1D1] p-6 rounded-lg mb-6 max-w-2xl mx-auto">
            <h2 class="font-bold mb-4 uppercase text-left">Borrowed</h2>
            <div class="bg-white p-4 rounded shadow mb-2 text-left">Book Title Example</div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-red-400 underline hover:text-red-600">Logout</button>
        </form>
    </div>
@endsection
