<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Laravel App')</title>

    {{-- Tailwind CSS (ถ้าใช้ Vite ให้เปลี่ยนเป็น @vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- ChartJS (ใช้กับงาน W08) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-green-600 text-white px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="font-bold text-lg">EDB-ID-W8</h1>
            <div class="space-x-4">
                <a href="{{ url('/') }}" class="hover:underline">Home</a>
                <a href="{{ url('/spotify-artist-chart') }}" class="hover:underline">
                    Spotify Chart
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="container mx-auto mt-8 px-4">
        {{-- Flash Message --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page Content --}}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-10 py-4 text-center text-sm text-gray-500">
        © {{ date('Y') }} EBDS Laravel Project
    </footer>

</body>
</html>