<?php

use App\Models\Snippet;
use Livewire\Component;

new class extends Component
{
    public Snippet $snippet;

    public function mount(string $id): void
    {
        $this->snippet = Snippet::with(['category', 'tags'])->findOrFail($id);
    }

    public function incrementCopy(): void
    {
        $this->snippet->increment('copies_count');
    }

    public function getRelatedSnippetsProperty()
    {
        return Snippet::with(['category', 'tags'])
            ->where('id', '!=', $this->snippet->id)
            ->where(function ($q) {
                $q->where('language', $this->snippet->language)
                  ->orWhere('category_id', $this->snippet->category_id);
            })
            ->where('is_published', true)
            ->take(3)
            ->get();
    }
};
?>

<div class="space-y-10" x-data="{ 
    copied: false,
    shared: false,
    copyCode() {
        const rawCode = {{ json_encode($snippet->code) }};
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(rawCode).then(() => {
                this.copied = true;
                $wire.incrementCopy();
                setTimeout(() => this.copied = false, 2000);
            }).catch(() => {
                this.fallbackCopy(rawCode);
            });
        } else {
            this.fallbackCopy(rawCode);
        }
    },
    fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.left = '-999999px';
        textarea.style.top = '-999999px';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        try {
            document.execCommand('copy');
            this.copied = true;
            $wire.incrementCopy();
            setTimeout(() => this.copied = false, 2000);
        } catch (err) {
            console.error('Fallback copy failed', err);
        }
        document.body.removeChild(textarea);
    },
    shareSnippet() {
        const url = window.location.href;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(() => {
                this.shared = true;
                setTimeout(() => this.shared = false, 2000);
            });
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = url;
            textarea.style.position = 'fixed';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            this.shared = true;
            setTimeout(() => this.shared = false, 2000);
        }
    }
}">
    <!-- Breadcrumbs Navigation -->
    <nav class="flex items-center gap-2 text-xs text-ink-muted">
        <a href="/" wire:navigate class="hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">home</span>
            <span>Home</span>
        </a>
        <span class="material-symbols-outlined text-xs text-outline-variant">chevron_right</span>
        <a href="/browse?lang={{ urlencode($snippet->language) }}" wire:navigate class="hover:text-primary transition-colors">
            {{ $snippet->language }}
        </a>
        <span class="material-symbols-outlined text-xs text-outline-variant">chevron_right</span>
        <span class="text-on-background font-medium truncate max-w-xs">{{ $snippet->title }}</span>
    </nav>

    <!-- Header Section (Google Stitch Snippet Detail) -->
    <section class="flex flex-col lg:flex-row lg:items-start justify-between gap-6 pb-6 border-b border-hairline">
        <div class="space-y-3 max-w-3xl">
            <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-on-background">
                {{ $snippet->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-3 text-xs">
                <a 
                    href="/browse?lang={{ urlencode($snippet->language) }}" 
                    wire:navigate
                    class="bg-surface-container-high hover:bg-primary/10 hover:text-primary px-3 py-1 rounded-md font-semibold text-ink-muted border border-hairline transition-colors"
                >
                    {{ $snippet->language }}
                </a>

                <span class="px-2.5 py-1 rounded-md font-medium {{ $snippet->difficulty === 'Beginner' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($snippet->difficulty === 'Advanced' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                    Level: {{ $snippet->difficulty }}
                </span>

                <span class="text-ink-muted flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">schedule</span>
                    <span>Diperbarui {{ $snippet->updated_at->diffForHumans() }}</span>
                </span>

                <span class="text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-200 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[13px]">content_copy</span>
                    <span>{{ number_format($snippet->copies_count) }} kali disalin</span>
                </span>
            </div>

            @if($snippet->description)
                <p class="text-sm sm:text-base text-ink-muted leading-relaxed pt-1">
                    {{ $snippet->description }}
                </p>
            @endif
        </div>

        <!-- Action CTA Buttons -->
        <div class="flex items-center gap-3 shrink-0">
            <!-- Main Copy Code Button -->
            <button 
                @click="copyCode"
                type="button" 
                class="px-5 py-2.5 rounded-lg border text-xs sm:text-sm font-semibold flex items-center gap-2 transition-all shadow-sm cursor-pointer"
                :class="copied ? '!bg-emerald-600 !border-emerald-600 text-white shadow-md' : 'bg-primary hover:bg-primary-active border-primary text-white'"
            >
                <span class="material-symbols-outlined text-base" x-text="copied ? 'check' : 'content_copy'"></span>
                <span x-text="copied ? 'Copied' : 'Copy Code'"></span>
            </button>

            <!-- Share Button -->
            <button 
                @click="shareSnippet"
                type="button" 
                class="px-4 py-2.5 rounded-lg border border-outline-variant bg-canvas text-on-background hover:bg-surface-container-low text-xs sm:text-sm font-semibold flex items-center gap-1.5 transition-colors cursor-pointer shadow-sm"
                title="Salin tautan snippet"
            >
                <span class="material-symbols-outlined text-base" x-text="shared ? 'check' : 'share'"></span>
                <span x-text="shared ? 'Tautan Disalin!' : 'Bagikan'"></span>
            </button>
        </div>
    </section>

    <!-- Code Editor Section (Google Stitch Code Block Design) -->
    <section class="bg-canvas border border-hairline rounded-xl overflow-hidden shadow-sm">
        <!-- Editor Header Bar -->
        <div class="bg-surface-container-low border-b border-hairline px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                <div class="w-3 h-3 rounded-full bg-emerald-500/80"></div>
                <span class="ml-3 font-mono text-xs text-ink-muted">
                    snippet.{{ strtolower($snippet->language) }}
                </span>
            </div>

            <!-- Code Window Copy Button -->
            <button 
                @click="copyCode"
                type="button" 
                class="px-2.5 py-1 rounded text-xs font-semibold flex items-center gap-1.5 transition-all cursor-pointer border"
                :class="copied ? '!bg-emerald-600 !text-white !border-emerald-600' : 'bg-canvas text-ink-muted hover:text-primary border-hairline shadow-sm'"
            >
                <span class="material-symbols-outlined text-sm" x-text="copied ? 'check' : 'content_copy'"></span>
                <span x-text="copied ? 'Copied' : 'Copy'"></span>
            </button>
        </div>

        <!-- Code Block Content -->
        <div class="p-6 overflow-x-auto bg-[#faf8f5]">
            <pre class="font-mono text-sm sm:text-base text-ink-primary leading-relaxed"><code>{{ $snippet->code }}</code></pre>
        </div>
    </section>

    <!-- Tags & Metadata Section -->
    @if($snippet->tags->count() > 0)
        <section class="flex flex-wrap items-center gap-2 pt-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted mr-1">Tags:</span>
            @foreach($snippet->tags as $tag)
                <a 
                    href="/browse?q={{ urlencode($tag->name) }}" 
                    wire:navigate
                    class="px-3 py-1 rounded-md text-xs font-mono bg-surface-container text-ink-muted hover:text-primary hover:bg-surface-container-high border border-hairline transition-colors"
                >
                    #{{ $tag->name }}
                </a>
            @endforeach
        </section>
    @endif

    <!-- Related Snippets Section -->
    @if($this->relatedSnippets->count() > 0)
        <section class="pt-8 border-t border-hairline space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-on-background">
                        Snippet Terkait Lainnya
                    </h2>
                    <p class="text-xs text-ink-muted mt-0.5">Potongan kode serupa dalam kategori {{ $snippet->language }}.</p>
                </div>

                <a 
                    href="/browse?lang={{ urlencode($snippet->language) }}" 
                    wire:navigate
                    class="text-xs text-primary font-semibold hover:underline flex items-center gap-1"
                >
                    <span>Lihat Semua {{ $snippet->language }}</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($this->relatedSnippets as $rel)
                    <x-snippet-card 
                        :id="$rel->id"
                        :title="$rel->title"
                        :category="$rel->language"
                        :level="$rel->difficulty"
                        :code="$rel->code"
                        :tags="$rel->tags->pluck('name')->toArray()"
                    />
                @endforeach
            </div>
        </section>
    @endif
</div>
