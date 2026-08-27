<?php

use App\Models\Category;
use App\Models\Snippet;
use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.mentor')] class extends Component
{
    public function mount(): void
    {
        if (! session('is_mentor')) {
            $this->redirect('/login', navigate: true);
            return;
        }
    }

    public function getStatsProperty(): array
    {
        return [
            'total_snippets' => Snippet::count(),
            'total_copies' => Snippet::sum('copies_count'),
            'total_categories' => Category::count(),
            'total_tags' => Tag::count(),
        ];
    }

    public function getTopSnippetsProperty()
    {
        return Snippet::with(['category', 'tags'])
            ->orderByDesc('copies_count')
            ->take(5)
            ->get();
    }
};
?>

<div class="space-y-8">
    <!-- Mentor Dashboard Title Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-hairline">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center p-1.5 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-xl">dashboard</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-on-surface">
                    Mentor Dashboard
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Ringkasan performa dan interaksi snippet kode yang Anda bagikan.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a 
                href="/mentor/create" 
                wire:navigate
                class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-active text-white text-xs font-semibold uppercase tracking-wider transition-colors shadow-sm flex items-center gap-1.5"
            >
                <span class="material-symbols-outlined text-base">add</span>
                <span>Buat Snippet Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Stat 1 -->
        <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm hover:border-outline-variant transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Snippet</span>
                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">code_blocks</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-bold text-on-surface">{{ $this->stats['total_snippets'] }}</span>
                <span class="text-xs text-ink-muted ml-1">snippet aktif</span>
            </div>
        </div>

        <!-- Stat 2 -->
        <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm hover:border-outline-variant transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Disalin (Copies)</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">content_copy</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-bold text-emerald-600">{{ number_format($this->stats['total_copies']) }}</span>
                <span class="text-xs text-ink-muted ml-1">kali disalin</span>
            </div>
        </div>

        <!-- Stat 3 -->
        <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm hover:border-outline-variant transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Kategori Framework</span>
                <div class="w-8 h-8 rounded-lg bg-violet-500/10 text-violet-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">category</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-bold text-on-surface">{{ $this->stats['total_categories'] }}</span>
                <span class="text-xs text-ink-muted ml-1">kategori</span>
            </div>
        </div>

        <!-- Stat 4 -->
        <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm hover:border-outline-variant transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Tag Unik</span>
                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">label</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-bold text-on-surface">{{ $this->stats['total_tags'] }}</span>
                <span class="text-xs text-ink-muted ml-1">tags</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Snippet Paling Sering Dibuka / Disalin (8 Columns) -->
        <div class="lg:col-span-8 bg-canvas border border-hairline rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-hairline">
                <div>
                    <h2 class="text-lg font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-amber-500 text-xl">local_fire_department</span>
                        <span>Snippet Paling Sering Dibuka / Disalin</span>
                    </h2>
                    <p class="text-xs text-ink-muted mt-0.5">Top 5 potongan kode terpopuler berdasarkan frekuensi salin pengguna.</p>
                </div>
                <a 
                    href="/mentor/list-snippet" 
                    wire:navigate
                    class="text-xs text-primary font-medium hover:underline flex items-center gap-1"
                >
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($this->topSnippets as $index => $snippet)
                    <div class="flex items-center justify-between p-3.5 rounded-lg border border-hairline bg-surface-container-lowest hover:border-outline-variant hover:shadow-sm transition-all group">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Rank Badge -->
                            <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $index === 0 ? 'bg-amber-100 text-amber-800' : ($index === 1 ? 'bg-zinc-200 text-zinc-800' : ($index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-surface-container text-ink-muted')) }}">
                                #{{ $index + 1 }}
                            </div>

                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-on-surface truncate group-hover:text-primary transition-colors">
                                    {{ $snippet->title }}
                                </h3>
                                <div class="flex items-center gap-2 text-xs text-ink-muted mt-0.5">
                                    <span class="bg-surface-container px-1.5 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider text-ink-muted border border-hairline">
                                        {{ $snippet->language }}
                                    </span>
                                    <span>•</span>
                                    <span>Level: {{ $snippet->difficulty }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 shrink-0 pl-3">
                            <div class="flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                                <span class="material-symbols-outlined text-[13px]">content_copy</span>
                                <span>{{ number_format($snippet->copies_count) }} copas</span>
                            </div>

                            <a 
                                href="/mentor/edit/{{ $snippet->id }}" 
                                wire:navigate
                                class="p-1.5 rounded-md text-ink-muted hover:text-primary hover:bg-surface-container-low transition-colors"
                                title="Edit Snippet"
                            >
                                <span class="material-symbols-outlined text-base">edit</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-ink-muted border border-dashed border-hairline rounded-lg">
                        Belum ada data snippet di database.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Quick Actions & Language Distribution (4 Columns) -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Quick Actions Card -->
            <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider">Aksi Cepat</h3>
                
                <div class="space-y-2">
                    <a 
                        href="/mentor/create" 
                        wire:navigate
                        class="w-full flex items-center justify-between p-3 rounded-lg bg-primary text-white hover:bg-primary-active transition-all shadow-sm group"
                    >
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-lg">add_circle</span>
                            <span class="text-xs font-semibold">Buat Snippet Baru</span>
                        </div>
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                    </a>

                    <a 
                        href="/mentor/list-snippet" 
                        wire:navigate
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-hairline text-on-surface hover:bg-surface-container-low transition-all group"
                    >
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-lg text-primary">format_list_bulleted</span>
                            <span class="text-xs font-semibold">Kelola Semua Snippet</span>
                        </div>
                        <span class="material-symbols-outlined text-sm text-ink-muted group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Category Breakdown -->
            <div class="bg-canvas border border-hairline rounded-xl p-5 shadow-sm">
                <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-3">Distribusi Bahasa</h3>
                <div class="space-y-2.5">
                    @foreach(['JavaScript', 'PHP', 'Laravel', 'CSS', 'HTML', 'SQL', 'Python', 'Dart', 'Go'] as $lang)
                        @php
                            $count = Snippet::where('language', $lang)->count();
                        @endphp
                        @if($count > 0)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-ink-muted">{{ $lang }}</span>
                                <span class="font-semibold px-2 py-0.5 rounded bg-surface-container text-on-surface">{{ $count }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
