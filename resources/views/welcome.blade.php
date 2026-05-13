<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wydex | Logística & Estilo</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lottie Web -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#E91E63', dark: '#263238', soft: '#FCE4EC' },
                    fontFamily: { sans: ['Outfit', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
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
            overflow-x: hidden;
        }

        @keyframes gradient-move {
            0% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        .glass-overlay {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 50px rgba(233, 30, 99, 0.05);
        }

        .reveal-text { animation: reveal 1.2s cubic-bezier(0.77, 0, 0.175, 1) forwards; opacity: 0; }
        @keyframes reveal { 0% { transform: translateY(30px); opacity: 0; } 100% { transform: translateY(0); opacity: 1; } }
        
        .btn-glow { box-shadow: 0 10px 30px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; }
        .btn-glow:hover { box-shadow: 0 15px 40px rgba(233, 30, 99, 0.5); transform: scale(1.05); }
    </style>
</head>
<body class="font-sans text-dark antialiased">

    <!-- Header -->
    <header class="fixed top-0 left-0 w-full p-8 z-50 flex justify-center md:justify-start px-12">
        <img src="{{ asset('images/logo.svg') }}" alt="Wydex Logo" class="h-16 md:h-20 drop-shadow-lg">
    </header>

    <main class="min-h-screen flex flex-col items-center justify-center pt-24 px-8 relative">
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center z-10">
            
            <!-- Texto -->
            <div class="text-left space-y-8 p-10 rounded-[3rem] glass-overlay">
                <h2 class="font-serif text-primary italic text-3xl reveal-text">Elegancia en cada entrega</h2>
                <h1 class="font-sans text-6xl md:text-8xl font-extrabold leading-none text-dark reveal-text" style="animation-delay: 0.2s;">
                    Gestiona con <br><span class="text-primary">Estilo.</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-700 font-medium max-w-lg reveal-text" style="animation-delay: 0.4s;">
                    Una plataforma diseñada para mujeres que lideran la logística. Eficiencia, belleza y control en un solo lugar.
                </p>
                
                <div class="pt-6 reveal-text" style="animation-delay: 0.6s;">
                    <a href="{{ route('login') }}" class="btn-glow bg-primary text-white px-12 py-5 rounded-2xl text-2xl font-bold inline-flex items-center gap-4">
                        Entrar al Sistema
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Animación -->
            <div class="relative flex justify-center items-center">
                <div id="lottie-container" style="width: 100%; max-width: 600px;"></div>
            </div>
        </div>
    </main>

    <script>
        var animation = lottie.loadAnimation({
            container: document.getElementById('lottie-container'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'https://assets8.lottiefiles.com/packages/lf20_m6cu98v2.json'
        });
    </script>
</body>
</html>
