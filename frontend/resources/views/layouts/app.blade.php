<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Publishing Platform')</title>
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Sidebar -->
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="hidden md:flex md:flex-shrink-0">
        <div class="flex flex-col w-64 bg-gray-900">
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 bg-gray-800 px-4">
                <i class="fas fa-book-open text-blue-400 text-2xl mr-2"></i>
                <span class="text-white font-bold text-lg">Publishing Platform</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                          {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    <i class="fas fa-tachometer-alt mr-3 w-5 text-center"></i>
                    Dashboard
                </a>

                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Katalog</p>
                </div>

                <a href="{{ route('books.index') }}"
                   class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                          {{ request()->routeIs('books.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    <i class="fas fa-book mr-3 w-5 text-center"></i>
                    Buku
                </a>

                <a href="{{ route('authors.index') }}"
                   class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                          {{ request()->routeIs('authors.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    <i class="fas fa-user-edit mr-3 w-5 text-center"></i>
                    Penulis
                </a>

                <a href="{{ route('publishers.index') }}"
                   class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                          {{ request()->routeIs('publishers.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    <i class="fas fa-building mr-3 w-5 text-center"></i>
                    Penerbit
                </a>
            </nav>

            <!-- User Info -->
            <div class="flex-shrink-0 p-4 border-t border-gray-700">
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-blue-500 flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-sm font-semibold">
                            {{ strtoupper(substr(session('user.name', 'U'), 0, 1)) }}
                        </span>
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ session('user.name', 'User') }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ session('user.email', '') }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="ml-2">
                        @csrf
                        <button type="submit" title="Logout"
                                class="text-gray-400 hover:text-red-400 transition-colors">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex flex-col flex-1 overflow-hidden">
        <!-- Top bar (mobile) -->
        <div class="md:hidden bg-gray-900 text-white px-4 py-3 flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-book-open text-blue-400 text-xl mr-2"></i>
                <span class="font-bold">Publishing Platform</span>
            </div>
            <button onclick="toggleMobileMenu()" class="text-gray-300 hover:text-white">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-gray-800 px-2 py-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Dashboard</a>
            <a href="{{ route('books.index') }}" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Buku</a>
            <a href="{{ route('authors.index') }}" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Penulis</a>
            <a href="{{ route('publishers.index') }}" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Penerbit</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="block w-full text-left px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-gray-700 rounded-md">Logout</button>
            </form>
        </div>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 flex items-start" id="flash-success">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-3 flex-shrink-0"></i>
                    <p>{{ session('success') }}</p>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 flex items-start" id="flash-error">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3 flex-shrink-0"></i>
                    <p>{{ session('error') }}</p>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}
setTimeout(() => {
    ['flash-success','flash-error'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.remove();
    });
}, 5000);
</script>
@stack('scripts')
</body>
</html>
