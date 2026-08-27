<?php

use Livewire\Component;

new class extends Component
{
    public string $password = '';

    public function login(): void
    {
        $this->validate([
            'password' => 'required',
        ], [
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($this->password === 'RnA190507') {
            session(['is_mentor' => true]);
            $this->redirect('/mentor', navigate: true);
        } else {
            $this->addError('password', 'Password mentor salah! Silakan periksa kembali.');
        }
    }
};
?>

<div class="min-h-[70vh] flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8">
        
        <!-- Header -->
        <div class="text-center">
            <a href="/" class="inline-flex items-center gap-2 mb-4 group">
                <div class="w-10 h-10 rounded-lg bg-primary text-white flex items-center justify-center shadow-sm group-hover:bg-primary-active transition-colors">
                    <span class="material-symbols-outlined text-2xl">code_blocks</span>
                </div>
                <span class="text-2xl font-bold text-primary tracking-tight">
                    Copas<span class="text-on-background">Aja</span>
                </span>
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-on-background">
                Login Mentor
            </h1>
            <p class="text-xs sm:text-sm text-ink-muted mt-1.5">
                Masukkan kata sandi mentor untuk mengelola dan membagikan snippet kode.
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-canvas border border-hairline rounded-xl p-6 sm:p-8 shadow-sm" x-data="{ showPassword: false }">
            <form wire:submit="login" class="space-y-5">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-2">
                        Password Mentor
                    </label>
                    <div class="relative">
                        <input 
                            wire:model="password"
                            :type="showPassword ? 'text' : 'password'" 
                            id="password" 
                            name="password" 
                            required 
                            autofocus
                            placeholder="Masukkan password mentor..." 
                            class="w-full px-4 py-3 rounded-lg border @error('password') border-red-500 @else border-outline-variant @enderror bg-canvas text-on-background placeholder-ink-muted text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all pr-10"
                        />
                        <button 
                            @click="showPassword = !showPassword" 
                            type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-muted hover:text-on-background"
                            tabindex="-1"
                        >
                            <span x-show="!showPassword" class="material-symbols-outlined text-lg">visibility</span>
                            <span x-show="showPassword" x-cloak class="material-symbols-outlined text-lg">visibility_off</span>
                        </button>
                    </div>

                    @error('password')
                        <p class="mt-2 text-xs text-red-600 flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">error</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <button 
                        type="submit" 
                        class="w-full flex justify-center items-center gap-2 py-3 px-4 rounded-lg bg-primary hover:bg-primary-active text-white text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all duration-150 cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="login">Masuk Sebagai Mentor</span>
                        <span wire:loading wire:target="login" class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm animate-spin">progress_activity</span>
                            <span>Memeriksa...</span>
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-4 border-t border-hairline text-center">
                <a href="/" class="text-xs font-medium text-primary hover:underline flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>

    </div>
</div>
