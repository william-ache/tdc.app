@extends('layouts.app')

@section('title', 'Gestión de Entregas')

@section('content')
<div class="flex justify-between items-center mb-12">
    <div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-primary font-bold mb-4 hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver al Dashboard
        </a>
        <h1 class="font-serif text-5xl mb-2">Entregas</h1>
        <p class="text-xl text-gray-600">Monitorea y gestiona todos tus envíos.</p>
    </div>
    <button onclick="openModal('createModal')" class="bg-primary text-white px-10 py-5 rounded-[2rem] text-xl font-bold shadow-2xl hover:scale-105 transition-all duration-300">
        + Nueva Entrega
    </button>
</div>

<div class="glass-card rounded-[3rem] overflow-hidden shadow-xl">
    <table class="w-full text-left">
        <thead class="bg-white/50 border-b-2 border-pink-100">
            <tr>
                <th class="px-10 py-6 text-xl font-bold">Guía / Tracking</th>
                <th class="px-10 py-6 text-xl font-bold">Cliente</th>
                <th class="px-10 py-6 text-xl font-bold">Estado</th>
                <th class="px-10 py-6 text-xl font-bold text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-pink-50">
            @forelse($packages as $package)
            <tr class="hover:bg-white/30 transition-colors">
                <td class="px-10 py-6">
                    <span class="text-lg font-bold text-primary">{{ $package->tracking_number }}</span>
                    <p class="text-sm text-gray-500">{{ $package->description ?? 'Sin descripción' }}</p>
                </td>
                <td class="px-10 py-6 text-lg font-medium">{{ $package->client->name }}</td>
                <td class="px-10 py-6">
                    @php
                        $statusColors = [
                            'recibido' => 'bg-blue-100 text-blue-600',
                            'en tránsito' => 'bg-orange-100 text-orange-600',
                            'entregado' => 'bg-green-100 text-green-600',
                        ];
                    @endphp
                    <span class="px-6 py-2 rounded-full text-sm font-bold uppercase tracking-widest {{ $statusColors[$package->status] }}">
                        {{ $package->status }}
                    </span>
                </td>
                <td class="px-10 py-6 text-center">
                    <div class="flex justify-center gap-4">
                        <button onclick="editPackage({{ $package }})" class="p-3 bg-blue-100 text-blue-600 rounded-2xl hover:bg-blue-200 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <form action="{{ route('packages.destroy', $package) }}" method="POST" onsubmit="return confirm('¿Estás segura de eliminar esta entrega?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-3 bg-red-100 text-red-600 rounded-2xl hover:bg-red-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-10 py-20 text-center text-2xl text-gray-400 font-medium">No hay entregas registradas aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Crear -->
<div id="createModal" class="modal fixed inset-0 z-[100] flex items-center justify-center p-6 hidden">
    <div class="absolute inset-0 bg-dark/40 backdrop-blur-sm" onclick="closeModal('createModal')"></div>
    <div class="glass-card relative w-full max-w-2xl rounded-[3rem] p-12 shadow-2xl">
        <h2 class="font-serif text-4xl mb-8">Nueva Entrega</h2>
        <form action="{{ route('packages.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Guía / Tracking</label>
                    <input type="text" name="tracking_number" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Cliente</label>
                    <select name="client_id" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg appearance-none">
                        <option value="">Seleccionar...</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Estado Inicial</label>
                <select name="status" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg appearance-none">
                    <option value="recibido">Recibido</option>
                    <option value="en tránsito">En Tránsito</option>
                    <option value="entregado">Entregado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Descripción del contenido</label>
                <textarea name="description" rows="2" class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg"></textarea>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal('createModal')" class="flex-1 py-5 rounded-[1.5rem] font-bold text-xl border-2 border-gray-200 hover:bg-gray-50 transition-all">Cancelar</button>
                <button type="submit" class="flex-1 bg-primary text-white py-5 rounded-[1.5rem] font-bold text-xl shadow-xl hover:scale-105 transition-all">Registrar Entrega</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar -->
<div id="editModal" class="modal fixed inset-0 z-[100] flex items-center justify-center p-6 hidden">
    <div class="absolute inset-0 bg-dark/40 backdrop-blur-sm" onclick="closeModal('editModal')"></div>
    <div class="glass-card relative w-full max-w-2xl rounded-[3rem] p-12 shadow-2xl">
        <h2 class="font-serif text-4xl mb-8">Actualizar Entrega</h2>
        <form id="editForm" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Guía / Tracking</label>
                    <input type="text" name="tracking_number" id="edit_tracking" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Cliente</label>
                    <select name="client_id" id="edit_client_id" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg appearance-none">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Estado</label>
                <select name="status" id="edit_status" required class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg appearance-none">
                    <option value="recibido">Recibido</option>
                    <option value="en tránsito">En Tránsito</option>
                    <option value="entregado">Entregado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold uppercase tracking-widest text-gray-500 mb-2 ml-4">Descripción</label>
                <textarea name="description" id="edit_description" rows="2" class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all text-lg"></textarea>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal('editModal')" class="flex-1 py-5 rounded-[1.5rem] font-bold text-xl border-2 border-gray-200 hover:bg-gray-50 transition-all">Cancelar</button>
                <button type="submit" class="flex-1 bg-primary text-white py-5 rounded-[1.5rem] font-bold text-xl shadow-xl hover:scale-105 transition-all">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function editPackage(package) {
        document.getElementById('editForm').action = `/packages/${package.id}`;
        document.getElementById('edit_tracking').value = package.tracking_number;
        document.getElementById('edit_client_id').value = package.client_id;
        document.getElementById('edit_status').value = package.status;
        document.getElementById('edit_description').value = package.description || '';
        openModal('editModal');
    }
</script>
@endpush
