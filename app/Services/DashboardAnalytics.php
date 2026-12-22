<?php

namespace App\Services;

use App\Models\SurveyResponse;
use App\Models\User;
use App\Support\EntryFilters;
use App\Support\SurveyCatalog;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class DashboardAnalytics
{
    /**
     * Columns needed for analytics; heavy text columns are skipped.
     *
     * @var list<string>
     */
    private const COLUMNS = [
        'id', 'user_id', 'survey_date', 'created_at', 'city', 'business_category', 'q6_track', 'q1_channels', 'q1_primary',
        'q2_last_posted', 'q2_challenges', 'q3_spend', 'q4_enquiry', 'q5_handoff', 'q6_pain_points', 'q7_top_features',
        'q8_status', 'q9_wtp', 'q10_beta', 'beta_whatsapp_consent', 'warmth_score', 'proof_photo_path', 'gps_lat', 'edit_count',
    ];

    /**
     * @return array<string, mixed>
     */
    public function build(EntryFilters $filters): array
    {
        /** @var Collection<int, SurveyResponse> $rows */
        $rows = $filters->apply(SurveyResponse::query())->get(self::COLUMNS);
        $total = $rows->count();
        $today = now()->toDateString();
        $weekStart = now()->startOfWeek();
        $midpoints = SurveyCatalog::questions()['q9']['midpoints'];

        $interviewers = User::interviewers()->get(['id', 'name', 'is_active', 'last_login_at']);

        return [
            'kpis' => [
                'total' => $total,
                'today' => $rows->filter(fn (SurveyResponse $r): bool => $r->created_at->toDateString() === $today)->count(),
                'week' => $rows->filter(fn (SurveyResponse $r): bool => $r->created_at->gte($weekStart))->count(),
                'interviewers_active' => $interviewers->where('is_active', true)->count(),
                'interviewers_total' => $interviewers->count(),
                'interviewers_reporting_today' => $rows->filter(fn (SurveyResponse $r): bool => $r->created_at->toDateString() === $today)->pluck('user_id')->unique()->count(),
                'beta_yes_pct' => $this->pct($rows->where('q10_beta', 'yes')->count(), $total),
                'beta_yes' => $rows->where('q10_beta', 'yes')->count(),
                'hot_leads' => $rows->filter(fn (SurveyResponse $r): bool => $r->q10_beta === 'yes' && $r->warmth_score >= 4)->count(),
                'avg_warmth' => $total ? round($rows->avg('warmth_score'), 1) : 0,
                'avg_wtp' => $total ? (int) round($rows->avg(fn (SurveyResponse $r): int => $midpoints[$r->q9_wtp] ?? 0)) : 0,
                'paying_pct' => $this->pct($rows->whereIn('q9_wtp', ['499_999', '1000_1999', '2000_plus'])->count(), $total),
                'proof_pct' => $this->pct($rows->filter(fn (SurveyResponse $r): bool => $r->proof_photo_path !== null || $r->gps_lat !== null)->count(), $total),
                'edited' => $rows->where('edit_count', '>', 0)->count(),
            ],
            'trend' => $this->trend($rows, $filters),
            'byInterviewer' => $this->byInterviewer($rows, $interviewers),
            'city' => $this->countBy($rows, 'city', fn (string $key): string => SurveyCatalog::cities()[$key]['label']['en'] ?? $key),
            'category' => $this->countBy($rows, 'business_category', fn (string $key): string => SurveyCatalog::categoryShort($key)),
            'warmth' => collect(SurveyCatalog::warmthLevels())->mapWithKeys(fn (array $label, int $score): array => [
                "{$score} · {$label['en']}" => $rows->where('warmth_score', $score)->count(),
            ])->all(),
            'questions' => $this->questionBreakdowns($rows),
            'recent' => $filters->apply(SurveyResponse::query())->with('user:id,name')->latest('id')->limit(8)->get(),
        ];
    }

    /**
     * @param  Collection<int, SurveyResponse>  $rows
     * @return array{labels: list<string>, values: list<int>}
     */
    private function trend(Collection $rows, EntryFilters $filters): array
    {
        $end = $this->parseDate($filters->values['to']) ?? CarbonImmutable::today();
        $start = $this->parseDate($filters->values['from']) ?? $end->subDays(29);

        if ($start->gt($end) || $start->diffInDays($end) > 366) {
            $start = $end->subDays(29);
        }

        $counts = $rows->countBy(fn (SurveyResponse $r): string => $r->survey_date->toDateString());
        $labels = [];
        $values = [];

        foreach (CarbonPeriod::create($start, $end) as $day) {
            $labels[] = $day->format('d M');
            $values[] = (int) ($counts[$day->toDateString()] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * @param  Collection<int, SurveyResponse>  $rows
     * @param  Collection<int, User>  $interviewers
     * @return Collection<int, array<string, mixed>>
     */
    private function byInterviewer(Collection $rows, Collection $interviewers): Collection
    {
        $today = now()->toDateString();
        $grouped = $rows->groupBy('user_id');

        return $interviewers->map(function (User $interviewer) use ($grouped, $today): array {
            /** @var Collection<int, SurveyResponse> $own */
            $own = $grouped->get($interviewer->id, collect());
            $count = $own->count();

            return [
                'id' => $interviewer->id,
                'name' => $interviewer->name,
                'is_active' => $interviewer->is_active,
                'total' => $count,
                'today' => $own->filter(fn (SurveyResponse $r): bool => $r->created_at->toDateString() === $today)->count(),
                'avg_warmth' => $count ? round($own->avg('warmth_score'), 1) : null,
                'beta_yes_pct' => $this->pct($own->where('q10_beta', 'yes')->count(), $count),
                'proof_pct' => $this->pct($own->filter(fn (SurveyResponse $r): bool => $r->proof_photo_path !== null || $r->gps_lat !== null)->count(), $count),
                'edited' => $own->where('edit_count', '>', 0)->count(),
                'last_entry' => $own->max('created_at'),
                'last_login' => $interviewer->last_login_at,
            ];
        })->sortByDesc('total')->values();
    }

    /**
     * @param  Collection<int, SurveyResponse>  $rows
     * @return array<string, array{title: string, multi: bool, data: array<string, int>}>
     */
    private function questionBreakdowns(Collection $rows): array
    {
        $q = SurveyCatalog::questions();
        $definitions = [
            'q1_channels' => ['q1', true], 'q2_last_posted' => ['q2_last', false], 'q2_challenges' => ['q2_challenges', true],
            'q3_spend' => ['q3', false], 'q4_enquiry' => ['q4', false], 'q5_handoff' => ['q5', false],
            'q6_pain_points' => ['q6', true], 'q7_top_features' => ['q7', true], 'q8_status' => ['q8', false],
            'q9_wtp' => ['q9', false], 'q10_beta' => ['q10', false],
        ];

        $result = [];
        foreach ($definitions as $field => [$questionKey, $multi]) {
            $options = $questionKey === 'q6'
                ? $q['q6']['options_product'] + $q['q6']['options_service']
                : $q[$questionKey]['options'];

            $data = [];
            foreach ($options as $optionKey => $option) {
                $data[$option['short']] = $rows->filter(fn (SurveyResponse $r): bool => $multi
                    ? in_array($optionKey, (array) $r->{$field}, true)
                    : $r->{$field} === $optionKey)->count();
            }

            $result[$field] = [
                'title' => $q[$questionKey]['analytics_title'],
                'multi' => $multi,
                'data' => $data,
            ];
        }

        return $result;
    }

    /**
     * @param  Collection<int, SurveyResponse>  $rows
     * @param  callable(string): string  $label
     * @return array<string, int>
     */
    private function countBy(Collection $rows, string $field, callable $label): array
    {
        return $rows->countBy($field)->sortDesc()
            ->mapWithKeys(fn (int $count, string $key): array => [$label($key) => $count])
            ->all();
    }

    private function pct(int $part, int $whole): int
    {
        return $whole > 0 ? (int) round($part / $whole * 100) : 0;
    }

    private function parseDate(string $value): ?CarbonImmutable
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? CarbonImmutable::parse($value) : null;
    }
}
