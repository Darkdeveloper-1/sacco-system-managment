<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SACCO System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col">
            <!-- Top branding bar -->
            <div class="bg-sacco-gradient py-4">
                <div class="max-w-7xl mx-auto px-4">
                    <div class="flex items-center justify-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-sacco-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white tracking-tight">SACCO Management System</h1>
                            <p class="text-xs text-sacco-200">Savings and Credit Cooperative</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="flex-1 flex flex-col sm:justify-center items-center px-4 py-8">
                <div class="w-full sm:max-w-md">
                    @if (isset($slot) && !empty(trim((string) $slot)))
                        <div class="sacco-card p-8">
                            {{ $slot }}
                        </div>
                    @endif
                </div>

                <p class="mt-6 text-xs text-gray-400 text-center">
                    &copy; {{ date('Y') }} SACCO Management System. All rights reserved.
                </p>
                <p class="mt-1 text-xs text-gray-400 text-center">
                    Made by Developer UWASE Gentille
                </p>
            </div>
        </div>
    </body>
</html>
