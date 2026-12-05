<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Hello World — MyBlog' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://bunny.net">
    <link href="https://bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .bg-dot-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="relative bg-slate-950 bg-dot-pattern flex items-center justify-center min-h-screen p-4 sm:p-6 antialiased overflow-x-hidden">

    <!-- Ambient Glowing Background Orbs -->
    <div class="pointer-events-none fixed -top-32 -left-32 h-96 w-96 rounded-full bg-red-600/20 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-32 -right-32 h-96 w-96 rounded-full bg-orange-500/20 blur-3xl"></div>

    <!-- Main Card Wrapper -->
    <div class="relative w-full max-w-lg">
        <!-- Outer Gradient Glow -->
        <div class="absolute -inset-1 bg-gradient-to-r from-red-500 via-orange-500 to-amber-500 rounded-3xl blur-md opacity-25"></div>
        
        <!-- Card Surface -->
        <div class="relative bg-slate-900/90 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/10 overflow-hidden">
            
            <!-- Top Gradient Accent Bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-red-600 via-orange-500 to-amber-400"></div>

            <div class="p-7 sm:p-10 text-center">
                
                <!-- Top Badges (Status + Date) -->
                <div class="flex flex-wrap items-center justify-center gap-2 mb-6">
                    <span class="inline-flex items-center gap-1.5 bg-red-500/10 text-red-400 border border-red-500/20 text-xs font-semibold px-3.5 py-1 rounded-full tracking-wide uppercase">
                        <span class="h-1.5 w-1.5 rounded-full bg-red-400 animate-ping"></span>
                        Laravel Blade
                    </span>

                    <span class="inline-flex items-center gap-1.5 bg-white/5 text-slate-300 border border-white/10 text-xs font-medium px-3.5 py-1 rounded-full">
                        <svg class="h-3.5 w-3.5 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ date('F j, Y') }}</span>
                    </span>
                </div>

                <!-- Center Code Icon -->
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-red-500/20 to-orange-500/20 border border-orange-500/30 text-orange-400 shadow-inner">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                    </svg>
                </div>

                <!-- Main Heading & Description -->
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-3">
                    {{ $greeting ?? 'Hello, World!' }}
                </h1>

                <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-md mx-auto mb-8">
                    Welcome to your custom Blade template powered by <span class="text-slate-200 font-medium">DisplayHelloWorldController</span>.
                </p>

                <!-- 3 Feature Mini-Cards -->
                <div class="grid grid-cols-3 gap-3 text-left mb-8">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-3.5 hover:bg-white/10 transition">
                        <div class="text-red-400 mb-1.5">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-white">Route Active</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">/helloworld</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-3.5 hover:bg-white/10 transition">
                        <div class="text-orange-400 mb-1.5">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-white">Controller</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">index() view</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-3.5 hover:bg-white/10 transition">
                        <div class="text-amber-400 mb-1.5">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-white">Tailwind UI</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Responsive</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <a href="{{ url('/dashboard') }}" 
                       class="group inline-flex items-center justify-center gap-2 w-full sm:flex-1 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-500 hover:to-orange-500 text-white text-sm font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-red-600/25 transition-all duration-200 hover:-translate-y-0.5">
                        <span>Get Started</span>
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a href="{{ url('/') }}" 
                       class="inline-flex items-center justify-center w-full sm:w-auto bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 text-sm font-semibold px-6 py-3.5 rounded-xl transition-all duration-200">
                        Home Page
                    </a>
                </div>

            </div>

            <!-- Subtle Technical Footer -->
            <div class="bg-black/30 border-t border-white/5 px-6 py-3.5 flex items-center justify-between text-xs text-slate-500">
                <span>{{ config('app.name', 'MyBlog') }}</span>
                <span>Laravel v{{ app()->version() }}</span>
            </div>

        </div>
    </div>

</body>
</html>
