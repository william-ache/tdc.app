@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-12">
        <h1 class="text-5xl font-extrabold text-dark dark:text-white tracking-tight mb-4 transition-colors">Configuración de Perfil</h1>
        <p class="text-lg text-gray-500 dark:text-gray-400 font-medium transition-colors">Personaliza tu identidad en la plataforma Mi Tendencia.</p>
    </div>

    <div class="glass-card p-12 relative overflow-hidden">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-10 relative z-10">
            @csrf
            @method('PATCH')

            <div class="flex flex-col md:flex-row items-center gap-12 mb-12 pb-12 border-b border-pink-50 dark:border-gray-800">
                <div class="relative group">
                    <div class="w-40 h-40 rounded-[2.5rem] border-4 border-primary p-1 overflow-hidden transition-transform group-hover:scale-105">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" id="avatarPreview" class="w-full h-full object-cover rounded-[2rem]">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=C2185B&color=fff&size=200" id="avatarPreview" class="w-full h-full object-cover rounded-[2rem]">
                        @endif
                    </div>
                    <label for="avatar" class="absolute -bottom-4 -right-4 bg-primary text-white p-4 rounded-2xl shadow-xl cursor-pointer hover:scale-110 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </label>
                    <input type="file" name="avatar" id="avatar" class="hidden" onchange="previewImage(event)">
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-dark dark:text-white mb-2">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-400 font-bold uppercase tracking-widest mb-4">Administrador Principal</p>
                    <p class="text-xs text-gray-400 max-w-sm">Sube una foto cuadrada (JPG o PNG) de máximo 2MB. Recomendamos una foto de alta calidad para tu perfil.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-4">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 ml-4">Nombre Completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full pl-16 pr-8 py-5 rounded-[1.5rem] bg-pink-50/50 dark:bg-dark-bg/50 border-2 border-transparent focus:border-primary focus:bg-white dark:focus:bg-dark-bg outline-none transition-all text-lg font-bold dark:text-white shadow-inner">
                    </div>
                    @error('name') <p class="text-red-500 text-xs font-bold mt-2 ml-4">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-4">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 ml-4">Correo Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <input type="email" value="{{ $user->email }}" disabled class="w-full pl-16 pr-8 py-5 rounded-[1.5rem] bg-gray-100 dark:bg-dark-bg/30 border-2 border-transparent outline-none text-lg font-bold text-gray-400 cursor-not-allowed opacity-60 shadow-inner">
                    </div>
                    <p class="text-[10px] text-gray-400 italic mt-2 ml-4">El correo electrónico no puede ser modificado por seguridad.</p>
                </div>
            </div>

            <div class="pt-10 flex flex-col md:flex-row gap-6">
                <button type="submit" class="flex-1 bg-primary text-white py-6 rounded-[1.8rem] font-bold text-xl shadow-xl shadow-primary/30 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-4 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    Guardar Cambios
                </button>
                <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-100 dark:bg-dark-bg/50 text-gray-500 py-6 rounded-[1.8rem] font-bold text-xl hover:bg-gray-200 dark:hover:bg-dark-bg transition-all flex items-center justify-center">
                    Cancelar
                </a>
            </div>
        </form>

        <!-- Decoración Abstracta -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-primary/5 rounded-full blur-3xl"></div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('avatarPreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
