<?php

use App\Models\SurveyResponse;
use App\Models\User;
use App\Support\EntryFilters;
use App\Support\SurveyCatalog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::admin'), Title('All Entries')] class extends Component
{
    use WithPagination;

    #[Url]
    public string $interviewer = '';

    #[Url]
    public string $city = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $beta = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    #[Url]
    public string $q = '';

    public function updated(string $property): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['interviewer', 'city', 'category', 'beta', 'from', 'to', 'q']);
        $this->resetPage();
    }

    private function filters(): EntryFilters
    {
        return new EntryFilters($this->only(['interviewer', 'city', 'category', 'beta', 'from', 'to', 'q']));
    }

    public function render()
    {
        $filters = $this->filters();
        $summaryFilters = new EntryFilters([...$filters->values, 'interviewer' => '']);

        return $this->view([
            'filters' => $filters,
            'entries' => $filters->apply(SurveyResponse::query())->with('user:id,name,is_active')->latest('id')->paginate(25),
            'interviewers' => User::interviewers()->orderBy('name')->get(['id', 'name', 'is_active']),
            'perInterviewer' => $summaryFilters->apply(SurveyResponse::query())
                ->selectRaw('user_id, COUNT(*) as total')->groupBy('user_id')->pluck('total', 'user_id'),
            'cities' => SurveyCatalog::cities(),
            'categories' => SurveyCatalog::categories(),
            'betaOptions' => SurveyCatalog::questions()['q10']['options'],
        ]);
    }
};
