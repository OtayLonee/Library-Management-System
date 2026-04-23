<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>
<body class="bg-[#1C1C1E] flex items-center justify-center min-h-screen">
    <div class="bg-[#D1D1D1] p-10 rounded-lg shadow-xl w-full max-w-sm">
        <h2 class="text-2xl font-bold mb-8 text-center">Library Management System</h2>

        <form action="/login" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" class="w-full p-2 rounded" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2 rounded" required>
            </div>
            <button type="submit" class="w-full bg-[#303030] text-white py-2 rounded">Sign In</button>

            @if(isset($showRegister) && $showRegister)
                <div class="mt-4 border-t pt-4">
                    <p class="text-center text-sm text-gray-600 mb-2">Don't have an account?</p>
                    <a href="/register" class="block w-full text-center border-2 border-[#303030] text-[#303030] py-2.5 rounded-lg text-lg font-semibold hover:bg-[#303030] hover:text-white transition">
                        Register
                    </a>
                </div>
            @endif
        </form>


    </div>
</body>
</html>
