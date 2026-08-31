<header 
    x-data="{ mobileMenuOpen: false, showLogoutModal: false }"
    class="bg-canvas/95 backdrop-blur border-b border-hairline sticky top-0 z-50 transition-colors"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <!-- Brand / Logo with Mentor Badge -->
        <div class="flex items-center gap-3">
            <a href="/mentor/dashboard" wire:navigate class="flex items-center gap-2.5 group py-0.5">
                <img src="{{ asset('images/favicon.png') }}" alt="CopasAja Logo" class="h-11 sm:h-12 w-auto object-contain transition-transform group-hover:scale-105" />
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary/10 text-primary border border-primary/20">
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

            <button 
                @click="showLogoutModal = true"
                type="button" 
                class="px-3 py-1.5 rounded-lg border border-hairline text-xs font-medium text-ink-muted hover:text-red-600 hover:border-red-200 hover:bg-red-50 flex items-center gap-1 transition-colors cursor-pointer"
                title="Keluar dari sesi mentor"
            >
                <span class="material-symbols-outlined text-base">logout</span>
                <span class="hidden sm:inline">Keluar</span>
            </button>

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

            <button 
                @click="mobileMenuOpen = false; showLogoutModal = true" 
                type="button"
                class="text-xs text-red-600 hover:text-red-700 font-medium flex items-center gap-1 cursor-pointer"
            >
                <span class="material-symbols-outlined text-sm">logout</span>
                <span>Keluar</span>
            </button>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <template x-teleport="body">
        <div 
            x-show="showLogoutModal" 
            x-cloak
            @keydown.escape.window="showLogoutModal = false"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <!-- Backdrop -->
            <div 
                x-show="showLogoutModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="showLogoutModal = false"
                class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity"
            ></div>

            <!-- Modal Panel -->
            <div 
                x-show="showLogoutModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @click.stop
                class="relative bg-canvas border border-hairline rounded-2xl p-6 max-w-sm w-full shadow-2xl z-10 text-center"
            >
                <!-- Warning / Logout Icon -->
                <div class="mx-auto w-12 h-12 rounded-full bg-red-500/10 text-red-500 flex items-center justify-center mb-4 border border-red-500/20">
                    <span class="material-symbols-outlined text-2xl">logout</span>
                </div>

                <!-- Modal Title & Content -->
                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-2">
                    Konfirmasi Keluar
                </h3>
                <p class="text-xs sm:text-sm text-ink-muted leading-relaxed mb-6">
                    Apakah Anda yakin ingin keluar dari sesi mentor? Anda perlu memasukkan password kembali untuk mengakses panel mentor.
                </p>

                <!-- Actions -->
                <div class="flex items-center justify-center gap-3">
                    <button 
                        @click="showLogoutModal = false" 
                        type="button" 
                        class="flex-1 px-4 py-2.5 rounded-lg border border-hairline text-xs sm:text-sm font-medium text-on-surface-variant hover:bg-surface-container-low transition-colors cursor-pointer"
                    >
                        Batal
                    </button>

                    <form method="POST" action="/logout-mentor" class="flex-1 m-0">
                        @csrf
                        <button 
                            type="submit" 
                            class="w-full px-4 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-base">logout</span>
                            <span>Ya, Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</header>
