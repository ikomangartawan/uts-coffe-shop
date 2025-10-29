<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop</title>

    {{-- ✅ TailwindCSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    {{-- ☕ Navbar --}}
    <nav class="bg-gray-900 text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-wide hover:text-amber-300 transition flex items-center gap-2">
                ☕ Coffee Shop
            </a>

            <div class="hidden md:flex gap-6 text-lg font-medium">
                <a href="{{ route('categories.index') }}" class="hover:text-amber-300 transition">Categories</a>
                <a href="{{ route('products.index') }}" class="hover:text-amber-300 transition">Products</a>
                <a href="{{ route('orders.index') }}" class="hover:text-amber-300 transition">Orders</a>
            </div>

            {{-- 📱 Mobile toggle --}}
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>
        </div>

        {{-- 📱 Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-gray-800 flex-col text-center">
            <a href="{{ route('categories.index') }}" class="py-2 hover:bg-gray-700">Categories</a>
            <a href="{{ route('products.index') }}" class="py-2 hover:bg-gray-700">Products</a>
            <a href="{{ route('orders.index') }}" class="py-2 hover:bg-gray-700">Orders</a>
        </div>
    </nav>

    {{-- 🌿 Main Content --}}
    <main class="container mx-auto px-6 py-8">
        @yield('content')
    </main>

    {{-- 📜 Footer --}}
    <footer class="text-center text-gray-500 py-6 border-t mt-10">
        <p class="text-sm">&copy; {{ date('Y') }} Coffee Shop ☕ | Built with ❤️ using TailwindCSS</p>
    </footer>

    {{-- 📱 Toggle Script --}}
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
