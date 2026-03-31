<!DOCTYPE html>
<html>
<head>
    <title>Portfolio</title>
    @vite('resources/css/app.css')
</head>
<body>

    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between">
            <h1 class="font-bold text-xl">MyPortfolio</h1>

            <div class="space-x-4">
                <a href="/" class="hover:text-blue-500">Home</a>
                <a href="/about" class="hover:text-blue-500">About</a>
                <a href="/projects" class="hover:text-blue-500">Projects</a>
                <a href="/contact" class="hover:text-blue-500">Contact</a>
            </div>
        </div>
    </nav>

    {{-- isi dari page akan masuk ke sini --}}
    @yield('content')

</body>
</html>