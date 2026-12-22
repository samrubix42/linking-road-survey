<?php

use App\Models\SurveyResponse;
use App\Support\SurveyCatalog;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin'), Title('Entry Details')] class extends Component
{
    public SurveyResponse $entry;

    public string $follow_up_status = 'new';

    public string $admin_notes = '';

    public bool $saved = false;

    public function mount(SurveyResponse $entry): void
    {
        $this->entry = $entry->load(['user', 'edits.user']);
        $this->follow_up_status = $entry->follow_up_status;
        $this->admin_notes = (string) $entry->admin_notes;
    }

    public function saveFollowUp(): void
    {
        $data = $this->validate([
            'follow_up_status' => ['required', Rule::in(array_keys(SurveyCatalog::followUpStatuses()))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->entry->update([...$data, 'admin_notes' => $data['admin_notes'] ?: null]);
        $this->saved = true;
    }

    public function render()
    {
        return $this->view(['statuses' => SurveyCatalog::followUpStatuses()]);
    }
};
