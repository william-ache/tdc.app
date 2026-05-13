@extends('layouts.app')

@section('title', 'Finanzas')

@section('content')
<div class="grid grid-cols-12 gap-10 mb-12">
    <!-- Card Principal de Ventas -->
    <div class="col-span-12 lg:col-span-8">
        <div class="bg-gradient-to-br from-[#E91E63] to-[#C2185B] rounded-[3rem] p-12 text-white shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-xs font-bold uppercase tracking-[0.2em] opacity-80 mb-4">Ventas Totales del Mes</p>
                <h2 class="text-7xl font-extrabold mb-8 tracking-tighter">$<span class="animate-number">42850.00</span></h2>
                <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-md px-6 py-2 rounded-full text-sm font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    +12% vs mes anterior
                </div>
            </div>
            <!-- Decoración abstracta -->
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>
    </div>

    <!-- Card Meta de Ventas -->
    <div class="col-span-12 lg:col-span-4">
        <div class="glass-card p-10 h-full flex flex-col items-center justify-center text-center">
            <div class="relative w-32 h-32 mb-6">
                <svg class="w-full h-full" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="#F8EDF1" stroke-width="10" class="dark:stroke-gray-800" />
                    <circle cx="50" cy="50" r="45" fill="none" stroke="#C2185B" stroke-width="10" stroke-dasharray="212" stroke-dashoffset="53" stroke-linecap="round" class="transform -rotate-90 origin-center" />
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <p class="text-2xl font-extrabold text-dark dark:text-white"><span class="animate-number">75</span>%</p>
                </div>
            </div>
            <h3 class="text-xl font-extrabold text-dark dark:text-white mb-2">Meta de Ventas</h3>
            <p class="text-xs font-bold text-gray-400">Faltan $<span class="animate-number">14150.00</span> para el objetivo</p>
        </div>
    </div>
</div>

<!-- Filtros y Lista -->
<div class="flex justify-between items-center mb-10">
    <div class="flex bg-white dark:bg-dark-card rounded-2xl p-1 shadow-sm border dark:border-gray-800 transition-colors">
        <button class="px-8 py-3 rounded-xl font-bold text-sm bg-pink-50 dark:bg-primary text-primary dark:text-white transition-all">Hoy</button>
        <button class="px-8 py-3 rounded-xl font-bold text-sm text-gray-400 hover:text-primary transition-colors">Semana</button>
        <button class="px-8 py-3 rounded-xl font-bold text-sm text-gray-400 hover:text-primary transition-colors">Mes</button>
    </div>
    
    <button class="flex items-center gap-3 px-8 py-4 bg-white dark:bg-dark-card rounded-2xl shadow-sm text-dark dark:text-white font-bold text-sm border border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-primary/5 transition-all">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
        Filtros Avanzados
    </button>
</div>

<div class="space-y-6">
    <!-- Encabezados de Lista -->
    <div class="grid grid-cols-12 px-10 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
        <div class="col-span-4">Cliente</div>
        <div class="col-span-3 text-center">Fecha</div>
        <div class="col-span-2 text-center">Estado</div>
        <div class="col-span-3 text-right">Monto</div>
    </div>

    <!-- Lista de items -->
    <div class="bg-white dark:bg-dark-card rounded-[2.5rem] p-8 shadow-sm hover:shadow-md dark:border dark:border-gray-800 transition-all grid grid-cols-12 items-center px-10">
        <div class="col-span-4 flex items-center gap-6">
            <div class="w-14 h-14 bg-blue-50 dark:bg-blue-500/10 rounded-full flex items-center justify-center text-blue-600 font-extrabold text-sm">MA</div>
            <div>
                <p class="text-lg font-extrabold text-dark dark:text-white">Mariana Arriaga</p>
                <p class="text-xs font-bold text-gray-400">#TRX-9821</p>
            </div>
        </div>
        <div class="col-span-3 text-center text-sm font-bold text-gray-500">12 Oct, 2023</div>
        <div class="col-span-2 text-center">
            <span class="px-6 py-2 bg-green-50 dark:bg-green-500/10 text-green-600 text-[10px] font-bold uppercase rounded-full tracking-widest">Completado</span>
        </div>
        <div class="col-span-3 text-right text-2xl font-extrabold text-dark dark:text-white">$1,240.00</div>
    </div>

    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm hover:shadow-md transition-shadow grid grid-cols-12 items-center px-10">
        <div class="col-span-4 flex items-center gap-6">
            <div class="w-14 h-14 bg-pink-50 rounded-full flex items-center justify-center text-primary font-extrabold text-sm">RG</div>
            <div>
                <p class="text-lg font-extrabold text-dark">Roberto Gómez</p>
                <p class="text-xs font-bold text-gray-400">#TRX-9818</p>
            </div>
        </div>
        <div class="col-span-3 text-center text-sm font-bold text-gray-500">11 Oct, 2023</div>
        <div class="col-span-2 text-center">
            <span class="px-6 py-2 bg-pink-50 text-primary text-[10px] font-bold uppercase rounded-full tracking-widest">Pendiente</span>
        </div>
        <div class="col-span-3 text-right text-2xl font-extrabold text-dark">$850.50</div>
    </div>
</div>

<!-- Sección Inferior Finanzas -->
<div class="grid grid-cols-12 gap-10 mt-12">
    <!-- Mejor Cliente -->
    <div class="col-span-12 lg:col-span-6">
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm flex items-center gap-8 border border-gray-50">
            <div class="flex-1">
                <h3 class="text-xl font-extrabold text-dark mb-6">Mejor Cliente</h3>
                <div class="flex items-center gap-6">
                    <img src="https://ui-avatars.com/api/?name=Mariana+Arriaga&background=E91E63&color=fff" class="w-20 h-20 rounded-2xl shadow-lg">
                    <div>
                        <p class="text-xl font-extrabold text-dark">Mariana Arriaga</p>
                        <p class="text-sm font-bold text-gray-400 mb-2">14 Compras este mes</p>
                        <p class="text-lg font-extrabold text-primary">Total: $<span class="animate-number">12450.00</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cobros Pendientes (Púrpura) -->
    <div class="col-span-12 lg:col-span-3">
        <div class="bg-[#5C4DB1] rounded-[2.5rem] p-10 text-white shadow-xl h-full flex flex-col justify-between">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-80 mb-2">Cobros Pendientes</p>
                <h3 class="text-4xl font-extrabold">$<span class="animate-number text-white">5240.00</span></h3>
            </div>
        </div>
    </div>

    <!-- Proyección Mes (Rosa) -->
    <div class="col-span-12 lg:col-span-3">
        <div class="bg-[#F06292] rounded-[2.5rem] p-10 text-white shadow-xl h-full flex flex-col justify-between">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-80 mb-2">Proyección Mes</p>
                <h3 class="text-4xl font-extrabold">$<span class="animate-number text-white">58000.00</span></h3>
            </div>
        </div>
    </div>
</div>
@endsection
