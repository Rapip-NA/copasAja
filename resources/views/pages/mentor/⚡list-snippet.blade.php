<?php

use App\Models\Snippet;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.mentor')] class extends Component
{
    public string $searchSnippet = '';
    public string $filterLanguage = 'all';
    public string $sortBy = 'latest'; // 'latest', 'most_copied', 'title'

    public ?string $successMessage = null;

    public function mount(): void
    {
        if (! session('is_mentor')) {
            $this->redirect('/login', navigate: true);
            return;
        }

        if (session()->has('success')) {
            $this->successMessage = session('success');
        }
    }

    public function getSnippetsProperty()
    {
        return Snippet::with(['category', 'tags'])
            ->when($this->searchSnippet, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', "%{$this->searchSnippet}%")
                      ->orWhere('language', 'like', "%{$this->searchSnippet}%")
                      ->orWhere('description', 'like', "%{$this->searchSnippet}%")
                      ->orWhereHas('tags', function ($tq) {
                          $tq->where('name', 'like', "%{$this->searchSnippet}%");
                      });
                });
            })
            ->when($this->filterLanguage !== 'all', function ($query) {
                $query->where('language', $this->filterLanguage);
            })
            ->when($this->sortBy === 'latest', fn($q) => $q->latest())
            ->when($this->sortBy === 'most_copied', fn($q) => $q->orderByDesc('copies_count'))
            ->when($this->sortBy === 'title', fn($q) => $q->orderBy('title', 'asc'))
            ->get();
    }

    public function deleteSnippet(string $id): void
    {
        $snippet = Snippet::find($id);
        if ($snippet) {
            $title = $snippet->title;
            $snippet->delete();
            $this->successMessage = "Snippet '{$title}' berhasil dihapus dari database.";
        }
    }
};
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-hairline">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center p-1.5 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-xl">format_list_bulleted</span>
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-on-surface">
                    Daftar & Kelola Snippet
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Semua snippet yang aktif dan tersimpan di database publik.
            </p>
        </div>

        <a 
            href="/mentor/create" 
            wire:navigate
            class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-active text-white text-xs font-semibold uppercase tracking-wider transition-colors shadow-sm flex items-center gap-1.5 self-start sm:self-auto"
        >
            <span class="material-symbols-outlined text-base">add</span>
            <span>Tambah Snippet</span>
        </a>
    </div>

    <!-- Alert Flash Banner -->
    @if($successMessage)
        <div 
            x-data="{ show: true }" 
            x-show="show" 
            x-init="setTimeout(() => show = false, 4000)"
            class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm"
        >
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                <span class="font-medium">{{ $successMessage }}</span>
            </div>
            <button @click="show = false" type="button" class="text-emerald-600 hover:text-emerald-800">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    @endif

    <!-- Header Filter Bar -->
    <div class="bg-canvas border border-hairline rounded-xl p-4 sm:p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search Input -->
        <div class="relative flex-1 max-w-md">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-lg pointer-events-none">
                search
            </span>
            <input 
                wire:model.live.debounce.250ms="searchSnippet"
                type="text" 
                placeholder="Cari snippet berdasarkan judul, bahasa, atau tag..."
                class="w-full pl-10 pr-4 py-2 text-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:outline-none focus:border-primary text-on-surface"
            />
        </div>

        <!-- Dropdown Filters & Actions -->
        <div class="flex items-center gap-3 flex-wrap">
            <!-- Language Filter -->
            <select 
                wire:model.live="filterLanguage"
                class="pl-3 pr-8 py-2 text-xs font-medium bg-surface-container-lowest border border-outline-variant rounded-lg text-on-surface focus:outline-none focus:border-primary cursor-pointer"
            >
                <option value="all">Semua Bahasa</option>
                <option value="HTML">HTML</option>
                <option value="CSS">CSS</option>
                <option value="JavaScript">JavaScript</option>
                <option value="PHP">PHP</option>
                <option value="Laravel">Laravel</option>
                <option value="SQL">SQL</option>
                <option value="Python">Python</option>
                <option value="Dart">Dart</option>
                <option value="Go">Go</option>
            </select>

            <!-- Sort By -->
            <select 
                wire:model.live="sortBy"
                class="pl-3 pr-8 py-2 text-xs font-medium bg-surface-container-lowest border border-outline-variant rounded-lg text-on-surface focus:outline-none focus:border-primary cursor-pointer"
            >
                <option value="latest">Terbaru</option>
                <option value="most_copied">Paling Sering Disalin 🔥</option>
                <option value="title">Judul (A-Z)</option>
            </select>
        </div>
    </div>

    <!-- Snippets Table -->
    <div class="bg-canvas border border-hairline rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-on-surface">
                <thead class="bg-surface-container-low text-xs font-semibold uppercase tracking-wider text-ink-muted border-b border-hairline">
                    <tr>
                        <th scope="col" class="px-6 py-3.5">Judul Snippet</th>
                        <th scope="col" class="px-4 py-3.5">Bahasa</th>
                        <th scope="col" class="px-4 py-3.5">Difficulty</th>
                        <th scope="col" class="px-4 py-3.5 text-center">Total Copas</th>
                        <th scope="col" class="px-4 py-3.5">Terakhir Update</th>
                        <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse($this->snippets as $snippet)
                        <tr class="hover:bg-surface-container-lowest transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-on-surface group-hover:text-primary transition-colors">
                                    {{ $snippet->title }}
                                </div>
                                <p class="text-xs text-ink-muted line-clamp-1 mt-0.5">
                                    {{ $snippet->description ?: 'Tidak ada deskripsi.' }}
                                </p>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="bg-surface-container px-2 py-0.5 rounded text-xs font-medium text-ink-muted border border-hairline">
                                    {{ $snippet->language }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $snippet->difficulty === 'Beginner' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($snippet->difficulty === 'Advanced' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                    {{ $snippet->difficulty }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center gap-1 font-bold text-xs text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-200">
                                    <span class="material-symbols-outlined text-[13px]">content_copy</span>
                                    <span>{{ number_format($snippet->copies_count) }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-xs text-ink-muted">
                                {{ $snippet->updated_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-2">
                                    <a 
                                        href="/mentor/edit/{{ $snippet->id }}" 
                                        wire:navigate
                                        class="px-2.5 py-1.5 rounded-md border border-hairline text-on-surface hover:text-primary hover:bg-surface-container-low transition-colors flex items-center gap-1"
                                        title="Edit Snippet"
                                    >
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <button 
                                        wire:click="deleteSnippet({{ $snippet->id }})"
                                        wire:confirm="Yakin ingin menghapus snippet '{{ $snippet->title }}'?"
                                        type="button" 
                                        class="px-2.5 py-1.5 rounded-md border border-red-200 text-red-600 hover:bg-red-50 transition-colors flex items-center gap-1 cursor-pointer"
                                        title="Hapus"
                                    >
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-xs text-ink-muted">
                                <span class="material-symbols-outlined text-3xl text-ink-muted mb-1 block">search_off</span>
                                <span>Tidak ada snippet yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
