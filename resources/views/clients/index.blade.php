@extends('layouts.app')

@section('title', 'Cartera de Clientes')

@section('content')
<div class="flex justify-between items-start mb-12">
    <div>
        <h1 class="text-6xl font-extrabold text-dark dark:text-white tracking-tight mb-4 transition-colors">Cartera de Clientes</h1>
        <p class="text-xl text-gray-500 dark:text-gray-400 max-w-2xl transition-colors">Gestiona tu red de contactos y monitorea el estado financiero de cada cuenta en tiempo real.</p>
    </div>
    <button onclick="openModal('createModal')" class="bg-primary text-white px-10 py-5 rounded-[2rem] text-xl font-bold shadow-2xl hover:scale-105 transition-all duration-300 flex items-center gap-4 shadow-primary/30">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
        </svg>
        Agregar Cliente
    </button>
</div>

<div class="grid grid-cols-12 gap-8 mb-12">
    <!-- Stat 1 -->
    <div class="col-span-12 md:col-span-4">
        <div class="glass-card p-10 border-l-8 border-primary">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Total Clientes</p>
            <h2 class="text-5xl font-extrabold text-dark dark:text-white mb-4"><span class="animate-number">{{ $clients->count() }}</span></h2>
            <p class="text-sm font-bold text-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                +12% este mes
            </p>
        </div>
    </div>
    <!-- Stat 2 -->
    <div class="col-span-12 md:col-span-4">
        <div class="glass-card p-10 border-l-8 border-indigo-500">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Cartera Saludable</p>
            <h2 class="text-5xl font-extrabold text-dark dark:text-white mb-6"><span class="animate-number">82</span>%</h2>
            <div class="w-full bg-gray-100 dark:bg-gray-800 h-3 rounded-full overflow-hidden">
                <div class="bg-indigo-500 h-full w-[82%] rounded-full"></div>
            </div>
        </div>
    </div>
    <!-- Stat 3 -->
    <div class="col-span-12 md:col-span-4">
        <div class="glass-card p-10 border-l-8 border-red-500">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">En Mora Crítica</p>
            <h2 class="text-5xl font-extrabold text-dark dark:text-white mb-4">$<span class="animate-number">24500.00</span></h2>
            <p class="text-xs font-bold italic text-gray-400">Requiere acción inmediata</p>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="flex justify-between items-center mb-10">
    <div class="flex bg-white dark:bg-dark-card rounded-2xl p-1 shadow-sm border dark:border-gray-800 transition-colors">
        <button class="px-8 py-3 rounded-xl font-bold text-sm bg-pink-50 dark:bg-primary text-primary dark:text-white transition-all">Todos</button>
        <button class="px-8 py-3 rounded-xl font-bold text-sm text-gray-400 hover:text-primary transition-colors">Con Deuda</button>
        <button class="px-8 py-3 rounded-xl font-bold text-sm text-gray-400 hover:text-primary transition-colors">Al Día</button>
    </div>
</div>

<!-- Tabla Modernizada -->
<div class="bg-white dark:bg-dark-card rounded-[3rem] overflow-hidden shadow-xl border border-gray-50 dark:border-gray-800 transition-all">
    <table class="w-full text-left">
        <thead class="bg-gray-50/50 dark:bg-dark-bg/50 border-b border-gray-100 dark:border-gray-800">
            <tr class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
                <th class="px-10 py-8">Cliente</th>
                <th class="px-10 py-8">Identificación</th>
                <th class="px-10 py-8">Saldo Pendiente</th>
                <th class="px-10 py-8">Estado</th>
                <th class="px-10 py-8">Límite Crédito</th>
                <th class="px-10 py-8 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
            @forelse($clients as $client)
            <tr class="hover:bg-pink-50/30 dark:hover:bg-primary/5 transition-all group">
                <td class="px-10 py-8">
                    <div class="flex items-center gap-6">
                        @php
                            $initials = collect(explode(' ', $client->name))->map(fn($n) => $n[0])->take(2)->join('');
                            $colors = ['bg-pink-50 dark:bg-primary/10 text-primary', 'bg-blue-50 dark:bg-blue-500/10 text-blue-600', 'bg-purple-50 dark:bg-purple-500/10 text-purple-600', 'bg-orange-50 dark:bg-orange-500/10 text-orange-600'];
                            $colorClass = $colors[$loop->index % count($colors)];
                        @endphp
                        <div class="w-14 h-14 {{ $colorClass }} rounded-full flex items-center justify-center font-extrabold text-sm">{{ $initials }}</div>
                        <div>
                            <p class="text-lg font-extrabold text-dark dark:text-white transition-colors">{{ $client->name }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-10 py-8 text-sm font-bold text-gray-500">
                    ID-{{ 90000 + $client->id }}-X
                </td>
                <td class="px-10 py-8">
                    @php $hasDebt = $loop->index % 2 == 0; @endphp
                    <p class="text-xl font-extrabold {{ $hasDebt ? 'text-primary' : 'text-dark dark:text-white' }} transition-colors">
                        ${{ $hasDebt ? number_format(12450.00 / ($client->id + 1), 2) : '0.00' }}
                    </p>
                </td>
                <td class="px-10 py-8">
                    @if($hasDebt)
                        <span class="px-6 py-2 bg-pink-50 dark:bg-primary/10 text-primary text-[9px] font-extrabold uppercase rounded-full tracking-widest leading-none flex items-center justify-center w-24 text-center">Con Deuda</span>
                    @else
                        <span class="px-6 py-2 bg-blue-50 dark:bg-blue-500/10 text-blue-600 text-[9px] font-extrabold uppercase rounded-full tracking-widest leading-none flex items-center justify-center w-24 text-center">Al Día</span>
                    @endif
                </td>
                <td class="px-10 py-8 text-lg font-bold text-gray-600 dark:text-gray-400 transition-colors">
                    ${{ number_format(25000 + ($client->id * 5000), 0) }}
                </td>
                <td class="px-10 py-8 text-center">
                    <button class="text-gray-400 hover:text-primary transition-colors text-2xl font-bold">···</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-10 py-32 text-center text-2xl text-gray-300 font-bold italic">No hay clientes registrados aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <!-- Paginación -->
    <div class="px-10 py-8 bg-white dark:bg-dark-card border-t border-gray-50 dark:border-gray-800 flex justify-between items-center transition-colors">
        <p class="text-sm font-bold text-gray-400">
            Mostrando {{ $clients->count() }} de 1,284 clientes
        </p>
        <div class="flex items-center gap-2">
            <button class="px-4 py-2 text-sm font-bold text-gray-400 hover:text-primary transition-colors">Anterior</button>
            <button class="w-10 h-10 bg-primary text-white rounded-full font-bold text-sm flex items-center justify-center shadow-lg shadow-primary/20">1</button>
            <button class="w-10 h-10 hover:bg-pink-50 dark:hover:bg-primary/10 text-gray-400 hover:text-primary rounded-full font-bold text-sm flex items-center justify-center transition-all">2</button>
            <button class="w-10 h-10 hover:bg-pink-50 dark:hover:bg-primary/10 text-gray-400 hover:text-primary rounded-full font-bold text-sm flex items-center justify-center transition-all">3</button>
            <button class="px-4 py-2 text-sm font-bold text-primary hover:underline transition-colors">Siguiente</button>
        </div>
    </div>
</div>

<!-- Modal Crear -->
<div id="createModal" class="modal fixed inset-0 z-[100] flex items-center justify-center p-6 hidden">
    <div class="absolute inset-0 bg-dark/40 dark:bg-black/60 backdrop-blur-sm" onclick="closeModal('createModal')"></div>
    <div class="glass-card relative w-full max-w-2xl rounded-[3rem] p-12 shadow-2xl">
        <h2 class="text-4xl font-extrabold text-dark dark:text-white mb-10 transition-colors">Nuevo Cliente</h2>
        <form action="{{ route('clients.store') }}" method="POST" class="space-y-8">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 ml-4">Nombre de la Cuenta</label>
                <input type="text" name="name" required class="w-full px-8 py-5 rounded-[1.5rem] bg-pink-50/50 dark:bg-dark-bg/50 border-2 border-transparent focus:border-primary outline-none transition-all text-lg font-bold dark:text-white">
            </div>
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 ml-4">Identificación</label>
                    <input type="text" class="w-full px-8 py-5 rounded-[1.5rem] bg-pink-50/50 dark:bg-dark-bg/50 border-2 border-transparent focus:border-primary outline-none transition-all text-lg font-bold dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 ml-4">Límite de Crédito</label>
                    <input type="text" class="w-full px-8 py-5 rounded-[1.5rem] bg-pink-50/50 dark:bg-dark-bg/50 border-2 border-transparent focus:border-primary outline-none transition-all text-lg font-bold dark:text-white">
                </div>
            </div>
            <div class="flex gap-6 pt-6">
                <button type="button" onclick="closeModal('createModal')" class="flex-1 py-5 rounded-[1.5rem] font-bold text-xl text-gray-400 hover:bg-gray-50 dark:hover:bg-primary/5 transition-all">Cancelar</button>
                <button type="submit" class="flex-1 bg-primary text-white py-5 rounded-[1.5rem] font-bold text-xl shadow-xl shadow-primary/20 hover:scale-105 transition-all">Crear Cuenta</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endpush
@endsection
