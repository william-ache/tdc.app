<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wydex | Acceso</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#E91E63', dark: '#263238' },
                    fontFamily: { sans: ['Outfit', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            height: 100vh; width: 100vw;
            overflow: hidden;
            background: #ffffff;
            position: relative;
        }
        .shape { position: absolute; z-index: 0; opacity: 0.12; filter: blur(1px); animation: float 10s infinite alternate ease-in-out; }
        .circle { border-radius: 50%; background: #E91E63; }
        .square { background: #F8BBD0; transform: rotate(45deg); }
        
        @keyframes float {
            from { transform: translate(0, 0) rotate(0deg); }
            to { transform: translate(40px, 40px) rotate(20deg); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 40px 100px -20px rgba(233, 30, 99, 0.15);
        }

        .reveal { animation: revealEffect 1s ease-out forwards; opacity: 0; }
        @keyframes revealEffect { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body class="font-sans text-dark flex flex-col h-screen antialiased">
    <!-- Figuras Decorativas -->
    <div class="shape circle w-72 h-72 top-[-10%] left-[5%]"></div>
    <div class="shape square w-56 h-56 bottom-[5%] right-[10%] opacity-20"></div>
    <div class="shape circle w-40 h-40 top-[35%] right-[15%] bg-primary opacity-10"></div>
    <div class="shape square w-32 h-32 bottom-[35%] left-[8%] opacity-10"></div>
    <div class="shape circle w-24 h-24 top-[15%] right-[35%] opacity-10"></div>
    <div class="shape square w-20 h-20 top-[65%] left-[45%] opacity-5"></div>
    <div class="shape circle w-48 h-48 bottom-[15%] left-[30%] opacity-5"></div>
    <div class="shape square w-28 h-28 top-[20%] left-[40%] opacity-5 rotate-12"></div>
    <div class="shape circle w-16 h-16 top-[80%] right-[25%] bg-primary opacity-10"></div>
    <div class="shape square w-12 h-12 bottom-[10%] left-[50%] opacity-5"></div>
    <div class="shape circle w-64 h-64 top-[50%] left-[-5%] opacity-[0.03]"></div>

    <header class="w-full flex justify-center p-12 shrink-0 relative z-20">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/logo.svg') }}" alt="Wydex Logo" class="h-20 md:h-24 drop-shadow-xl hover:scale-105 transition-all duration-300">
        </a>
    </header>

    <main class="flex-1 flex items-center justify-center px-6 -mt-16 relative z-10">
        <div class="glass-card rounded-[4rem] pt-12 pb-8 px-10 md:pt-14 md:pb-10 md:px-14 max-w-md w-full reveal">
            <div class="text-center mb-10">
                <h2 class="font-serif text-primary italic text-2xl mb-2">Elegancia en el acceso</h2>
                <h1 class="text-5xl font-extrabold text-dark mb-3 tracking-tight leading-tight">¡Bienvenida!</h1>
                <p class="text-gray-600 font-medium text-lg">Ingresa a tu panel logístico</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="block text-sm font-bold uppercase tracking-[0.2em] text-gray-500 ml-4">Usuario</label>
                    <input type="email" name="email" value="admin@tdc.app" placeholder="nombre@ejemplo.com" 
                           class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all duration-300 text-lg" required>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-bold uppercase tracking-[0.2em] text-gray-500 ml-4">Contraseña</label>
                    <input type="password" name="password" value="tendencia2026" placeholder="••••••••" 
                           class="w-full px-8 py-5 rounded-[1.5rem] bg-white border-2 border-transparent focus:border-primary shadow-inner outline-none transition-all duration-300 text-lg" required>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-5 rounded-[1.5rem] text-2xl font-bold shadow-2xl hover:scale-105 transition-all duration-300 transform active:scale-95 mt-4">
                    Ingresar
                </button>
            </form>
        </div>
    </main>
</body>
</html>
