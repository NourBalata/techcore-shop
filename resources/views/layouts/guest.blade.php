<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'TechCore') }}</title>
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, .italic {
            font-family: 'Orbitron', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
        
        /* Fix input text color */
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            color: white !important;
        }
        
        input::placeholder {
            color: rgb(156, 163, 175) !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#020617] via-[#0f172a] to-[#020617] min-h-screen text-white antialiased overflow-x-hidden">
    
    <!-- Navigation -->
    <nav class="bg-[#020617]/80 backdrop-blur-xl border-b border-white/10 shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-black italic text-white tracking-tight">TechCore</span>
                </a>

                <!-- Auth Links -->
                <div class="flex items-center gap-4">
                    @if(request()->routeIs('register'))
                        <a href="{{ route('login') }}" wire:navigate class="text-gray-300 hover:text-white font-bold transition-colors flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}" wire:navigate class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black rounded-xl transition-all shadow-lg shadow-blue-500/30 hover:scale-105">
                            Get Started
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-12 relative overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-transparent to-purple-500/5 pointer-events-none"></div>
        <div class="absolute top-20 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full filter blur-[120px]"></div>
        <div class="absolute bottom-20 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full filter blur-[120px]"></div>

        <div class="w-full max-w-md relative z-10">
            
            <!-- Logo/Brand -->
            <div class="text-center mb-8">
                <a href="/" wire:navigate class="inline-block group">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-2xl shadow-2xl shadow-blue-500/30 mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-bolt text-white text-3xl"></i>
                    </div>
                </a>
                <h1 class="text-3xl font-black italic text-white tracking-tight mb-2">
                    Welcome to <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">TechCore</span>
                </h1>
                @if(request()->routeIs('register'))
                    <p class="text-gray-400">Create your account</p>
                @else
                    <p class="text-gray-400">Sign in to your account</p>
                @endif
            </div>

            <!-- Auth Card -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl p-8">
                {{ $slot }}
            </div>

            <!-- Register/Login Link -->
            @if(request()->routeIs('login'))
                <p class="text-center text-gray-400 text-sm mt-6">
                    Don't have an account? 
                    <a href="{{ route('register') }}" wire:navigate class="text-blue-400 hover:text-blue-300 font-bold transition-colors">
                        Sign up now
                    </a>
                </p>
            @elseif(request()->routeIs('register'))
                <p class="text-center text-gray-400 text-sm mt-6">
                    Already have an account? 
                    <a href="{{ route('login') }}" wire:navigate class="text-blue-400 hover:text-blue-300 font-bold transition-colors">
                        Sign in here
                    </a>
                </p>
            @endif
        </div>
    </div>

</body>
</html>