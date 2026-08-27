<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.mentor')] class extends Component
{
    public function mount(): void
    {
        $this->redirect('/mentor/dashboard', navigate: true);
    }
};
?>

<div>
    <!-- Redirecting to /mentor/dashboard -->
</div>