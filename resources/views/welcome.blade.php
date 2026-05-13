<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wydex | Logística & Estilo</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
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

        /* Figuras abstractas en el fondo */
        .shape { position: absolute; z-index: 0; opacity: 0.12; filter: blur(1px); animation: float 10s infinite alternate ease-in-out; }
        .circle { border-radius: 50%; background: #E91E63; }
        .square { background: #F8BBD0; transform: rotate(45deg); }
        
        @keyframes float {
            from { transform: translate(0, 0) rotate(0deg); }
            to { transform: translate(40px, 40px) rotate(20deg); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 40px 100px -20px rgba(233, 30, 99, 0.15);
        }

        .reveal { animation: revealEffect 1s ease-out forwards; opacity: 0; }
        @keyframes revealEffect { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .float-img { animation: floatImg 6s infinite ease-in-out; }
        @keyframes floatImg {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .img-shadow {
            filter: drop-shadow(0 30px 60px rgba(233, 30, 99, 0.15));
        }
    </style>
</head>
<body class="font-sans text-dark antialiased h-screen flex flex-col">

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

    <!-- Header con Logo Proporcionado -->
    <header class="w-full p-8 md:p-12 z-50">
        <img src="{{ asset('images/logo.svg') }}" alt="Wydex Logo" class="h-16 md:h-20 drop-shadow-xl">
    </header>

    <!-- Contenido Principal con más espacio inferior -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-12 pt-4 pb-48">
        <div class="max-w-7xl w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div class="glass-card p-8 md:p-10 rounded-[3rem] max-w-lg reveal">
                <h2 class="font-serif text-primary italic text-xl mb-3">Elegancia en cada entrega</h2>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-[0.9] mb-6">
                    Gestiona con <br><span class="text-primary">Estilo.</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-700 font-medium mb-10 leading-relaxed">
                    La plataforma logística diseñada para mujeres líderes que transforman el mañana.
                </p>
                <a href="{{ route('login') }}" class="bg-primary text-white px-10 py-4 rounded-[2rem] text-xl font-bold shadow-2xl hover:scale-105 transition-all duration-300 inline-flex items-center gap-4">
                    Entrar al Sistema
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <div class="hidden lg:flex justify-center items-center reveal" style="animation-delay: 0.3s;">
                <img src="{{ asset('images/welcome.png') }}" alt="Wydex Logistics" 
                     class="w-full max-w-[550px] float-img img-shadow rounded-[3rem]">
            </div>
        </div>
    </main>

    <!-- Fin de la página -->
</body>
</html>
