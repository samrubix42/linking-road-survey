<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::field'), Title('My Entries')] class extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $search = trim($this->search);

        $entries = $user->surveyResponses()
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('business_name', 'like', "%{$search}%")
                ->orWhere('owner_name', 'like', "%{$search}%")
                ->orWhere('owner_mobile', 'like', "%{$search}%")
                ->orWhere('reference_code', 'like', "%{$search}%")))
            ->latest('id')
            ->paginate(15);

        $stats = $user->surveyResponses()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END), 0) as today', [now()->startOfDay()])
            ->selectRaw('COALESCE(SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END), 0) as week', [now()->startOfWeek()])
            ->first();

        return $this->view(['entries' => $entries, 'stats' => $stats]);
    }
};
