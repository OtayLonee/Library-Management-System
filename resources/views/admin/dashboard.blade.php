<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard</title>
</head>
<body class="bg-[#1C1C1E] min-h-screen p-8 text-black">

    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-white mb-8">Admin Dashboard</h1>

        <div class="absolute top-8 right-8">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800 transition">
                    Logout
                </button>
            </form>
        </div>

        <div class="bg-[#D1D1D1] p-6 rounded-lg shadow-xl mb-8">
            <h2 class="text-xl font-bold mb-4 border-b border-black pb-2">Library Management</h2>
            <div class="flex gap-4">
                <a href="{{ route('books.index') }}" class="bg-[#303030] text-white px-6 py-2 rounded hover:bg-[#3A3A3A] transition">
                    Manage Books List
                </a>
                <a href="{{ route('staff.borrowed') }}" class="bg-[#303030] text-white px-6 py-2 rounded hover:bg-[#3A3A3A] transition">
                    View Borrowed
                </a>
            </div>
        </div>

        <div class="bg-[#D1D1D1] p-6 rounded-lg shadow-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">User Management</h2>
                <a href="{{ route('admin.staff.create') }}" class="bg-[#303030] text-white px-4 py-2 rounded hover:bg-[#3A3A3A]">Add Staff</a>
            </div>

            <table class="w-full bg-white rounded shadow-inner overflow-hidden">
                <thead class="bg-gray-300">
                    <tr class="text-left">
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="border-t border-gray-200">
                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4">{{ $user->email }}</td>
                        <td class="p-4 capitalize">{{ $user->role }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.user.show', $user->id) }}" class="text-blue-600 font-semibold underline">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
