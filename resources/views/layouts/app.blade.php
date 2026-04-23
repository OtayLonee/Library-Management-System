<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Library System</title>
</head>
<body class="bg-[#1C1C1E] min-h-screen text-black">


    <nav class="fixed bottom-0 w-full bg-[#303030] md:top-0 md:left-0 md:h-full md:w-20 flex md:flex-col justify-around md:justify-center items-center py-4 z-50 border-t md:border-t-0 md:border-r border-[#404040]">

        {{-- Normalize the role to lowercase and remove spaces --}}
        @php
            $userRole = strtolower(trim(auth()->user()->role ?? ''));
        @endphp

        {{-- STUDENT NAVIGATION --}}
        @if($userRole === 'student')
            <a href="{{ route('home') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('home') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">★</a>
            <a href="{{ route('library.index') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('library.index') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">+</a>

        {{-- STAFF NAVIGATION --}}
        @elseif($userRole === 'staff')
            <a href="{{ route('staff.requests') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('staff.requests') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">⚡</a>
            <a href="{{ route('books.index') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('books.*') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">📚</a>

        {{-- ADMIN NAVIGATION --}}
        @elseif($userRole === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">⚙️</a>
            <a href="{{ route('books.index') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('books.*') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">📚</a>
        @endif

        {{-- SHARED LINK --}}
        <a href="{{ route('account') }}" class="p-3 text-white rounded-xl transition text-2xl {{ request()->routeIs('account') ? 'bg-[#1C1C1E] pointer-events-none' : 'hover:bg-[#404040]' }}">👤</a>

    </nav>

    <main class="md:ml-20 min-h-screen pb-20 md:pb-0">
        <div class="max-w-6xl mx-auto px-6 py-10">
            @yield('content')
        </div>
    </main>

</body>
</html>
