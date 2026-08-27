<?php

use App\Models\Category;
use App\Models\Snippet;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'lang')]
    public string $language = 'all';

    #[Url(as: 'diff')]
    public string $difficulty = 'all';

    #[Url(as: 'sort')]
    public string $sortBy = 'latest'; // 'latest', 'most_copied', 'title'

    public function resetFilters(): void
    {
        $this->search = '';
        $this->language = 'all';
        $this->difficulty = 'all';
        $this->sortBy = 'latest';
    }

    public function getSnippetsProperty()
    {
        return Snippet::with(['category', 'tags'])
            ->where('is_published', true)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', "%{$this->search}%")
                      ->orWhere('language', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%")
                      ->orWhereHas('tags', function ($tq) {
                          $tq->where('name', 'like', "%{$this->search}%");
                      });
                });
            })
            ->when($this->language !== 'all', function ($query) {
                $query->where(function ($q) {
                    $q->where('language', $this->language)
                      ->orWhereHas('category', fn($cq) => $cq->where('name', $this->language));
                });
            })
            ->when($this->difficulty !== 'all', function ($query) {
                $query->where('difficulty', $this->difficulty);
            })
            ->when($this->sortBy === 'latest', fn($q) => $q->latest())
            ->when($this->sortBy === 'most_copied', fn($q) => $q->orderByDesc('copies_count'))
            ->when($this->sortBy === 'title', fn($q) => $q->orderBy('title', 'asc'))
            ->get();
    }
};
?>

<div class="space-y-8">
    <!-- Header Section (Google Stitch CodeShelf Browse Design) -->
    <header class="text-center sm:text-left pb-2">
        <span class="bg-surface-container text-ink-muted px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-3 inline-block border border-hairline">
            Snippet Directory
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-on-background mb-2">
            Browse Snippets
        </h1>
        <p class="text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
            Temukan dan gunakan kembali potongan kode berkualitas di berbagai bahasa pemrograman dan framework.
        </p>
    </header>

    <!-- Controls Section (Search & Filters) -->
    <section class="space-y-4">
        <!-- Search Input Bar -->
        <div class="relative w-full max-w-3xl">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant pointer-events-none">
                search
            </span>
            <input 
                wire:model.live.debounce.250ms="search"
                type="text" 
                placeholder="Cari snippet berdasarkan judul, bahasa, tag, atau kegunaan..." 
                class="w-full pl-12 pr-12 py-3.5 sm:py-4 bg-canvas border border-outline-variant rounded-lg text-on-background placeholder-ink-muted text-sm sm:text-base focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary shadow-sm transition-all"
                autofocus
            />
            @if($search)
                <button 
                    wire:click="$set('search', '')" 
                    type="button" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ink-muted hover:text-on-background p-1"
                    title="Hapus pencarian"
                >
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            @endif
        </div>

        <!-- Filter Selects Bar -->
        <div class="flex flex-wrap gap-3 sm:gap-4 items-center justify-between pt-1">
            <div class="flex flex-wrap items-center gap-3">
                <!-- Language Filter -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Language:</span>
                    <select 
                        wire:model.live="language"
                        class="bg-canvas border border-outline-variant rounded-lg px-3 py-1.5 text-xs sm:text-sm text-on-background focus:outline-none focus:border-primary cursor-pointer shadow-sm"
                    >
                        <option value="all">Semua Bahasa</option>
                        <option value="HTML">HTML</option>
                        <option value="CSS">CSS</option>
                        <option value="JavaScript">JavaScript</option>
                        <option value="TypeScript">TypeScript</option>
                        <option value="PHP">PHP</option>
                        <option value="Laravel">Laravel</option>
                        <option value="SQL">SQL</option>
                        <option value="Python">Python</option>
                        <option value="Dart">Dart</option>
                        <option value="Go">Go</option>
                    </select>
                </div>

                <!-- Difficulty Filter -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Difficulty:</span>
                    <select 
                        wire:model.live="difficulty"
                        class="bg-canvas border border-outline-variant rounded-lg px-3 py-1.5 text-xs sm:text-sm text-on-background focus:outline-none focus:border-primary cursor-pointer shadow-sm"
                    >
                        <option value="all">Semua Level</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <!-- Sort Filter -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Sort By:</span>
                <select 
                    wire:model.live="sortBy"
                    class="bg-canvas border border-outline-variant rounded-lg px-3 py-1.5 text-xs sm:text-sm text-on-background focus:outline-none focus:border-primary cursor-pointer shadow-sm"
                >
                    <option value="latest">Terbaru</option>
                    <option value="most_copied">Paling Sering Disalin 🔥</option>
                    <option value="title">Judul (A-Z)</option>
                </select>
            </div>
        </div>

        <!-- Active Filter Indicator & Count -->
        <div class="flex items-center justify-between text-xs text-ink-muted pt-2 border-t border-hairline">
            <span>
                Menampilkan <strong class="text-on-background">{{ $this->snippets->count() }}</strong> snippet
                @if($search)
                    untuk pencarian "<span class="text-primary font-semibold">{{ $search }}</span>"
                @endif
            </span>

            @if($search || $language !== 'all' || $difficulty !== 'all' || $sortBy !== 'latest')
                <button 
                    wire:click="resetFilters" 
                    type="button" 
                    class="text-primary hover:underline font-semibold flex items-center gap-1 cursor-pointer"
                >
                    <span class="material-symbols-outlined text-sm">refresh</span>
                    <span>Reset Semua Filter</span>
                </button>
            @endif
        </div>
    </section>

    <!-- Snippets 3-Column Grid -->
    <section>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($this->snippets as $snippet)
                <x-snippet-card 
                    :id="$snippet->id"
                    :title="$snippet->title"
                    :category="$snippet->language"
                    :level="$snippet->difficulty"
                    :code="$snippet->code"
                    :tags="$snippet->tags->pluck('name')->toArray()"
                />
            @empty
                <div class="col-span-full py-16 text-center rounded-xl border border-dashed border-outline-variant bg-canvas p-8">
                    <span class="material-symbols-outlined text-4xl text-ink-muted mb-2">search_off</span>
                    <h3 class="text-base font-bold text-on-background">Tidak ada snippet yang cocok</h3>
                    <p class="text-xs text-ink-muted mt-1 max-w-sm mx-auto">
                        Coba gunakan kata kunci pencarian yang berbeda atau reset filter bahasa dan tingkat kesulitan.
                    </p>
                    <button 
                        wire:click="resetFilters" 
                        class="mt-4 px-4 py-2 rounded-lg text-xs font-semibold text-primary bg-surface-container hover:bg-surface-container-high border border-hairline transition-colors cursor-pointer"
                    >
                        Reset Filter
                    </button>
                </div>
            @endforelse
        </div>
    </section>
</div>
