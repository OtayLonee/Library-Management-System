<!DOCTYPE html>
<html lang="en">
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#1C1C1E] flex items-center justify-center min-h-screen">
    <div class="bg-[#D1D1D1] p-8 rounded-lg shadow-xl w-full max-w-sm">
        <h2 class="text-2xl font-bold mb-6 text-center">User Profile</h2>
        <div class="space-y-4">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> <span class="capitalize bg-black text-white px-2 py-1 rounded text-sm">{{ $user->role }}</span></p>
        </div>

        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="block w-full text-center border-2 border-[#303030] text-[#303030] py-2 rounded font-semibold hover:bg-[#303030] hover:text-white transition">
                Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
