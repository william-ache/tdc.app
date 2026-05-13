@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
<div class="mb-12">
    <h1 class="text-5xl font-extrabold text-dark dark:text-white tracking-tight mb-2 transition-colors">Bienvenida de nuevo, {{ Auth::user()->name }}</h1>
    <p class="text-lg text-gray-500 dark:text-gray-400 font-medium transition-colors">Tu cobranza financiera está rindiendo un <span class="text-primary font-bold">12% más eficiente</span> este mes.</p>
</div>

<!-- Grid de Estadísticas Superiores -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <!-- Stat 1 -->
    <div class="glass-card p-8 flex flex-col justify-between h-48 hover:scale-[1.02] transition-transform">
        <div class="flex justify-between items-start">
            <div class="w-12 h-12 bg-pink-50 dark:bg-primary/10 rounded-xl flex items-center justify-center text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <span class="text-[10px] font-bold text-primary bg-pink-50 dark:bg-primary/20 px-3 py-1 rounded-full">+18%</span>
        </div>
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Total Ventas</p>
            <p class="text-3xl font-extrabold text-dark dark:text-white transition-colors">$<span class="animate-number">12450.00</span></p>
        </div>
    </div>

    <!-- Stat 2 -->
    <div class="glass-card p-8 flex flex-col justify-between h-48 hover:scale-[1.02] transition-transform">
        <div class="flex justify-between items-start">
            <div class="w-12 h-12 bg-orange-50 dark:bg-orange-500/10 rounded-xl flex items-center justify-center text-orange-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-[10px] font-bold text-orange-500 bg-orange-50 dark:bg-orange-500/20 px-3 py-1 rounded-full">Alta Prioridad</span>
        </div>
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Cobranzas Pendientes</p>
            <p class="text-3xl font-extrabold text-dark dark:text-white transition-colors">$<span class="animate-number">4120.00</span></p>
        </div>
    </div>

    <!-- Stat 3 (Highlighted) -->
    <div class="bg-primary rounded-[2.5rem] p-8 flex flex-col justify-between h-48 shadow-xl shadow-primary/20 hover:scale-[1.02] transition-transform">
        <div class="flex justify-between items-start">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="text-white">
            <p class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-1">Pagos Recibidos</p>
            <p class="text-3xl font-extrabold">$<span class="animate-number text-white">8330.00</span></p>
        </div>
    </div>

    <!-- Stat 4 -->
    <div class="glass-card p-8 flex flex-col justify-between h-48 hover:scale-[1.02] transition-transform">
        <div class="flex justify-between items-start">
            <div class="w-12 h-12 bg-gray-50 dark:bg-gray-800 rounded-xl flex items-center justify-center text-gray-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Deudas Totales</p>
            <p class="text-3xl font-extrabold text-dark dark:text-white transition-colors">$<span class="animate-number">1200.00</span></p>
        </div>
    </div>
</div>

<div class="grid grid-cols-12 gap-10">
    <!-- Performance Chart Section -->
    <div class="col-span-12 lg:col-span-8 space-y-10">
        <div class="glass-card p-10">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h3 class="text-2xl font-bold text-dark dark:text-white transition-colors">Rendimiento Semanal</h3>
                    <p class="text-sm text-gray-400">Tendencias de ventas de los últimos 7 días</p>
                </div>
                <span class="text-xs font-bold text-primary bg-pink-50 dark:bg-primary/10 px-4 py-2 rounded-xl">Esta Semana</span>
            </div>

            <!-- Chart.js Canvas -->
            <div class="h-64 relative">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
            <div class="bg-[#5C4DB1] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-xl group">
                <div class="relative z-10">
                    <h4 class="text-2xl font-extrabold mb-4 group-hover:translate-x-2 transition-transform">Impulsa tus Cobros</h4>
                    <p class="text-sm opacity-80 mb-8 max-w-[200px]">Automatiza tus recordatorios y cobra 3 veces más rápido.</p>
                    <button class="bg-white text-[#5C4DB1] px-6 py-3 rounded-xl font-bold text-sm hover:scale-110 transition-transform">Probar Automatización</button>
                </div>
                <svg class="absolute right-0 bottom-0 opacity-10 w-40 h-40 group-hover:scale-125 transition-transform" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M13 2L3 14h9v8l10-12h-9l1-8z"/>
                </svg>
            </div>
            <div class="glass-card p-10 flex items-center justify-between hover:bg-pink-50/50 dark:hover:bg-primary/5 transition-colors">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Mejor Cliente</p>
                    <p class="text-xl font-extrabold text-dark dark:text-white transition-colors mb-1">Fashion Hub S.A.</p>
                    <p class="text-2xl font-extrabold text-primary">$<span class="animate-number">4200.00</span></p>
                </div>
                <div class="w-16 h-16 rounded-2xl overflow-hidden shadow-lg border-2 border-white dark:border-gray-700">
                    <img src="https://ui-avatars.com/api/?name=Fashion+Hub&background=E91E63&color=fff" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="col-span-12 lg:col-span-4 space-y-10">
        <div class="glass-card p-10">
            <div class="flex justify-between items-center mb-10">
                <h3 class="text-xl font-bold text-dark dark:text-white transition-colors">Actividad Reciente</h3>
                <button class="text-primary font-bold text-xs hover:underline">Ver Todo</button>
            </div>

            <div class="space-y-8">
                <!-- Activity 1 -->
                <div class="flex items-start gap-4 group cursor-pointer">
                    <div class="w-10 h-10 bg-pink-50 dark:bg-primary/10 rounded-xl flex items-center justify-center text-primary flex-shrink-0 group-hover:bg-primary group-hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex justify-between items-center w-full mb-1">
                            <p class="text-sm font-bold text-dark dark:text-white transition-colors">Pago Recibido</p>
                            <span class="text-[10px] text-gray-400">hace 2m</span>
                        </div>
                        <p class="text-[10px] text-gray-400">Mariana P. pagó $450.00 por orden #9821</p>
                    </div>
                </div>

                <!-- Activity 2 -->
                <div class="flex items-start gap-4 group cursor-pointer">
                    <div class="w-10 h-10 bg-blue-50 dark:bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500 flex-shrink-0 group-hover:bg-blue-500 group-hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex justify-between items-center w-full mb-1">
                            <p class="text-sm font-bold text-dark dark:text-white transition-colors">Nuevo Cliente</p>
                            <span class="text-[10px] text-gray-400">hace 1h</span>
                        </div>
                        <p class="text-[10px] text-gray-400">Trend Boutique se unió como cliente Premium</p>
                    </div>
                </div>

                <!-- Activity 3 -->
                <div class="flex items-start gap-4 group cursor-pointer">
                    <div class="w-10 h-10 bg-orange-50 dark:bg-orange-500/10 rounded-xl flex items-center justify-center text-orange-500 flex-shrink-0 group-hover:bg-orange-500 group-hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex justify-between items-center w-full mb-1">
                            <p class="text-sm font-bold text-dark dark:text-white transition-colors">Pago Atrasado</p>
                            <span class="text-[10px] text-gray-400">hace 3h</span>
                        </div>
                        <p class="text-[10px] text-gray-400">Factura #7712 de Julian R. tiene 3 días de retraso</p>
                    </div>
                </div>
            </div>

            <div class="mt-12 bg-pink-50/50 dark:bg-primary/5 rounded-3xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-6 text-center">Acciones Rápidas</p>
                <div class="flex justify-between px-2">
                    <button class="flex flex-col items-center gap-2 group">
                        <div class="w-12 h-12 bg-white dark:bg-dark-bg rounded-xl shadow-sm flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold text-gray-400">Correo</span>
                    </button>
                    <button class="flex flex-col items-center gap-2 group">
                        <div class="w-12 h-12 bg-white dark:bg-dark-bg rounded-xl shadow-sm flex items-center justify-center text-green-500 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold text-gray-400">WhatsApp</span>
                    </button>
                    <button class="flex flex-col items-center gap-2 group">
                        <div class="w-12 h-12 bg-white dark:bg-dark-bg rounded-xl shadow-sm flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold text-gray-400">Llamada</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Gráfico Funcional (Chart.js) ---
        const canvas = document.getElementById('weeklyChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['LUN', 'MAR', 'MIÉ', 'JUE', 'VIE', 'SÁB', 'DOM'],
                    datasets: [{
                        label: 'Ventas',
                        data: [35, 55, 85, 45, 52, 28, 22],
                        backgroundColor: function(context) {
                            const index = context.dataIndex;
                            return index === 2 ? '#C2185B' : '#FCE4EC';
                        },
                        borderRadius: 20,
                        borderSkipped: false,
                        hoverBackgroundColor: '#E91E63',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { display: false, grid: { display: false } },
                        x: { 
                            grid: { display: false },
                            ticks: { font: { family: 'Outfit', weight: 'bold', size: 10 }, color: '#9CA3AF' }
                        }
                    },
                    animation: { duration: 2000, easing: 'easeOutQuart' }
                }
            });
        }
    });
</script>
@endpush
@endsection
