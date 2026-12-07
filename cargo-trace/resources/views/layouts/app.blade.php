<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CargoTrace — Real-Time Maritime Shipment Visibility')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col selection:bg-sky-500 selection:text-white">

    <!-- Sticky Glass Navbar -->
    <nav class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur-md border-b border-slate-800/80 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Brand Logo + Navigation -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('public.track') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center shadow-md shadow-sky-500/20 group-hover:scale-105 transition">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l2.5-6h13L21 17M4 17c1.5 1.5 3.5 1.5 5 0 1.5 1.5 3.5 1.5 5 0 1.5 1.5 3.5 1.5 5 0M9 11V6h6v5M12 3v3" />
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-white">
                            Cargo<span class="text-sky-400">Trace</span>
                        </span>
                    </a>

                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('public.track') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('public.track') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            Lacak Resi
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('shipment-requests.index') }}"
                               class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('shipment-requests.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                Permintaan
                            </a>
                            <a href="{{ route('shipments.index') }}"
                               class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('shipments.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                Shipment
                            </a>

                            @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                                <a href="{{ route('voyages.index') }}"
                                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('voyages.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Voyage
                                </a>
                                <a href="{{ route('locations.index') }}"
                                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('locations.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Pelabuhan
                                </a>
                                <a href="{{ route('carriers.index') }}"
                                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('carriers.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Carrier
                                </a>
                                <a href="{{ route('vessels.index') }}"
                                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('vessels.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Kapal
                                </a>
                            @endif

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('audit-logs.index') }}"
                                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('audit-logs.*') ? 'bg-amber-500/20 text-amber-300' : 'text-amber-400/90 hover:text-amber-300 hover:bg-slate-800/60' }}">
                                    Audit Log
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center space-x-3">
                    @auth
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition" title="Notifikasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1 right-1 px-1.5 py-0.2 text-[10px] font-bold rounded-full bg-rose-500 text-white ring-2 ring-slate-950">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        <div class="text-right hidden sm:block pl-2 border-l border-slate-800">
                            <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] font-bold tracking-wider text-sky-400 uppercase">{{ auth()->user()->role }}</div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-700 hover:border-rose-500 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white px-3 py-2 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-md shadow-sky-500/20 transition">
                            Daftar Customer
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-5">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 px-4 py-3.5 rounded-r-lg shadow-sm text-sm flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-900 px-4 py-3.5 rounded-r-lg shadow-sm text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow @yield('main-class', 'max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8')">
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="bg-slate-950 text-slate-400 border-t border-slate-900 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-bold text-white text-sm">Cargo<span class="text-sky-400">Trace</span></span>
                <span>&mdash; Global Maritime Shipment Visibility &amp; Tracking Platform</span>
            </div>
            <div class="text-slate-500">
                &copy; {{ date('Y') }} CargoTrace Logistics System. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
