<header 
    x-data="{ mobileMenuOpen: false }"
    class="bg-canvas/95 backdrop-blur border-b border-hairline sticky top-0 z-50 transition-colors"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <!-- Brand / Logo with Mentor Badge -->
        <div class="flex items-center gap-3">
            <a href="/mentor/dashboard" wire:navigate class="flex items-center gap-2.5 group">
                <div class="w-8 h-8 rounded-lg bg-primary text-white flex items-center justify-center shadow-sm group-hover:bg-primary-active transition-colors">
                    <span class="material-symbols-outlined text-lg">terminal</span>
                </div>
                <span class="text-xl font-bold text-primary tracking-tight">
                    Copas<span class="text-on-background">Aja</span>
                </span>
                <span class="ml-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary/10 text-primary border border-primary/20">
                    Mentor
                </span>
            </a>
        </div>

        <!-- Desktop Mentor Navigation Links -->
        <nav class="hidden md:flex items-center gap-1">
            <a 
                href="/mentor/dashboard" 
                wire:navigate
                class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 {{ request()->is('mentor/dashboard') || request()->is('mentor') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}"
            >
                <span class="material-symbols-outlined text-lg">dashboard</span>
                <span>Dashboard</span>
            </a>

            <a 
                href="/mentor/create" 
                wire:navigate
                class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 {{ request()->is('mentor/create') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}"
            >
                <span class="material-symbols-outlined text-lg">add_circle</span>
                <span>Tambah Snippet</span>
            </a>

            <a 
                href="/mentor/list-snippet" 
                wire:navigate
                class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 {{ request()->is('mentor/list-snippet') || request()->is('mentor/edit*') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}"
            >
                <span class="material-symbols-outlined text-lg">format_list_bulleted</span>
                <span>Kelola Snippet</span>
            </a>

            <a 
                href="/mentor/languages" 
                wire:navigate
                class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 {{ request()->is('mentor/languages*') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}"
            >
                <span class="material-symbols-outlined text-lg">category</span>
                <span>Bahasa & Kategori</span>
            </a>
        </nav>

        <!-- Right Actions -->
        <div class="flex items-center gap-3">
            <a 
                href="/" 
                target="_blank"
                class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-hairline text-xs font-medium text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-colors"
                title="Buka Website Publik"
            >
                <span class="material-symbols-outlined text-sm">open_in_new</span>
                <span>Lihat Web</span>
            </a>

            <form method="POST" action="/logout-mentor" class="inline">
                @csrf
                <button 
                    type="submit" 
                    class="px-3 py-1.5 rounded-lg border border-hairline text-xs font-medium text-ink-muted hover:text-red-600 hover:border-red-200 hover:bg-red-50 flex items-center gap-1 transition-colors cursor-pointer"
                    title="Keluar dari sesi mentor"
                >
                    <span class="material-symbols-outlined text-base">logout</span>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>

            <!-- Mobile Menu Button -->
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
        class="md:hidden px-4 py-3 border-t border-hairline bg-canvas space-y-1.5"
    >
        <a 
            @click="mobileMenuOpen = false" 
            href="/mentor/dashboard" 
            wire:navigate
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('mentor/dashboard') || request()->is('mentor') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-lg">dashboard</span>
            <span>Dashboard</span>
        </a>

        <a 
            @click="mobileMenuOpen = false" 
            href="/mentor/create" 
            wire:navigate
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('mentor/create') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-lg">add_circle</span>
            <span>Tambah Snippet</span>
        </a>

        <a 
            @click="mobileMenuOpen = false" 
            href="/mentor/list-snippet" 
            wire:navigate
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('mentor/list-snippet') || request()->is('mentor/edit*') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-lg">format_list_bulleted</span>
            <span>Kelola Snippet</span>
        </a>

        <a 
            @click="mobileMenuOpen = false" 
            href="/mentor/languages" 
            wire:navigate
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('mentor/languages*') ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-lg">category</span>
            <span>Bahasa & Kategori</span>
        </a>

        <div class="pt-2 border-t border-hairline flex items-center justify-between">
            <a 
                href="/" 
                target="_blank" 
                class="text-xs text-on-surface-variant hover:text-primary flex items-center gap-1"
            >
                <span class="material-symbols-outlined text-sm">open_in_new</span>
                <span>Lihat Web Publik</span>
            </a>
        </div>
    </div>
</header>
