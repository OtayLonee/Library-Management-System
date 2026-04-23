@extends('layouts.app')

@section('content')
<h1 class="text-white text-3xl font-bold mb-8 text-center">Manage Borrow Requests</h1>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="p-4">Student</th>
            <th class="p-4">Book</th>
            <th class="p-4">Status</th>
            <th class="p-4">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($requests as $request)
        <tr class="border-b">
            <td class="p-4">{{ $request->user->name }}</td>
            <td class="p-4">{{ $request->book->title }}</td>
            <td class="p-4">{{ ucfirst($request->status) }}</td>
            <td class="p-4">
                @if($request->status == 'pending')
                    <form action="{{ route('staff.approve', $request->id) }}" method="POST">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-1 rounded">Approve</button>
                    </form>
                @elseif($request->status == 'approved')
                    <form action="{{ route('staff.return', $request->id) }}" method="POST">
                        @csrf
                        <button class="bg-blue-600 text-white px-4 py-1 rounded">Confirm Return</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
