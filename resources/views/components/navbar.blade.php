<header 
    x-data="{ mobileMenuOpen: false }"
    class="bg-canvas/95 backdrop-blur border-b border-hairline sticky top-0 z-50 transition-colors"
>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <a href="/" wire:navigate class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-lg bg-primary text-white flex items-center justify-center shadow-sm group-hover:bg-primary-active transition-colors">
                    <span class="material-symbols-outlined text-lg">code_blocks</span>
                </div>
                <span class="text-xl font-bold text-primary tracking-tight">
                    Copas<span class="text-on-background">Aja</span>
                </span>
            </a>
        </div>

        <!-- Desktop Navigation Links -->
        <nav class="hidden md:flex items-center gap-6">
            <a 
                href="/" 
                wire:navigate
                class="text-sm font-medium transition-colors {{ request()->is('/') ? 'font-bold text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-2.5 py-1 rounded' }}"
            >
                Home
            </a>
            <a 
                href="/browse" 
                wire:navigate
                class="text-sm font-medium transition-colors {{ request()->is('browse*') ? 'font-bold text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-2.5 py-1 rounded' }}"
            >
                Browse
            </a>
            <a 
                href="/categories" 
                wire:navigate
                class="text-sm font-medium transition-colors {{ request()->is('categories*') ? 'font-bold text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-2.5 py-1 rounded' }}"
            >
                Categories
            </a>
        </nav>

        <!-- Right CTA & Action Buttons -->
        <div class="flex items-center gap-3">
            <a href="/browse" wire:navigate class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Cari Snippet">
                <span class="material-symbols-outlined text-xl">search</span>
            </a>

            <!-- Mobile Menu Toggle Button -->
            <button 
                @click="mobileMenuOpen = !mobileMenuOpen"
                type="button" 
                class="md:hidden p-2 text-on-surface-variant hover:text-primary rounded-lg transition-colors"
                aria-label="Toggle Menu"
            >
                <span x-show="!mobileMenuOpen" class="material-symbols-outlined">menu</span>
                <span x-show="mobileMenuOpen" x-cloak class="material-symbols-outlined">close</span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div 
        x-show="mobileMenuOpen" 
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="md:hidden px-4 py-3 border-t border-hairline bg-canvas space-y-2"
    >
        <a @click="mobileMenuOpen = false" href="/" wire:navigate class="block px-3 py-2 rounded-md font-semibold {{ request()->is('/') ? 'text-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">Home</a>
        <a @click="mobileMenuOpen = false" href="/browse" wire:navigate class="block px-3 py-2 rounded-md font-semibold {{ request()->is('browse*') ? 'text-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">Browse</a>
        <a @click="mobileMenuOpen = false" href="/categories" wire:navigate class="block px-3 py-2 rounded-md font-semibold {{ request()->is('categories*') ? 'text-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">Categories</a>
    </div>
</header>
