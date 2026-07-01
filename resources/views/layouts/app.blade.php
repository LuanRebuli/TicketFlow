<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Helpdesk') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans antialiased bg-ink-950 text-paper-100">
        <div class="flex min-h-screen">
            @include('layouts.navigation')

            <div class="flex-1 min-w-0">
                @isset($header)
                    <header class="border-b border-ink-700 bg-ink-900/60">
                        <div class="px-6 py-5 sm:px-10">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="px-6 py-8 sm:px-10">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
