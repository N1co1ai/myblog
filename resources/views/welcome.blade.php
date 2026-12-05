<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://unpkg.com"></script>
        @endif

        <style>
            .amber-mesh-bg {
                background-color: #5c1402;
                background-image: 
                    radial-gradient(circle at 12% 18%, #e89443 0%, rgba(232, 148, 67, 0.55) 22%, transparent 55%),
                    radial-gradient(circle at 88% 22%, #420c01 0%, rgba(66, 12, 1, 0.92) 35%, transparent 65%),
                    radial-gradient(circle at 22% 72%, #b84b0d 0%, transparent 52%),
                    radial-gradient(circle at 82% 78%, #380901 0%, transparent 55%),
                    linear-gradient(135deg, #d97828 0%, #8f3006 50%, #420c01 100%);
            }
            .formal-grid {
                display: grid;
                grid-template-columns: repeat(1, minmax(0, 1fr));
                gap: 1.25rem;
                max-width: 56rem;
                margin: 0 auto;
                text-align: left;
            }
            @media (min-width: 768px) {
                .formal-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }
            .formal-card {
                background: rgba(20, 6, 1, 0.35);
                border: 1px solid rgba(255, 255, 255, 0.18);
                border-radius: 4px;
                padding: 1.5rem;
                backdrop-filter: blur(8px);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
            .hero-heading {
                font-size: clamp(2.25rem, 4.5vw, 3.5rem);
                line-height: 1.15;
                letter-spacing: 0.14em;
            }
        </style>
    </head>
    <body class="amber-mesh-bg text-white font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-white selection:text-[#420c01]">
        
        <!-- Formal Top Navigation Bar -->
        <header class="w-full border-b border-white/15 bg-black/15 backdrop-blur-xs">
            <div class="max-w-6xl mx-auto px-6 sm:px-10 h-16 flex items-center justify-between text-xs font-medium tracking-widest uppercase">
                
                <!-- Organization / Framework Name -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 hover:opacity-90 transition">
                    <span class="size-2.5 bg-white inline-block"></span>
                    <span class="font-semibold tracking-[0.22em]">{{ config('app.name', 'LARAVEL') }}</span>
                </a>

                <!-- Formal Auth Actions -->
                <nav class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 rounded-xs border border-white/75 hover:bg-white hover:text-[#420c01] transition">
                                Access Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 rounded-xs border border-white/75 hover:bg-white hover:text-[#420c01] transition">
                                Sign In
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" style="color: #420c01;" class="px-5 py-2 rounded-xs bg-white !text-[#420c01] font-semibold border border-white hover:bg-white/90 transition">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <!-- Main Executive Content -->
        <main class="w-full max-w-5xl mx-auto px-6 text-center my-auto py-14">
            
            <!-- Institutional Subtitle -->
            <p class="text-[11px] font-semibold tracking-[0.3em] uppercase text-amber-200/90 mb-3">
                The PHP Framework for Web Artisans
            </p>

            <!-- Formal Heading -->
            <h1 class="hero-heading font-normal uppercase mb-5">
                Welcome
            </h1>

            <!-- Thin Formal Divider Line -->
            <div class="w-16 h-px bg-white/40 mx-auto mb-6"></div>

            <!-- 3-Column Formal Laravel Overview Cards -->
            <div class="formal-grid">
                <div class="formal-card">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-amber-200 mb-2">
                            Section I &middot; Architecture
                        </p>
                        <h2 class="text-sm font-semibold text-white mb-2">
                            Expressive MVC &amp; Eloquent
                        </h2>
                        <p class="text-xs text-white/80 leading-relaxed mb-4">
                            Built on clean Model-View-Controller principles with Eloquent ORM for intuitive, secure database interactions and schema migrations.
                        </p>
                    </div>
                    <a href="https://laravel.com" target="_blank" class="text-[11px] font-semibold uppercase tracking-wider text-amber-200 hover:text-white transition">
                        Read Documentation &rarr;
                    </a>
                </div>

                <div class="formal-card">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-amber-200 mb-2">
                            Section II &middot; Security
                        </p>
                        <h2 class="text-sm font-semibold text-white mb-2">
                            Built-In Authentication
                        </h2>
                        <p class="text-xs text-white/80 leading-relaxed mb-4">
                            Includes CSRF protection, encrypted session handling, password hashing, and role-based authorization out of the box.
                        </p>
                    </div>
                    <a href="https://laracasts.com" target="_blank" class="text-[11px] font-semibold uppercase tracking-wider text-amber-200 hover:text-white transition">
                        Explore Laracasts &rarr;
                    </a>
                </div>

                <div class="formal-card">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-amber-200 mb-2">
                            Section III &middot; Ecosystem
                        </p>
                        <h2 class="text-sm font-semibold text-white mb-2">
                            Production Deployment
                        </h2>
                        <p class="text-xs text-white/80 leading-relaxed mb-4">
                            Supported by queues, background workers, caching, and seamless cloud deployment tools for scalable enterprise applications.
                        </p>
                    </div>
                    <a href="https://laravel.com" target="_blank" class="text-[11px] font-semibold uppercase tracking-wider text-amber-200 hover:text-white transition">
                        Deploy on Laravel Cloud &rarr;
                    </a>
                </div>
            </div>
        </main>

        <!-- Formal Institutional Footer -->
        <footer class="w-full border-t border-white/15 bg-black/20">
            <div class="max-w-6xl mx-auto px-6 sm:px-10 py-4 flex flex-col sm:flex-row items-center justify-between text-[11px] text-white/75 tracking-wide gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All Rights Reserved.</span>
                <span>Laravel Framework v{{ app()->version() }} &middot; PHP v{{ PHP_VERSION }}</span>
            </div>
        </footer>

    </body>
</html>
