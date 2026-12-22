<?php

use App\Models\User;
use App\Services\DashboardAnalytics;
use App\Support\EntryFilters;
use App\Support\SurveyCatalog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts::admin'), Title('Dashboard')] class extends Component
{
    #[Url]
    public string $interviewer = '';

    #[Url]
    public string $city = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    public function setRange(int $days): void
    {
        $this->to = now()->toDateString();
        $this->from = now()->subDays($days - 1)->toDateString();
    }

    public function clearFilters(): void
    {
        $this->reset(['interviewer', 'city', 'from', 'to']);
    }

    public function render(DashboardAnalytics $analytics)
    {
        $filters = new EntryFilters([
            ...$this->only(['interviewer', 'city', 'from', 'to']),
            'category' => '', 'beta' => '', 'q' => '',
        ]);

        return $this->view([
            'filters' => $filters,
            'stats' => $analytics->build($filters),
            'interviewers' => User::interviewers()->orderBy('name')->get(['id', 'name']),
            'cities' => SurveyCatalog::cities(),
        ]);
    }
};
