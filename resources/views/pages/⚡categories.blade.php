<?php

use App\Models\Category;
use Livewire\Component;

new class extends Component
{
    public string $search = '';

    public function getCategoriesProperty()
    {
        return Category::withCount('snippets')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%");
            })
            ->orderByDesc('snippets_count')
            ->get();
    }

    public function getCategoryIcon(Category $category): string
    {
        if (! empty($category->icon)) {
            return $category->icon;
        }

        return match (strtoupper($category->name)) {
            'HTML' => 'html',
            'CSS' => 'css',
            'JAVASCRIPT' => 'javascript',
            'TYPESCRIPT' => 'code_blocks',
            'PHP' => 'php',
            'LARAVEL' => 'data_object',
            'SQL' => 'database',
            'PYTHON' => 'terminal',
            'DART' => 'code',
            'GO' => 'memory',
            default => 'category',
        };
    }
};
?>

<div class="space-y-8">
    <!-- Header Section (Google Stitch CodeShelf Categories Design) -->
    <header class="text-center sm:text-left pb-2">
        <span class="bg-surface-container text-ink-muted px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-3 inline-block border border-hairline">
            Tech Taxonomy
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-on-background mb-2">
            Categories
        </h1>
        <p class="text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
            Jelajahi koleksi snippet kode yang dikelompokkan rapi berdasarkan teknologi, bahasa, dan framework.
        </p>
    </header>

    <!-- Search / Filter Category Bar -->
    <section class="max-w-xl">
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline-variant pointer-events-none">
                search
            </span>
            <input 
                wire:model.live.debounce.200ms="search"
                type="text" 
                placeholder="Cari kategori atau teknologi..."
                class="w-full pl-11 pr-10 py-3 bg-canvas border border-outline-variant rounded-lg text-sm text-on-background placeholder-ink-muted focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary shadow-sm transition-all"
            />
            @if($search)
                <button 
                    wire:click="$set('search', '')" 
                    type="button" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted hover:text-on-background p-1"
                >
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            @endif
        </div>
    </section>

    <!-- 4-Column Category Grid (Google Stitch Specifications) -->
    <section>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($this->categories as $category)
                <a 
                    href="/browse?lang={{ urlencode($category->name) }}"
                    wire:navigate
                    class="group bg-canvas border border-hairline rounded-xl p-6 hover:shadow-md hover:border-outline-variant transition-all duration-200 flex flex-col h-full relative"
                >
                    <!-- Category Icon Container -->
                    <div class="w-12 h-12 bg-surface-container-low border border-hairline rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary/10 group-hover:border-primary/20 transition-colors overflow-hidden p-1.5">
                        @if($category->icon_image)
                            <img src="{{ asset('storage/' . $category->icon_image) }}" class="w-full h-full object-contain" alt="{{ $category->name }}" />
                        @else
                            <span class="material-symbols-outlined text-primary text-3xl">
                                {{ $this->getCategoryIcon($category) }}
                            </span>
                        @endif
                    </div>

                    <!-- Category Title -->
                    <h3 class="text-lg font-bold text-on-background mb-1.5 group-hover:text-primary transition-colors">
                        {{ $category->name }}
                    </h3>

                    <!-- Category Description -->
                    <p class="text-xs text-ink-muted line-clamp-2 mb-4 flex-grow leading-relaxed">
                        {{ $category->description ?: 'Koleksi potongan kode dan utilitas siap pakai untuk ' . $category->name . '.' }}
                    </p>

                    <!-- Snippets Count Badge -->
                    <div class="inline-flex items-center gap-1.5 bg-surface-container px-3 py-1 rounded-full w-fit mt-auto border border-hairline">
                        <span class="text-xs font-semibold text-ink-muted">
                            {{ $category->snippets_count }} {{ Str::plural('Snippet', $category->snippets_count) }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center rounded-xl border border-dashed border-outline-variant bg-canvas p-8">
                    <span class="material-symbols-outlined text-4xl text-ink-muted mb-2">search_off</span>
                    <h3 class="text-base font-bold text-on-background">Kategori tidak ditemukan</h3>
                    <p class="text-xs text-ink-muted mt-1">Coba gunakan nama teknologi lain atau reset pencarian.</p>
                    <button 
                        wire:click="$set('search', '')" 
                        class="mt-4 px-4 py-2 rounded-lg text-xs font-semibold text-primary bg-surface-container hover:bg-surface-container-high border border-hairline transition-colors cursor-pointer"
                    >
                        Reset Pencarian
                    </button>
                </div>
            @endforelse
        </div>
    </section>
</div>
