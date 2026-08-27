<?php

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('components.layouts.mentor')] class extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public string $name = '';
    public string $iconType = 'material'; // 'material' or 'upload'
    public string $icon = 'code';
    public $iconFile = null;
    public ?string $existingIconImage = null;
    public string $description = '';

    public string $search = '';
    public ?string $successMessage = null;

    public function mount(): void
    {
        if (! session('is_mentor')) {
            $this->redirect('/login', navigate: true);
            return;
        }
    }

    public function getCategoriesProperty()
    {
        return Category::withCount('snippets')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%");
            })
            ->orderBy('name')
            ->get();
    }

    public function selectIcon(string $iconName): void
    {
        $this->icon = $iconName;
        $this->iconType = 'material';
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|min:2|max:50|unique:categories,name,' . $this->editingId,
            'icon' => 'nullable|max:50',
            'iconFile' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'description' => 'nullable|max:255',
        ], [
            'name.required' => 'Nama bahasa / kategori wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'name.unique' => 'Bahasa / kategori dengan nama ini sudah ada.',
            'iconFile.image' => 'Berkas harus berupa gambar atau SVG.',
            'iconFile.mimes' => 'Format file yang didukung: SVG, PNG, JPG, JPEG, WebP.',
            'iconFile.max' => 'Ukuran file maksimal 2MB.',
        ]);

        $uploadedIconPath = $this->existingIconImage;
        if ($this->iconFile) {
            $uploadedIconPath = $this->iconFile->store('categories', 'public');
        }

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update([
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'icon' => $this->iconType === 'material' ? ($this->icon ?: 'code') : null,
                'icon_image' => $this->iconType === 'upload' ? $uploadedIconPath : null,
                'description' => $this->description,
            ]);

            $this->successMessage = "Bahasa/Kategori '{$this->name}' berhasil diperbarui!";
        } else {
            $category = Category::create([
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'icon' => $this->iconType === 'material' ? ($this->icon ?: 'code') : null,
                'icon_image' => $this->iconType === 'upload' ? $uploadedIconPath : null,
                'description' => $this->description,
            ]);

            $this->successMessage = "Bahasa/Kategori baru '{$this->name}' berhasil ditambahkan!";
        }

        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->icon = $category->icon ?: 'code';
        $this->existingIconImage = $category->icon_image;
        $this->iconFile = null;
        $this->iconType = ! empty($category->icon_image) ? 'upload' : 'material';
        $this->description = $category->description ?? '';
        $this->successMessage = null;
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->iconType = 'material';
        $this->icon = 'code';
        $this->iconFile = null;
        $this->existingIconImage = null;
        $this->description = '';
    }

    public function delete(int $id): void
    {
        $category = Category::withCount('snippets')->findOrFail($id);
        $name = $category->name;

        if ($category->icon_image && Storage::disk('public')->exists($category->icon_image)) {
            Storage::disk('public')->delete($category->icon_image);
        }

        $category->delete();

        if ($this->editingId === $id) {
            $this->cancelEdit();
        }

        $this->successMessage = "Bahasa/Kategori '{$name}' berhasil dihapus.";
    }

    public function removeUploadedIcon(): void
    {
        $this->existingIconImage = null;
        $this->iconFile = null;
    }

    public function getCategoryIcon(Category $cat): string
    {
        if (! empty($cat->icon)) {
            return $cat->icon;
        }

        return match (strtoupper($cat->name)) {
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
            default => 'code',
        };
    }
};
?>

<div class="space-y-8">
    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-hairline">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center p-1.5 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-xl">category</span>
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-on-surface">
                    Kelola Bahasa Pemrograman & Kategori
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                Atur daftar teknologi, bahasa, ikon material atau upload logo kustom.
            </p>
        </div>

        <a 
            href="/categories" 
            target="_blank"
            class="px-3.5 py-1.5 rounded-lg border border-hairline text-xs font-medium text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-colors flex items-center gap-1 self-start sm:self-auto"
        >
            <span class="material-symbols-outlined text-sm">open_in_new</span>
            <span>Lihat Halaman Kategori Publik</span>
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

    <!-- 2-Column CRUD Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Create / Edit Language Form (5 Columns) -->
        <section class="lg:col-span-5 bg-canvas border border-hairline rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-hairline">
                <h2 class="text-base sm:text-lg font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-xl">
                        {{ $editingId ? 'edit_note' : 'add_circle' }}
                    </span>
                    <span>{{ $editingId ? 'Edit Bahasa / Kategori' : 'Tambah Bahasa Baru' }}</span>
                </h2>
                @if($editingId)
                    <button 
                        wire:click="cancelEdit" 
                        type="button" 
                        class="text-xs text-primary hover:underline flex items-center gap-1 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-sm">cancel</span>
                        <span>Batal</span>
                    </button>
                @endif
            </div>

            <form wire:submit="save" class="space-y-5">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Nama Bahasa / Framework <span class="text-red-500">*</span>
                    </label>
                    <input 
                        wire:model="name"
                        id="name"
                        type="text" 
                        placeholder="e.g. Rust, Kotlin, Vue.js, Ruby, Flutter"
                        class="w-full bg-surface-container-lowest border @error('name') border-red-500 @else border-outline-variant @enderror rounded-lg px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                    />
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icon Mode Selector (Material Icon vs Upload Icon) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">
                            Pilihan Ikon / Logo
                        </label>
                        
                        <!-- Toggle Buttons -->
                        <div class="inline-flex p-0.5 rounded-lg bg-surface-container-low border border-hairline text-xs">
                            <button 
                                wire:click="$set('iconType', 'material')" 
                                type="button" 
                                class="px-2.5 py-1 rounded-md text-[11px] font-semibold transition-all cursor-pointer {{ $iconType === 'material' ? 'bg-canvas text-primary shadow-sm' : 'text-ink-muted hover:text-on-surface' }}"
                            >
                                Ikon Material
                            </button>
                            <button 
                                wire:click="$set('iconType', 'upload')" 
                                type="button" 
                                class="px-2.5 py-1 rounded-md text-[11px] font-semibold transition-all cursor-pointer {{ $iconType === 'upload' ? 'bg-canvas text-primary shadow-sm' : 'text-ink-muted hover:text-on-surface' }}"
                            >
                                Upload Berkas
                            </button>
                        </div>
                    </div>

                    <!-- Option 1: Material Symbols Selector -->
                    @if($iconType === 'material')
                        <div class="space-y-2">
                            @php
                                $iconPresets = [
                                    'code' => 'Code',
                                    'terminal' => 'Terminal',
                                    'data_object' => 'Object',
                                    'database' => 'Database',
                                    'javascript' => 'JS',
                                    'php' => 'PHP',
                                    'html' => 'HTML',
                                    'css' => 'CSS',
                                    'memory' => 'Memory',
                                    'api' => 'API',
                                    'hub' => 'Hub',
                                    'developer_board' => 'Board',
                                ];
                            @endphp

                            <div class="grid grid-cols-4 gap-2">
                                @foreach($iconPresets as $iKey => $iLabel)
                                    <button 
                                        wire:click="selectIcon('{{ $iKey }}')"
                                        type="button" 
                                        class="flex flex-col items-center justify-center p-2 rounded-lg border text-xs transition-all cursor-pointer {{ $icon === $iKey ? 'bg-primary/10 border-primary text-primary font-bold shadow-sm' : 'bg-surface-container-low border-hairline text-ink-muted hover:bg-surface-container-high' }}"
                                    >
                                        <span class="material-symbols-outlined text-lg">{{ $iKey }}</span>
                                        <span class="text-[10px] mt-0.5">{{ $iLabel }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <input 
                                wire:model="icon" 
                                type="text" 
                                placeholder="Atau ketik nama Material Symbol kustom (misal: terminal)"
                                class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary"
                            />
                        </div>
                    @endif

                    <!-- Option 2: File Upload (SVG / PNG / WebP) -->
                    @if($iconType === 'upload')
                        <div class="space-y-3">
                            <div class="border-2 border-dashed border-outline-variant rounded-xl p-4 text-center bg-surface-container-lowest hover:bg-surface-container-low transition-colors relative">
                                <input 
                                    wire:model="iconFile" 
                                    type="file" 
                                    id="iconFile"
                                    accept=".svg,.png,.jpg,.jpeg,.webp" 
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                />

                                @if($iconFile)
                                    <div class="flex flex-col items-center gap-1.5 py-1">
                                        <div class="w-12 h-12 rounded-lg bg-surface-container-low border border-hairline flex items-center justify-center overflow-hidden p-1 shadow-sm">
                                            <img src="{{ $iconFile->temporaryUrl() }}" class="w-full h-full object-contain" alt="Preview" />
                                        </div>
                                        <p class="text-xs font-semibold text-emerald-600">Berkas terpilih: {{ $iconFile->getClientOriginalName() }}</p>
                                        <span class="text-[10px] text-ink-muted">Klik untuk mengganti gambar</span>
                                    </div>
                                @elseif($existingIconImage)
                                    <div class="flex flex-col items-center gap-1.5 py-1">
                                        <div class="w-12 h-12 rounded-lg bg-surface-container-low border border-hairline flex items-center justify-center overflow-hidden p-1 shadow-sm">
                                            <img src="{{ asset('storage/' . $existingIconImage) }}" class="w-full h-full object-contain" alt="Current Icon" />
                                        </div>
                                        <p class="text-xs font-semibold text-primary">Ikon saat ini aktif</p>
                                        <span class="text-[10px] text-ink-muted">Klik untuk mengunggah berkas baru</span>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center gap-1.5 py-2">
                                        <span class="material-symbols-outlined text-3xl text-primary">upload_file</span>
                                        <p class="text-xs font-semibold text-on-surface">Pilih atau Seret Berkas Ikon</p>
                                        <span class="text-[11px] text-ink-muted">Format didukung: SVG, PNG, WebP (Maks 2MB)</span>
                                    </div>
                                @endif

                                <div wire:loading wire:target="iconFile" class="text-xs text-primary font-medium mt-1">
                                    Mengunggah berkas...
                                </div>
                            </div>

                            @error('iconFile')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Deskripsi Singkat
                    </label>
                    <textarea 
                        wire:model="description"
                        id="description"
                        rows="3"
                        placeholder="Jelaskan jenis kode atau fungsi kategori ini."
                        class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-y"
                    ></textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Submit Button -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-hairline">
                    @if($editingId)
                        <button 
                            wire:click="cancelEdit"
                            type="button" 
                            class="px-4 py-2 rounded-lg border border-hairline text-xs font-semibold text-ink-muted hover:text-on-surface hover:bg-surface-container-low transition-colors"
                        >
                            Batal
                        </button>
                    @endif

                    <button 
                        type="submit" 
                        class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-active text-white text-xs font-semibold uppercase tracking-wider transition-colors shadow-sm flex items-center gap-1.5 cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-base">
                            {{ $editingId ? 'save' : 'add' }}
                        </span>
                        <span wire:loading wire:target="save" class="material-symbols-outlined text-base animate-spin">
                            progress_activity
                        </span>
                        <span>{{ $editingId ? 'Simpan Perubahan' : 'Tambah Kategori' }}</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Right: Languages List Table (7 Columns) -->
        <section class="lg:col-span-7 space-y-4">
            <!-- Search & Total Badge -->
            <div class="bg-canvas border border-hairline rounded-xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="relative flex-1 max-w-sm">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-sm pointer-events-none">
                        search
                    </span>
                    <input 
                        wire:model.live.debounce.200ms="search" 
                        type="text" 
                        placeholder="Cari bahasa atau kategori..."
                        class="w-full pl-9 pr-3 py-1.5 text-xs bg-surface-container-lowest border border-outline-variant rounded-md focus:outline-none focus:border-primary text-on-surface"
                    />
                </div>

                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-surface-container text-ink-muted border border-hairline shrink-0">
                    Total: {{ $this->categories->count() }} Bahasa
                </span>
            </div>

            <!-- Categories Table -->
            <div class="bg-canvas border border-hairline rounded-xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-on-surface">
                        <thead class="bg-surface-container-low text-xs font-semibold uppercase tracking-wider text-ink-muted border-b border-hairline">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Bahasa & Ikon</th>
                                <th scope="col" class="px-4 py-3.5">Deskripsi</th>
                                <th scope="col" class="px-4 py-3.5 text-center">Snippets</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse($this->categories as $cat)
                                <tr class="hover:bg-surface-container-lowest transition-colors group {{ $editingId === $cat->id ? 'bg-primary/5' : '' }}">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-surface-container-low border border-hairline flex items-center justify-center text-primary group-hover:bg-primary/10 transition-colors shrink-0 overflow-hidden p-1.5">
                                                @if($cat->icon_image)
                                                    <img src="{{ asset('storage/' . $cat->icon_image) }}" class="w-full h-full object-contain" alt="{{ $cat->name }}" />
                                                @else
                                                    <span class="material-symbols-outlined text-xl">{{ $this->getCategoryIcon($cat) }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-on-surface group-hover:text-primary transition-colors">
                                                    {{ $cat->name }}
                                                </div>
                                                <div class="text-[11px] font-mono text-ink-faint">
                                                    /{{ $cat->slug }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5 text-xs text-ink-muted max-w-xs truncate">
                                        {{ $cat->description ?: 'Tidak ada deskripsi.' }}
                                    </td>

                                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-surface-container text-ink-muted border border-hairline">
                                            {{ $cat->snippets_count }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button 
                                                wire:click="edit({{ $cat->id }})"
                                                type="button" 
                                                class="p-1.5 rounded-md text-ink-muted hover:text-primary hover:bg-surface-container-low transition-colors cursor-pointer"
                                                title="Edit Bahasa"
                                            >
                                                <span class="material-symbols-outlined text-base">edit</span>
                                            </button>

                                            <button 
                                                wire:click="delete({{ $cat->id }})"
                                                wire:confirm="Yakin ingin menghapus kategori '{{ $cat->name }}'?"
                                                type="button" 
                                                class="p-1.5 rounded-md text-ink-muted hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                                                title="Hapus Bahasa"
                                            >
                                                <span class="material-symbols-outlined text-base">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center text-xs text-ink-muted">
                                        <span class="material-symbols-outlined text-3xl text-ink-muted mb-1 block">search_off</span>
                                        <span>Tidak ada bahasa/kategori yang cocok.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>
</div>
