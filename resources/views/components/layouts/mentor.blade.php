<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Mentor Dashboard - CopasAja' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        <!-- Google Fonts & Material Symbols -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script id="tailwind-config">
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        colors: {
                            "primary": "#005db2",
                            "primary-active": "#005bab",
                            "primary-container": "#0075de",
                            "background": "#fdf9f5",
                            "surface": "#fdf9f5",
                            "surface-container": "#f1edea",
                            "surface-container-low": "#f7f3ef",
                            "surface-container-high": "#ebe7e4",
                            "surface-container-lowest": "#ffffff",
                            "on-background": "#1c1b1a",
                            "on-surface": "#1c1b1a",
                            "on-surface-variant": "#414753",
                            "ink-primary": "#000000",
                            "ink-muted": "#615d59",
                            "ink-faint": "#a39e98",
                            "hairline": "#e6e6e6",
                            "canvas": "#ffffff",
                            "outline": "#717784",
                            "outline-variant": "#c1c6d5",
                        },
                        fontFamily: {
                            sans: ["Inter", "ui-sans-serif", "system-ui", "sans-serif"],
                            mono: ["JetBrains Mono", "monospace"],
                        }
                    }
                }
            }
        </script>

        @livewireStyles
    </head>
    <body class="bg-background text-on-background font-sans min-h-screen flex flex-col antialiased selection:bg-primary-container selection:text-white">
        <!-- Mentor Dedicated Navbar -->
        <x-mentor-navbar />

        <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
            {{ $slot }}
        </main>

        <footer class="bg-surface-container-low py-6 mt-auto border-t border-hairline text-ink-muted text-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="font-bold text-primary flex items-center gap-2">
                    <img src="{{ asset('images/favicon.png') }}" alt="CopasAja Logo" class="h-6 w-auto object-contain" />
                    <span>CopasAja Mentor Portal</span>
                </div>
                <div>
                    © {{ date('Y') }} CopasAja. Internal code management portal for mentors.
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
