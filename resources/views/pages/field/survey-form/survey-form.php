<?php

use App\Livewire\Forms\SurveyForm;
use App\Models\SurveyResponse;
use App\Services\SurveyEntryService;
use App\Support\SurveyCatalog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * New survey + edit survey (interviewer). Edits are recorded with before/after values; entries are never deleted.
 */
new #[Layout('layouts::field')] class extends Component
{
    use WithFileUploads;

    public SurveyForm $form;

    public ?SurveyResponse $entry = null;

    public function mount(?SurveyResponse $entry = null): void
    {
        if ($entry?->exists) {
            Gate::authorize('update', $entry);
            $this->entry = $entry;
            $this->form->fillFromEntry($entry);

            return;
        }

        $this->entry = null;
        $this->form->survey_date = now()->toDateString();
        $this->form->survey_language = session('survey_language', 'en');
    }

    public function setLanguage(string $lang): void
    {
        if (array_key_exists($lang, SurveyCatalog::languages())) {
            $this->form->survey_language = $lang;
            session(['survey_language' => $lang]);
        }
    }

    public function updatedFormCity(): void
    {
        $this->form->hub_area = '';
        $this->form->hub_area_other = '';
    }

    public function updatedFormBusinessCategory(): void
    {
        $q6 = SurveyCatalog::questions()['q6'];
        $allowed = array_keys($this->form->track() === 'service' ? $q6['options_service'] : $q6['options_product']);
        $this->form->q6_pain_points = array_values(array_intersect($this->form->q6_pain_points, $allowed));
    }

    public function updatedFormQ7TopFeatures(): void
    {
        $features = $this->form->q7_top_features;
        if (in_array('F', $features, true)) {
            $this->form->q7_top_features = ['F'];
        } elseif (count($features) > 2) {
            $this->form->q7_top_features = array_slice($features, -2);
        }
    }

    public function save(SurveyEntryService $service): void
    {
        try {
            $attributes = $this->form->attributesForSave();
        } catch (ValidationException $e) {
            $this->dispatch('form-invalid');
            throw $e;
        }

        $user = Auth::user();

        if ($this->entry) {
            Gate::authorize('update', $this->entry);
            $service->update($this->entry, $user, $attributes, $this->form->photo, request()->ip());
            session()->flash('success', 'Edited successfully.');
            $this->redirectRoute('entries.show', $this->entry);

            return;
        }

        $entry = $service->create($user, $attributes, $this->form->photo, request()->ip(), request()->userAgent());
        session()->flash('success', 'Survey saved successfully. Reference: '.$entry->reference_code);
        $this->redirectRoute('entries.show', $entry);
    }

    public function render()
    {
        $lang = $this->form->survey_language;

        return $this->view([
            'lang' => $lang,
            't' => fn (string $key): string => SurveyCatalog::t($key, $lang),
            'languages' => SurveyCatalog::languages(),
            'cities' => SurveyCatalog::cities(),
            'categories' => SurveyCatalog::categories(),
            'questions' => SurveyCatalog::questions(),
            'warmthLevels' => SurveyCatalog::warmthLevels(),
            'track' => $this->form->track(),
        ])->title($this->entry ? 'Edit Entry' : 'New Survey');
    }
};
