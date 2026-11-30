<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }} — Global Shipment Visibility Platform</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased bg-[#FAF7F2] min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <header class="bg-navy-950 border-b border-navy-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <span class="text-2xl font-black text-white tracking-tight">Cargo<span class="text-beige-300">Trace</span></span>
                    <span class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-mono uppercase tracking-widest rounded bg-navy-800 text-beige-200 border border-navy-700">
                        Enterprise
                    </span>
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-beige-200 text-navy-950 hover:bg-beige-100 transition">
                            Go to Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-beige-100 hover:text-white hover:bg-navy-800 transition">
                            Log in
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-beige-200 text-navy-950 hover:bg-beige-100 transition">
                            Register Customer
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-1">
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
                <div class="bg-white border border-beige-300/80 rounded-3xl shadow-sm overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        <!-- Left Content -->
                        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
                            <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-beige-100 border border-beige-300 text-navy-900 text-xs font-mono uppercase tracking-wider mb-6">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Global Shipment Visibility Platform
                            </div>

                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-navy-950 tracking-tight leading-tight">
                                Track Every Cargo Journey in Real Time.
                            </h1>

                            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                                Monitor international freight routes, live vessel telemetry, port weather conditions, and SLA exception alerts from origin port to final delivery — all in one unified platform.
                            </p>

                            <!-- Primary CTAs -->
                            <div class="mt-8 flex flex-wrap items-center gap-4">
                                @auth
                                    <a href="{{ route('dashboard') }}"
                                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm font-bold bg-navy-950 text-white hover:bg-navy-800 shadow-sm transition">
                                        Open Executive Dashboard →
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm font-bold bg-navy-950 text-white hover:bg-navy-800 shadow-sm transition">
                                        Log in to Platform
                                    </a>
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm font-bold bg-beige-100 text-navy-950 border border-beige-300 hover:bg-beige-200 transition">
                                        Register as New Customer
                                    </a>
                                @endauth
                            </div>

                            <p class="mt-4 text-xs text-slate-500">
                                New customer accounts get immediate access to track their shipments and view live route telemetry.
                            </p>
                        </div>

                        <!-- Right Summary Panel -->
                        <div class="lg:col-span-5 bg-navy-950 text-white p-8 sm:p-12 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-mono uppercase tracking-widest text-beige-300">Platform Capabilities</p>
                                <h2 class="mt-2 text-2xl font-bold text-white">End-to-End Logistics Control</h2>

                                <div class="mt-8 space-y-5">
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-9 h-9 rounded-lg bg-navy-800 border border-navy-700 flex items-center justify-center text-beige-200 font-bold shrink-0">01</div>
                                        <div>
                                            <h3 class="text-sm font-bold text-beige-100">Live Interactive Route Map</h3>
                                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">Inspect active shipments on a global map with origin, live position, and destination markers.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3.5">
                                        <div class="w-9 h-9 rounded-lg bg-navy-800 border border-navy-700 flex items-center justify-center text-beige-200 font-bold shrink-0">02</div>
                                        <div>
                                            <h3 class="text-sm font-bold text-beige-100">Role-Based Access Control</h3>
                                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">Dedicated views for Administrators, Operations Staff, and Registered Customers.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3.5">
                                        <div class="w-9 h-9 rounded-lg bg-navy-800 border border-navy-700 flex items-center justify-center text-beige-200 font-bold shrink-0">03</div>
                                        <div>
                                            <h3 class="text-sm font-bold text-beige-100">SLA & Exception Alerts</h3>
                                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">Deterministic delay risk classification, live weather checks, and immutable audit logs.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-10 pt-6 border-t border-navy-800 flex items-center justify-between text-xs text-slate-400">
                                <span>CargoTrace Enterprise</span>
                                <span class="font-mono text-beige-300">Laravel 13 • Live Tracking</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-beige-300/70 bg-white/60 py-5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span>&copy; {{ date('Y') }} CargoTrace. Global Shipment Visibility Platform.</span>
                <span>Need an account? <a href="{{ route('register') }}" class="font-semibold text-navy-900 hover:underline">Register as New Customer</a></span>
            </div>
        </footer>
    </body>
</html>
