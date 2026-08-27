@props([
    'id' => null,
    'title',
    'category' => 'HTML',
    'level' => 'Beginner',
    'code' => '',
    'tags' => ['html', 'beginner'],
])

<div 
    x-data="{ 
        copied: false,
        copyCode() {
            const rawCode = {{ json_encode($code) }};
            navigator.clipboard.writeText(rawCode).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            });
        }
    }"
    class="bg-canvas border border-hairline rounded-xl p-5 hover:border-outline-variant hover:shadow-md transition-all duration-200 flex flex-col justify-between group relative h-full"
>
    <!-- Card Header -->
    <div class="mb-3">
        <div class="flex items-center justify-between gap-2 mb-2">
            <div class="flex items-center gap-2">
                <a href="/browse?lang={{ urlencode($category) }}" wire:navigate class="text-xs font-semibold text-ink-muted bg-surface-container hover:bg-surface-container-high px-2 py-0.5 rounded border border-hairline transition-colors">
                    {{ $category }}
                </a>
                <span class="text-[11px] font-medium text-ink-muted bg-surface-container-low px-2 py-0.5 rounded border border-hairline">
                    {{ $level }}
                </span>
            </div>

            @if($id)
                <a 
                    href="/snippets/{{ $id }}" 
                    wire:navigate 
                    class="text-ink-muted hover:text-primary p-1 rounded transition-colors opacity-0 group-hover:opacity-100"
                    title="Buka Detail Snippet"
                >
                    <span class="material-symbols-outlined text-base">open_in_new</span>
                </a>
            @endif
        </div>

        <h3 class="text-base font-bold text-on-background line-clamp-1 group-hover:text-primary transition-colors">
            @if($id)
                <a href="/snippets/{{ $id }}" wire:navigate class="hover:underline">
                    {{ $title }}
                </a>
            @else
                {{ $title }}
            @endif
        </h3>
    </div>

    <!-- Compact Code Block Preview Container (Fixed Rectangular Height) -->
    <div class="bg-surface-container-lowest border border-hairline rounded-lg relative overflow-hidden my-auto group/code">
        <!-- Floating Copy Button -->
        <button 
            @click="copyCode"
            aria-label="Copy code" 
            type="button"
            class="absolute top-2 right-2 flex items-center gap-1 px-2 py-0.5 bg-canvas/90 backdrop-blur border border-hairline rounded text-[11px] text-ink-muted hover:text-primary shadow-sm transition-all z-10 cursor-pointer"
            :class="copied ? '!bg-emerald-500 !text-white !border-emerald-600' : ''"
        >
            <template x-if="!copied">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">content_copy</span>
                    <span>Copy</span>
                </span>
            </template>
            <template x-if="copied">
                <span class="flex items-center gap-1 font-semibold">
                    <span class="material-symbols-outlined text-xs">check</span>
                    <span>Copied!</span>
                </span>
            </template>
        </button>

        <!-- Compact 3-line Code Preview -->
        <div class="h-24 p-3.5 overflow-hidden relative font-mono text-xs text-ink-primary leading-relaxed select-none">
            <pre class="m-0 overflow-hidden line-clamp-3"><code>{{ $code }}</code></pre>
            
            <!-- Bottom Soft Fade Gradient Overlay -->
            <div class="pointer-events-none absolute bottom-0 inset-x-0 h-10 bg-gradient-to-t from-surface-container-lowest via-surface-container-lowest/70 to-transparent"></div>
        </div>
    </div>

    <!-- Tags & Detail Action Footer -->
    <div class="mt-3 pt-2 border-t border-hairline text-xs font-mono flex items-center justify-between gap-2">
        <div class="flex flex-wrap gap-1.5 line-clamp-1 overflow-hidden text-[11px] text-ink-faint">
            @foreach((array)$tags as $t)
                <a href="/browse?q={{ urlencode(trim($t, '#')) }}" wire:navigate class="hover:text-primary transition-colors">
                    #{{ trim($t, '#') }}
                </a>
            @endforeach
        </div>

        @if($id)
            <a 
                href="/snippets/{{ $id }}" 
                wire:navigate 
                class="text-xs text-primary font-sans font-semibold hover:underline flex items-center gap-0.5 shrink-0"
            >
                <span>Lihat Full Code</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
            </a>
        @endif
    </div>
</div>
