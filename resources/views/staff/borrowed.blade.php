<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Library Borrowing</title>
</head>
<body class="bg-[#1C1C1E] min-h-screen text-black p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-white mb-8">Borrowing Management</h1>

        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}"
            class="inline-block bg-[#303030] text-white px-6 py-2 rounded hover:bg-[#3A3A3A] transition">
            ← Back to Admin Dashboard
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-xl mb-8">
            <h2 class="text-xl font-bold mb-4">Pending Requests</h2>
            <table class="w-full text-left border-collapse">
                <tr class="bg-gray-100"><th class="p-3">User</th><th class="p-3">Book</th><th class="p-3">Action</th></tr>
                @foreach($requests as $req)
                <tr class="border-t">
                    <td class="p-3">{{ $req->user->name }}</td>
                    <td class="p-3">{{ $req->book->title }}</td>
                    <td class="p-3">
                        <form action="{{ route('staff.approve', $req->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-xl">
            <h2 class="text-xl font-bold mb-4">Currently Borrowed</h2>
            <table class="w-full text-left border-collapse">
                <tr class="bg-gray-100"><th class="p-3">User</th><th class="p-3">Book</th><th class="p-3">Action</th></tr>
                @foreach($activeLoans as $loan)
                <tr class="border-t">
                    <td class="p-3">{{ $loan->user->name }}</td>
                    <td class="p-3">{{ $loan->book->title }}</td>
                    <td class="p-3">
                        <form action="{{ route('staff.return', $loan->id) }}" method="POST">
                            @csrf
                            <button class="bg-blue-600 text-white px-3 py-1 rounded">Confirm Return</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>
