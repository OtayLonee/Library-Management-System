<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#1C1C1E] min-h-screen flex items-center justify-center p-6">
    <div class="bg-[#D1D1D1] p-8 rounded-lg shadow-xl w-full max-w-sm">
        <h2 class="text-2xl font-bold mb-6 text-center text-black">Create Staff Account</h2>

        <form action="{{ route('admin.staff.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Full Name</label>
                <input type="text" name="name" class="w-full p-2 bg-white rounded shadow-inner" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" class="w-full p-2 bg-white rounded shadow-inner" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Temporary Password</label>
                <input type="password" name="password" class="w-full p-2 bg-white rounded shadow-inner" required>
            </div>
            <button type="submit" class="w-full bg-[#303030] text-white py-2.5 rounded-lg font-semibold hover:bg-[#3A3A3A] transition">
                Create Account
            </button>
        </form>
        <p class="mt-4 text-center"><a href="{{ route('admin.dashboard') }}" class="text-sm underline">Back to Admin</a></p>
    </div>
</body>
</html>
