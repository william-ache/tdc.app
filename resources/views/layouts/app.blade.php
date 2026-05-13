<!DOCTYPE html>
<html lang="es" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tendencia | @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.6.2/dist/countUp.umd.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { 
                        primary: '#C2185B', 
                        secondary: '#F06292',
                        accent: '#880E4F',
                        surface: '#FFF8FA',
                        dark: '#263238',
                        'dark-bg': '#121212',
                        'dark-card': '#1E1E1E'
                    },
                    fontFamily: { sans: ['Outfit', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { transition: background-color 0.5s ease; scroll-behavior: smooth; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FCE4EC; }
        .dark ::-webkit-scrollbar-track { background: #1E1E1E; }
        ::-webkit-scrollbar-thumb { background: #C2185B; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #880E4F; }

        .glass-card { 
            background-color: white;
            border-radius: 2.5rem;
            border: 1px solid rgba(252, 228, 236, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
            transition: all 0.5s ease;
        }
        .dark .glass-card {
            background-color: #1E1E1E;
            border-color: #2D2D2D;
            box-shadow: none;
        }
    </style>
</head>
<body class="font-sans text-dark dark:text-white antialiased bg-surface dark:bg-dark-bg min-h-screen">
    
    <!-- Sidebar -->
    <aside class="w-[280px] h-screen fixed left-0 top-0 z-[60] bg-pink-50 dark:bg-dark-card border-r border-pink-100 dark:border-gray-800 p-8 flex flex-col transition-all duration-500">
        <div class="mb-12 flex items-center gap-4">
            <div class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-primary/30">M</div>
            <div>
                <h1 class="text-2xl font-black text-primary dark:text-white transition-colors">Mi Tendencia</h1>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Atelier de Logística</p>
            </div>
        </div>

        <nav class="flex-1 space-y-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-semibold transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-primary text-white shadow-xl shadow-primary/30' : 'text-gray-500 hover:bg-primary/5 hover:text-primary hover:translate-x-2' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                Panel Principal
            </a>
            <a href="{{ route('clients.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-semibold transition-all duration-300 {{ request()->routeIs('clients.*') ? 'bg-primary text-white shadow-xl shadow-primary/30' : 'text-gray-500 hover:bg-primary/5 hover:text-primary hover:translate-x-2' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                Clientes
            </a>
            <a href="{{ route('packages.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-semibold transition-all duration-300 {{ request()->routeIs('packages.*') ? 'bg-primary text-white shadow-xl shadow-primary/30' : 'text-gray-500 hover:bg-primary/5 hover:text-primary hover:translate-x-2' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                Ventas
            </a>
            <a href="{{ route('finances') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-semibold transition-all duration-300 {{ request()->routeIs('finances') ? 'bg-primary text-white shadow-xl shadow-primary/30' : 'text-gray-500 hover:bg-primary/5 hover:text-primary hover:translate-x-2' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                Finanzas
            </a>
        </nav>

        <div class="mt-auto space-y-6">
            <button class="w-full bg-primary text-white py-4 rounded-[1.5rem] font-bold shadow-xl hover:scale-105 transition-all shadow-primary/20">
                Nueva Venta
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-[280px] p-6 lg:p-10 transition-all duration-500">
        <!-- Top Nav Elegant -->
        <header class="sticky top-4 z-50 bg-white/90 dark:bg-dark-card/90 backdrop-blur-2xl rounded-[2.5rem] border border-white dark:border-gray-700 px-10 py-5 mb-10 flex justify-between items-center transition-all duration-500 shadow-2xl shadow-pink-900/10 ring-1 ring-black/5 dark:ring-white/5" x-data="{ notificationsOpen: false, profileOpen: false }">
            <div class="flex items-center gap-12">
                <div class="relative flex items-center bg-pink-50 dark:bg-dark-bg/50 rounded-2xl px-6 py-3 w-[400px] transition-all duration-300 border border-transparent focus-within:bg-white dark:focus-within:bg-dark-bg focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" placeholder="Buscar datos, clientes..." class="bg-transparent border-none outline-none w-full ml-4 text-sm font-medium text-dark dark:text-white placeholder-gray-400">
                    <div class="bg-primary/10 p-2 rounded-xl text-primary ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-4 relative">
                <!-- Theme Toggle (Sun/Moon) -->
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="w-12 h-12 flex items-center justify-center rounded-xl hover:bg-pink-50 dark:hover:bg-primary/10 transition-all text-gray-400 hover:text-primary">
                    <template x-if="!darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </template>
                    <template x-if="darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </template>
                </button>

                <!-- Notifications Bell -->
                <div class="relative">
                    <button @click="notificationsOpen = !notificationsOpen" class="w-12 h-12 flex items-center justify-center rounded-xl hover:bg-pink-50 dark:hover:bg-primary/10 transition-colors relative group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-primary rounded-full border-2 border-white dark:border-dark-card animate-pulse"></div>
                    </button>

                    <!-- Dropdown Notificaciones -->
                    <div x-show="notificationsOpen" @click.away="notificationsOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="absolute top-16 right-0 w-96 bg-white dark:bg-dark-card rounded-[2.5rem] p-6 z-[100] shadow-2xl border border-pink-50 dark:border-gray-800" x-cloak>
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-extrabold text-xl dark:text-white">Notificaciones</h3>
                            <span class="text-[10px] font-bold text-primary bg-pink-50 px-3 py-1 rounded-full uppercase">3 Nuevas</span>
                        </div>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4 p-3 hover:bg-pink-50 dark:hover:bg-primary/5 rounded-2xl transition-colors cursor-pointer">
                                <div class="w-10 h-10 bg-green-50 text-green-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold dark:text-white">Pago verificado</p>
                                    <p class="text-[10px] text-gray-400">Mariana P. completó su pago de $1,240.00</p>
                                    <p class="text-[9px] text-gray-300 mt-1 uppercase font-bold">hace 5 minutos</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 p-3 hover:bg-pink-50 dark:hover:bg-primary/5 rounded-2xl transition-colors cursor-pointer">
                                <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold dark:text-white">Factura Vencida</p>
                                    <p class="text-[10px] text-gray-400">Trend Boutique tiene facturas pendientes.</p>
                                    <p class="text-[9px] text-gray-300 mt-1 uppercase font-bold">hace 1 hora</p>
                                </div>
                            </div>
                        </div>
                        <button class="w-full mt-8 py-4 text-xs font-bold text-gray-400 hover:text-primary transition-colors border-t border-gray-50 dark:border-gray-800">Ver todas</button>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button @click="profileOpen = !profileOpen" class="flex items-center gap-4 hover:bg-pink-50 dark:hover:bg-primary/10 p-1.5 pr-4 rounded-2xl transition-all group">
                        <div class="w-10 h-10 rounded-xl border-2 border-primary p-0.5 overflow-hidden">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full rounded-lg object-cover">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=C2185B&color=fff" class="w-full h-full rounded-lg">
                            @endif
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-bold text-dark dark:text-white group-hover:text-primary transition-colors">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Admin</p>
                        </div>
                    </button>

                    <div x-show="profileOpen" @click.away="profileOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="absolute top-16 right-0 w-56 bg-white dark:bg-dark-card rounded-[2rem] p-4 z-[100] shadow-2xl border border-pink-50 dark:border-gray-800" x-cloak>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-500 hover:bg-pink-50 dark:hover:bg-primary/10 hover:text-primary transition-all mb-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Mi Perfil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-8 p-6 bg-green-100 text-green-700 rounded-3xl font-bold">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const CountUp = window.countUp ? window.countUp.CountUp : null;
            if (CountUp) {
                const options = { decimalPlaces: 2, duration: 2, useEasing: true };
                document.querySelectorAll('.animate-number').forEach(el => {
                    const value = parseFloat(el.innerText.replace(/[$,]/g, '')) || 0;
                    const demo = new CountUp(el, value, options);
                    if (!demo.error) {
                        el.innerText = '0';
                        demo.start();
                    }
                });
            }
        });
    </script>
</body>
</html>
