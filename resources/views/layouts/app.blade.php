<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Fontys Resource Booking') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-neutral-100 text-neutral-900 font-body antialiased">

    <nav class="bg-voodoo text-white sticky top-0 z-50 border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="font-heading text-2xl font-bold tracking-tight">
                        Fontys<span class="text-rum ml-0.5">Tracker</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-sm font-medium hover:text-rum transition-colors">Home</a>
                    <a href="{{ route('resources') }}" class="text-sm font-medium hover:text-rum transition-colors">Resources</a>
                    <div class="relative group">
                    <button class="text-white hover:text-lavender-gray transition-colors flex items-center gap-1">
                        More
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-voodoo rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-voodoo/20">
                        <div class="py-2">
                            @php
                                $isFaqActive = request()->is('faq*');
                                $isContactActive = request()->is('contact*');
                            @endphp
                            <a href="/faq" 
                               class="block px-4 py-2 text-white hover:text-lavender-gray hover:bg-voodoo/50 transition-colors {{ $isFaqActive ? 'font-bold bg-voodoo/30' : '' }}">
                                FAQ
                            </a>
                            <a href="/contact" 
                               class="block px-4 py-2 text-white hover:text-lavender-gray hover:bg-voodoo/50 transition-colors {{ $isContactActive ? 'font-bold bg-voodoo/30' : '' }}">
                                Contact
                            </a>
                        </div>
                    </div>
                </div>
                    @auth
                        <a href="{{ route('bookings.dashboard') }}" class="text-sm font-medium hover:text-rum transition-colors">Dashboard</a>
                    @endauth
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        <div class="flex items-center gap-4">
                            <div class="text-right hidden sm:block">
                                <p class="text-[10px] uppercase tracking-widest text-white/50 leading-none mb-1">Signed in as</p>
                                <p class="text-sm font-bold leading-none">{{ auth()->user()->name }}</p>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-rum hover:bg-rum/80 text-white px-5 py-2 rounded-xl text-xs font-bold transition-all shadow-md">
                                    LOGOUT
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="text-sm font-medium hover:text-white/70 transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="bg-white text-voodoo px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-neutral-200 transition-all shadow-md">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>