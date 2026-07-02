<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link Shortener — Simple Redirection with Powerful Analytics</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f5f3ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Modern glassmorphism / glow background elements */
        .glow-bg {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0) 70%);
            border-radius: 50%;
            filter: blur(40px);
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-zinc-950 dark:text-zinc-100 min-h-screen flex flex-col font-sans transition-colors duration-200 relative overflow-x-hidden">

    <!-- Ambient glowing backgrounds -->
    <div class="glow-bg top-[-200px] left-[-100px]"></div>
    <div class="glow-bg bottom-[-200px] right-[-100px]"></div>

    <!-- Navigation Header -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center z-10 relative">
        <div class="flex items-center space-x-2">
            <div class="bg-brand-500 text-white p-2 rounded-lg shadow-md shadow-brand-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                </svg>
            </div>
            <span class="font-extrabold text-xl tracking-tight bg-gradient-to-r from-brand-500 to-indigo-600 bg-clip-text text-transparent">
                Linky
            </span>
        </div>

        <div class="flex items-center space-x-4">
            @auth
                <a href="{{ url('/cabinet') }}" class="text-sm font-semibold hover:text-brand-500 transition-colors">
                    Cabinet
                </a>
                <form method="POST" action="{{ route('filament.app.auth.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-slate-500 hover:text-rose-500 dark:text-zinc-400 transition-colors font-semibold">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ url('/cabinet/login') }}" class="text-sm font-semibold hover:text-brand-500 transition-colors">
                    Login
                </a>
                <a href="{{ url('/cabinet/register') }}" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md shadow-brand-500/20 hover:shadow-brand-500/30 transition-all">
                    Register
                </a>
            @endauth
        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="flex-1 flex flex-col justify-center px-6 max-w-5xl mx-auto w-full z-10 relative">
        <div class="text-center max-w-3xl mx-auto mb-16 mt-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-700 dark:bg-brand-500/10 dark:text-brand-500 mb-6">
                Now Powered by FilamentPHP v3
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                Shorten your links,<br class="hidden md:inline"/> track their <span class="bg-gradient-to-r from-brand-500 to-indigo-500 bg-clip-text text-transparent">journey</span>.
            </h1>
            <p class="text-lg text-slate-600 dark:text-zinc-400 mb-8 leading-relaxed">
                A minimalist, high-performance link shortener complete with detailed click analytics, geo-IP tracking, browser statistics, and referrer breakdown.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                @auth
                    <a href="{{ url('/cabinet') }}" class="w-full sm:w-auto bg-brand-500 hover:bg-brand-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-brand-500/20 hover:shadow-brand-500/30 hover:translate-y-[-1px] transition-all text-center">
                        Go to User Cabinet
                    </a>
                @else
                    <a href="{{ url('/cabinet/register') }}" class="w-full sm:w-auto bg-brand-500 hover:bg-brand-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-brand-500/20 hover:shadow-brand-500/30 hover:translate-y-[-1px] transition-all text-center">
                        Create Free Account
                    </a>
                    <a href="{{ url('/cabinet/login') }}" class="w-full sm:w-auto bg-white hover:bg-slate-100 text-slate-800 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:text-zinc-200 border border-slate-200 dark:border-zinc-800 px-8 py-4 rounded-xl font-bold transition-all text-center">
                        Log In
                    </a>
                @endauth
            </div>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Feature 1 -->
            <div class="bg-white/70 dark:bg-zinc-900/50 backdrop-blur-md p-6 rounded-2xl border border-slate-200/50 dark:border-zinc-800/50 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Fast Redirections</h3>
                <p class="text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
                    Sub-millisecond link resolutions to ensure your users reach their destinations instantly without delay.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white/70 dark:bg-zinc-900/50 backdrop-blur-md p-6 rounded-2xl border border-slate-200/50 dark:border-zinc-800/50 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Deep Analytics</h3>
                <p class="text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
                    Track countries of origin (via GeoIP), browser types, traffic referrers, and daily redirect counts with detailed charts.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white/70 dark:bg-zinc-900/50 backdrop-blur-md p-6 rounded-2xl border border-slate-200/50 dark:border-zinc-800/50 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Developer REST API</h3>
                <p class="text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
                    Create, update, fetch, and delete links programmatically using standard HTTP requests and JSON formatting.
                </p>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="w-full border-t border-slate-200 dark:border-zinc-800 py-6 text-center text-xs text-slate-500 dark:text-zinc-500 z-10 relative">
        <p>&copy; {{ date('Y') }} Linky. All rights reserved. Created for food_ninja test task.</p>
    </footer>

    <script>
        // Simple dark mode class toggle based on browser preference
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
