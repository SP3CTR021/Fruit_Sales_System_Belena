<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fruit Sales System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50 text-gray-900">
    <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-indigo-500 selection:text-white">
        
        <!-- Decorative Background Elements -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[30%] -right-[10%] w-[70%] h-[70%] rounded-full bg-gradient-to-b from-green-100 to-green-50 blur-3xl opacity-60"></div>
            <div class="absolute -bottom-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-gradient-to-t from-orange-100 to-orange-50 blur-3xl opacity-60"></div>
        </div>

        <div class="relative z-10 w-full max-w-5xl px-6 lg:px-8">
            <header class="flex justify-between items-center py-6">
                <div class="flex items-center gap-2">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="text-xl font-bold tracking-tight text-gray-900">FruitSys</span>
                </div>
                @if (Route::has('login'))
                    <nav class="flex justify-end gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-medium text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-800 focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition-colors">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="mt-16 flex flex-col items-center text-center">
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">
                    Manage Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-emerald-400">Fruit Sales</span>
                </h1>
                <p class="mt-4 text-lg md:text-xl text-gray-600 max-w-2xl">
                    A comprehensive MVC-based platform for managing fruit inventory, tracking stock availability, and generating insightful reports for your business.
                </p>
                
                <div class="mt-10 flex flex-col sm:flex-row gap-4 w-full sm:w-auto justify-center">
                    @auth
                        <a href="{{ url('/fruits') }}" class="inline-flex justify-center items-center px-8 py-4 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Manage Inventory
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-4 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Get Started Now
                        </a>
                    @endauth
                </div>
            </main>
        </div>
    </div>
</body>
</html>
