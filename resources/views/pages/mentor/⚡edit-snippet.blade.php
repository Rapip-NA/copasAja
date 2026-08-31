<?php

use App\Models\Category;
use App\Models\Snippet;
use App\Models\Tag;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.mentor')] class extends Component
{
    public string $id;
    public string $title = '';
    public string $language = 'JavaScript';
    public string $description = '';
    public string $code = '';
    public string $difficulty = 'Intermediate';
    public string $tags = '';

    public function mount(string $id): void
    {
        if (! session('is_mentor')) {
            $this->redirect('/login', navigate: true);
            return;
        }

        $snippet = Snippet::with('tags')->findOrFail($id);
        $this->id = $snippet->id;
        $this->title = $snippet->title;
        $this->language = $snippet->language;
        $this->description = $snippet->description ?? '';
        $this->code = $snippet->code;
        $this->difficulty = $snippet->difficulty ?? 'Intermediate';
        $this->tags = $snippet->tags->pluck('name')->implode(', ');
    }

    public function selectDifficulty(string $level): void
    {
        $this->difficulty = $level;
    }

    public function update(): void
    {
        $this->validate([
            'title' => 'required|min:3|max:150',
            'language' => 'required',
            'code' => 'required|min:5',
        ], [
            'title.required' => 'Judul snippet wajib diisi.',
            'title.min' => 'Judul snippet minimal 3 karakter.',
            'code.required' => 'Potongan kode wajib diisi.',
            'code.min' => 'Potongan kode minimal 5 karakter.',
        ]);

        $category = Category::firstOrCreate(
            ['name' => $this->language],
            ['slug' => Str::slug($this->language)]
        );

        $snippet = Snippet::findOrFail($this->id);
        $snippet->update([
            'category_id' => $category->id,
            'title' => $this->title,
            'language' => $this->language,
            'description' => $this->description,
            'code' => $this->code,
            'difficulty' => $this->difficulty,
        ]);

        $this->syncTags($snippet, $this->tags);

        session()->flash('success', "Snippet '{$snippet->title}' berhasil diperbarui!");
        $this->redirect('/mentor/list-snippet', navigate: true);
    }

    protected function syncTags(Snippet $snippet, string $tagsString): void
    {
        if (empty(trim($tagsString))) {
            $snippet->tags()->detach();
            return;
        }

        $tagNames = array_filter(array_map('trim', explode(',', $tagsString)));
        $tagIds = [];

        foreach ($tagNames as $name) {
            $cleanName = ltrim($name, '#');
            if (! empty($cleanName)) {
                $tag = Tag::firstOrCreate(
                    ['name' => $cleanName],
                    ['slug' => Str::slug($cleanName)]
                );
                $tagIds[] = $tag->id;
            }
        }

        $snippet->tags()->sync($tagIds);
    }
};
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-hairline">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center p-1.5 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-xl">edit_note</span>
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-on-surface">
                    Edit Snippet #{{ $id }}
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Perbarui detail informasi dan kode program snippet.
            </p>
        </div>

        <a 
            href="/mentor/list-snippet" 
            wire:navigate
            class="px-3.5 py-1.5 rounded-lg border border-hairline text-xs font-medium text-ink-muted hover:text-on-surface hover:bg-surface-container-low transition-colors flex items-center gap-1"
        >
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <!-- Form Container -->
    <div class="bg-canvas border border-hairline rounded-xl p-6 sm:p-8 shadow-sm">
        <form wire:submit="update" class="space-y-6">
            <!-- Row 1: Title & Language -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input 
                        wire:model="title"
                        id="title"
                        type="text" 
                        placeholder="e.g. Initialize Redux Store"
                        class="w-full bg-surface-container-lowest border @error('title') border-red-500 @else border-outline-variant @enderror rounded-lg px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                    />
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="language" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Language <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select 
                            wire:model="language"
                            id="language"
                            class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg pl-3.5 pr-10 py-2.5 text-sm text-on-surface appearance-none cursor-pointer focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                        >
                            @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-lg">
                            expand_more
                        </span>
                    </div>
                </div>
            </div>

            <!-- Row 2: Description -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                    Description
                </label>
                <textarea 
                    wire:model="description"
                    id="description"
                    rows="2"
                    placeholder="Jelaskan secara singkat kegunaan potongan kode ini."
                    class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-y"
                ></textarea>
            </div>

            <!-- Row 3: Code Editor Window -->
            <div class="space-y-1.5" x-data="{ copiedCode: false }">
                <div class="flex justify-between items-center">
                    <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        Code <span class="text-red-500">*</span>
                    </label>
                    <button 
                        @click="navigator.clipboard.writeText($wire.code); copiedCode = true; setTimeout(() => copiedCode = false, 2000);"
                        type="button" 
                        class="text-xs text-ink-muted hover:text-primary flex items-center gap-1 transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-sm" x-text="copiedCode ? 'check' : 'content_copy'"></span>
                        <span x-text="copiedCode ? 'Copied' : 'Copy Code'"></span>
                    </button>
                </div>

                <div class="relative rounded-lg overflow-hidden border border-outline-variant bg-[#1c1b1a] shadow-inner">
                    <div class="flex items-center justify-between bg-[#141312] border-b border-[#31302e] px-4 py-2">
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500/80"></div>
                        </div>
                        <span class="text-[11px] font-mono text-zinc-400">
                            {{ $language }}_snippet
                        </span>
                    </div>

                    <textarea 
                        wire:model="code"
                        id="code"
                        rows="11"
                        spellcheck="false"
                        placeholder="// Tulis atau tempel kode program Anda di sini..."
                        class="w-full bg-transparent text-zinc-100 font-mono text-xs sm:text-sm p-4 focus:outline-none resize-y border-none leading-relaxed"
                    ></textarea>
                </div>
                @error('code')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Row 4: Difficulty & Tags -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-2">
                        Difficulty Level
                    </label>
                    <div class="flex items-center gap-2 flex-wrap">
                        @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
                            <button 
                                wire:click="selectDifficulty('{{ $level }}')"
                                type="button"
                                class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-all cursor-pointer border {{ $difficulty === $level ? 'bg-primary/10 border-primary text-primary font-semibold' : 'bg-surface-container-low border-hairline text-ink-muted hover:bg-surface-container-high' }}"
                            >
                                {{ $level }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="tags" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Tags (pisahkan koma)
                    </label>
                    <input 
                        wire:model="tags"
                        id="tags"
                        type="text" 
                        placeholder="e.g. react, state, ui"
                        class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                    />
                </div>
            </div>

            <!-- Row 5: Actions -->
            <div class="flex flex-col sm:flex-row justify-end items-center pt-4 border-t border-hairline gap-3">
                <a 
                    href="/mentor/list-snippet"
                    wire:navigate
                    class="w-full sm:w-auto px-4 py-2.5 rounded-lg border border-hairline text-xs font-semibold text-ink-muted hover:text-on-surface hover:bg-surface-container-low transition-colors text-center"
                >
                    Batal
                </a>

                <button 
                    type="submit" 
                    class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-primary hover:bg-primary-active text-white text-xs font-semibold uppercase tracking-wider transition-colors shadow-sm flex items-center justify-center gap-1.5 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="update" class="material-symbols-outlined text-base">save</span>
                    <span wire:loading wire:target="update" class="material-symbols-outlined text-base animate-spin">progress_activity</span>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>