@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto text-center">
        <h1 class="text-white text-3xl font-bold mb-8">Account</h1>

        <div class="bg-[#D1D1D1] p-8 rounded-lg shadow-xl text-left">
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">NAME</label>
                <div class="p-3 bg-white rounded">{{ auth()->user()->name }}</div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">EMAIL</label>
                <div class="p-3 bg-white rounded">{{ auth()->user()->email }}</div>
            </div>

            <button class="w-full bg-[#303030] text-white py-3 rounded-lg font-bold mb-4">Change Password</button>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full border-2 border-[#303030] py-3 rounded-lg font-bold hover:bg-[#303030] hover:text-white transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
@endsection
