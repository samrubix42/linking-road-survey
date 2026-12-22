<?php

use App\Models\SurveyResponse;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::field'), Title('Entry Details')] class extends Component
{
    public SurveyResponse $entry;

    public function mount(SurveyResponse $entry): void
    {
        Gate::authorize('view', $entry);
        $this->entry = $entry->load('edits.user');
    }
};
