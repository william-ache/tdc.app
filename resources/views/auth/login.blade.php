<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wydex | Acceso</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#E91E63', dark: '#263238', soft: '#FCE4EC' },
                    fontFamily: { sans: ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>

    <style>
        body { 
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-color: #FFFFFF;
            /* Mesh Gradient Animado */
            background-image: 
                radial-gradient(at 0% 0%, hsla(340, 100%, 95%, 1) 0px, transparent 50%),
                radial-gradient(at 50% 0%, hsla(340, 75%, 90%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, hsla(340, 100%, 95%, 1) 0px, transparent 50%),
                radial-gradient(at 0% 50%, hsla(340, 100%, 98%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 50%, hsla(340, 100%, 93%, 1) 0px, transparent 50%),
                radial-gradient(at 0% 100%, hsla(340, 75%, 90%, 1) 0px, transparent 50%),
                radial-gradient(at 50% 100%, hsla(340, 100%, 95%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(340, 100%, 98%, 1) 0px, transparent 50%);
            background-attachment: fixed;
            background-size: 200% 200%;
            animation: gradient-move 15s ease infinite;
        }

        @keyframes gradient-move {
            0% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 25px 50px -12px rgba(233, 30, 99, 0.1);
        }

        .input-elegant {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.5);
        }

        .input-elegant:focus {
            border-color: #E91E63;
            background: white;
            box-shadow: 0 0 15px rgba(233, 30, 99, 0.1);
            transform: translateY(-2px);
        }

        .fade-in { animation: fadeIn 0.6s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="font-sans text-dark flex items-center justify-center p-6 antialiased">

    <div class="max-w-md w-full fade-in">
        <!-- Logo -->
        <div class="flex justify-center mb-10">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo.svg') }}" alt="Wydex Logo" class="h-20 drop-shadow-xl hover:scale-110 transition-transform duration-300">
            </a>
        </div>

        <div class="glass-card rounded-[3rem] p-10 md:p-14">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-extrabold text-dark mb-3">¡Hola de nuevo!</h2>
                <p class="text-gray-600 font-medium">Accede a tu panel de gestión</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-500 ml-4 mb-1">Tu Correo</label>
                    <input type="email" name="email" placeholder="nombre@ejemplo.com" class="w-full px-7 py-4 rounded-2xl input-elegant outline-none" required>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-500 ml-4 mb-1">Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-7 py-4 rounded-2xl input-elegant outline-none" required>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl text-xl font-bold shadow-2xl hover:bg-secondary transition-all duration-300 transform active:scale-95 flex justify-center items-center gap-4">
                    Ingresar
                </button>
            </form>
        </div>
    </div>

</body>
</html>
