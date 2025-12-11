<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arcanum - Academia de Magia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-glow: #ffd700;
            --secondary-glow: #9d4edd;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f0c29;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-size: 200% 200%;
            animation: gradientBG 15s ease infinite;
            color: #e0e0e0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        h1, h2, h3, h4, h5, h6, .magic-font {
            font-family: 'Cinzel', serif;
        }

        /* Glassmorphism Card */
        .magic-card {
            background: rgba(17, 25, 40, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            transition: all 0.3s ease;
        }
        
        .magic-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 215, 0, 0.3);
            box-shadow: 0 15px 40px 0 rgba(0, 0, 0, 0.5), 0 0 15px rgba(255, 215, 0, 0.1);
        }

        /* Magic Buttons */
        .magic-btn {
            background: linear-gradient(135deg, rgba(255,215,0,0.1) 0%, rgba(255,215,0,0.05) 100%);
            border: 1px solid rgba(255, 215, 0, 0.5);
            color: #ffd700;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-transform: uppercase;
            letter-spacing: 1px;
            backdrop-filter: blur(4px);
        }

        .magic-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,215,0,0.2), transparent);
            transition: 0.5s;
        }

        .magic-btn:hover {
            background: rgba(255, 215, 0, 0.2);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
            text-shadow: 0 0 5px rgba(255, 215, 0, 0.8);
            transform: scale(1.05);
        }

        .magic-btn:hover::before {
            left: 100%;
        }

        /* Magic Inputs */
        .magic-input {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            transition: all 0.3s ease;
        }
        
        .magic-input:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #ffd700;
            outline: none;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #0f0c29;
        }
        ::-webkit-scrollbar-thumb {
            background: #3a3a5e;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #ffd700;
        }

        /* Navbar Effects */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #ffd700;
            transition: width 0.3s ease;
            box-shadow: 0 0 10px #ffd700;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="flex flex-col">
    <nav class="sticky top-0 z-50 transition-all duration-300 backdrop-blur-md border-b border-white/10 bg-black/20">
        <div class="container mx-auto flex justify-between items-center p-4">
            <a href="{{ url('/') }}" class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-amber-600 magic-font flex items-center gap-2 hover:scale-105 transition-transform duration-300 drop-shadow-md">
                <span class="text-4xl filter drop-shadow-[0_0_5px_rgba(255,215,0,0.5)]">✨</span> 
                <span>ARCANUM</span>
            </a>
            
            <div class="flex gap-6 items-center">
                @auth
                    <a href="{{ route('home') }}" class="nav-link text-gray-300 hover:text-white font-medium tracking-wide">Dashboard</a>
                    <a href="{{ route('users.profile') }}" class="nav-link text-gray-300 hover:text-white font-medium tracking-wide">Mi Perfil</a>
                    
                    @if(Auth::user()->email === 'admin@arcanum.com')
                        <div class="hidden md:flex gap-6 border-l border-white/20 pl-6">
                            <a href="{{ route('casas.index') }}" class="nav-link text-gray-400 hover:text-yellow-400 text-sm uppercase tracking-widest mt-1">Casas</a>
                            <a href="{{ route('clases.index') }}" class="nav-link text-gray-400 hover:text-yellow-400 text-sm uppercase tracking-widest mt-1">Clases</a>
                            <a href="{{ route('hechizos.index') }}" class="nav-link text-gray-400 hover:text-yellow-400 text-sm uppercase tracking-widest mt-1">Hechizos</a>
                            <a href="{{ route('users.index') }}" class="nav-link text-gray-400 hover:text-yellow-400 text-sm uppercase tracking-widest mt-1">Usuarios</a>
                        </div>
                    @endif

                    <a href="{{ route('inscripciones.index') }}" class="nav-link text-gray-300 hover:text-white font-medium tracking-wide">Inscripciones</a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="ml-4 px-4 py-1 rounded-full border border-red-500/50 text-red-400 hover:text-white hover:bg-red-500/20 transition-all duration-300 text-sm uppercase tracking-wider">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-white hover:text-yellow-400 font-bold transition-colors">Entrar</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-gradient-to-r from-yellow-600 to-amber-600 text-white font-bold hover:shadow-[0_0_20px_rgba(255,191,0,0.6)] transition-all duration-300 transform hover:-translate-y-0.5">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-6 animate-fade-in relative z-10">
        @if(session('success'))
            <div class="bg-green-500/10 backdrop-blur-md border border-green-500/50 text-green-100 px-6 py-4 rounded-lg shadow-[0_0_15px_rgba(34,197,94,0.3)] mb-8 flex items-center gap-3" role="alert">
                <span class="text-xl">✨</span>
                <span class="block sm:inline font-medium">{{ session('success') }}</span>
            </div>
        @endif
        
        @if($errors->any())
            <div class="bg-red-500/10 backdrop-blur-md border border-red-500/50 text-red-100 px-6 py-4 rounded-lg shadow-[0_0_15px_rgba(239,68,68,0.3)] mb-8" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-auto bg-black/40 backdrop-blur-lg border-t border-white/5 text-center p-8 text-gray-500 text-sm relative z-10">
        <p class="mb-2 magic-font text-gray-400">Arcanum Academia de Magia</p>
        <p>&copy; {{ date('Y') }} Todos los derechos reservados.</p>
    </footer>
    
    <!-- Decorative Particles/Orbs -->
    <div class="fixed top-20 left-10 w-64 h-64 bg-purple-600/20 rounded-full blur-[100px] pointer-events-none animate-pulse"></div>
    <div class="fixed bottom-20 right-10 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>
</body>
</html>