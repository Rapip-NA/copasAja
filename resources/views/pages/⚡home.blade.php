<?php

use App\Models\Category;
use App\Models\Snippet;
use Livewire\Component;

new class extends Component
{
    public string $search = '';
    public string $selectedCategory = 'all';

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $category;
    }

    public function getCategoriesProperty()
    {
        return Category::orderBy('name')->get();
    }

    public function getSnippetsProperty()
    {
        return Snippet::with(['category', 'tags'])
            ->where('is_published', true)
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->where(function ($q) {
                    $q->where('language', $this->selectedCategory)
                      ->orWhereHas('category', function ($cq) {
                          $cq->where('name', $this->selectedCategory);
                      });
                });
            })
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
            ->latest()
            ->get();
    }
};
?>

<div>
    <!-- Hero Section (From Google Stitch CodeShelf Light Design) -->
    <section class="flex flex-col items-center justify-center text-center py-10 sm:py-16 mb-8">
        <span class="bg-surface-container text-ink-muted px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-4 inline-block border border-hairline">
            Internal Class Library
        </span>
        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-on-background mb-4">
            Find. Learn. Copy. Code.
        </h1>
        <p class="text-base sm:text-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
            Temukan potongan kode yang dibagikan di kelas kami, terorganisir dengan rapi dan siap disalin langsung ke proyek Anda.
        </p>
    </section>

    <!-- Search & Filter Section (From Google Stitch CodeShelf Light Design) -->
    <section id="search" class="max-w-3xl mx-auto mb-12 sm:mb-16">
        <div class="relative flex items-center">
            <span class="material-symbols-outlined absolute left-4 text-outline-variant pointer-events-none">
                search
            </span>
            <input 
                wire:model.live.debounce.250ms="search"
                type="text" 
                placeholder="Search snippets, languages, tags..." 
                class="w-full pl-12 pr-20 py-3.5 sm:py-4 rounded-lg border border-outline-variant bg-canvas text-on-background placeholder-ink-muted focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm sm:text-base shadow-sm transition-all"
            />
            <div class="absolute right-4 flex items-center gap-1">
                <kbd class="px-2 py-0.5 bg-surface-container text-ink-muted rounded font-mono text-[11px] border border-hairline">Ctrl</kbd>
                <kbd class="px-2 py-0.5 bg-surface-container text-ink-muted rounded font-mono text-[11px] border border-hairline">K</kbd>
            </div>
        </div>

        <!-- Dynamic Filter Pills (From Mentor Categories Database) -->
        <div id="kategori" class="flex flex-wrap justify-center gap-2 mt-4 sm:mt-6">
            <button 
                wire:click="selectCategory('all')"
                type="button"
                class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-colors border cursor-pointer {{ $selectedCategory === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-surface-container text-ink-muted hover:bg-surface-container-high border-hairline' }}"
            >
                All
            </button>

            @foreach($this->categories as $category)
                <button 
                    wire:click="selectCategory('{{ $category->name }}')"
                    type="button"
                    class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-colors border cursor-pointer {{ $selectedCategory === $category->name ? 'bg-primary text-white border-primary shadow-sm' : 'bg-surface-container text-ink-muted hover:bg-surface-container-high border-hairline' }}"
                >
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- Popular Snippets Section (From Google Stitch CodeShelf Light Design) -->
    <section id="snippets" class="mt-8 sm:mt-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl sm:text-2xl font-bold text-on-background">
                Popular Snippets
            </h2>
            <span class="text-xs text-ink-muted">
                Menampilkan {{ $this->snippets->count() }} snippet
            </span>
        </div>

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
                <div class="col-span-full py-16 text-center rounded-lg border border-dashed border-outline-variant bg-canvas">
                    <span class="material-symbols-outlined text-4xl text-ink-muted mb-2">search_off</span>
                    <h3 class="text-base font-semibold text-on-background">Snippet tidak ditemukan</h3>
                    <p class="text-xs text-ink-muted mt-1">Coba gunakan kata kunci pencarian atau kategori lain.</p>
                    <button 
                        wire:click="$set('search', ''); $set('selectedCategory', 'all');" 
                        class="mt-4 px-3 py-1.5 rounded-lg text-xs font-semibold text-primary bg-surface-container hover:underline border border-hairline cursor-pointer"
                    >
                        Reset Filter
                    </button>
                </div>
            @endforelse
        </div>
    </section>
</div>