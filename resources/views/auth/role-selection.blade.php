<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login Selection</title>
</head>
<body class="bg-[#1C1C1E] min-h-screen flex items-center justify-center p-6">

    <div class="bg-[#D1D1D1] p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
        <h1 class="text-2xl font-bold mb-8 text-black">Welcome to NEUVLE</h1>
        <p class="mb-6 text-sm text-gray-700">Please select your role to continue</p>

        <div class="space-y-4">
            <a href="{{ route('login.student') }}"
               class="block w-full bg-[#303030] text-white py-3 rounded-lg font-semibold hover:bg-[#3A3A3A] transition">
                Login as Student
            </a>
            <a href="{{ route('login.staff') }}"
               class="block w-full bg-[#303030] text-white py-3 rounded-lg font-semibold hover:bg-[#3A3A3A] transition">
                Login as Staff/Admin
            </a>
        </div>
    </div>

</body>
</html>
