<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Student Registration</title>
</head>
<body class="bg-[#1C1C1E] flex items-center justify-center min-h-screen">

    <div class="bg-[#D1D1D1] p-10 rounded-lg shadow-xl w-full max-w-sm sm:max-w-md">
        <h2 class="text-2xl font-bold text-black mb-6 text-center">Student Registration</h2>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-200 text-red-800 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-black text-sm font-semibold mb-1">Full Name</label>
                <input type="text" name="name" class="w-full p-2 bg-white rounded shadow-inner text-gray-800" required>
            </div>

            <div class="mb-4">
                <label class="block text-black text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" class="w-full p-2 bg-white rounded shadow-inner text-gray-800" required>
            </div>

            <div class="mb-4">
                <label class="block text-black text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2 bg-white rounded shadow-inner text-gray-800" required>
            </div>

            <div class="mb-6">
                <label class="block text-black text-sm font-semibold mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full p-2 bg-white rounded shadow-inner text-gray-800" required>
            </div>

            <button type="submit" class="w-full bg-[#303030] text-white py-2.5 rounded-lg text-lg font-semibold hover:bg-[#3A3A3A] transition">
                Register Account
            </button>
        </form>

        <p class="mt-4 text-center">
            <a href="/login/student" class="text-sm text-black underline">Back to Login</a>
        </p>
    </div>

</body>
</html>
