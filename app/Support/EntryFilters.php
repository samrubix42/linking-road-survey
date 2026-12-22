<?php

namespace App\Support;

use App\Models\SurveyResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Shared admin filters (dashboard, entries list, CSV export).
 */
class EntryFilters
{
    /**
     * @param  array{interviewer: string, city: string, category: string, beta: string, from: string, to: string, q: string}  $values
     */
    public function __construct(public array $values) {}

    public static function fromRequest(Request $request): self
    {
        $value = fn (string $key): string => trim((string) $request->query($key, ''));

        return new self([
            'interviewer' => $value('interviewer'),
            'city' => $value('city'),
            'category' => $value('category'),
            'beta' => $value('beta'),
            'from' => $value('from'),
            'to' => $value('to'),
            'q' => $value('q'),
        ]);
    }

    /**
     * @param  Builder<SurveyResponse>  $query
     * @return Builder<SurveyResponse>
     */
    public function apply(Builder $query): Builder
    {
        $v = $this->values;

        return $query
            ->when($v['interviewer'] !== '', fn (Builder $q) => $q->where('user_id', (int) $v['interviewer']))
            ->when($v['city'] !== '', fn (Builder $q) => $q->where('city', $v['city']))
            ->when($v['category'] !== '', fn (Builder $q) => $q->where('business_category', $v['category']))
            ->when($v['beta'] !== '', fn (Builder $q) => $q->where('q10_beta', $v['beta']))
            ->when($this->isDate($v['from']), fn (Builder $q) => $q->whereDate('survey_date', '>=', $v['from']))
            ->when($this->isDate($v['to']), fn (Builder $q) => $q->whereDate('survey_date', '<=', $v['to']))
            ->when($v['q'] !== '', fn (Builder $q) => $q->where(fn (Builder $inner) => $inner
                ->where('business_name', 'like', "%{$v['q']}%")
                ->orWhere('owner_name', 'like', "%{$v['q']}%")
                ->orWhere('owner_mobile', 'like', "%{$v['q']}%")
                ->orWhere('reference_code', 'like', "%{$v['q']}%")
                ->orWhere('hub_area', 'like', "%{$v['q']}%")));
    }

    public function active(): bool
    {
        return collect($this->values)->contains(fn (string $value): bool => $value !== '');
    }

    /**
     * @return array<string, string>
     */
    public function query(): array
    {
        return array_filter($this->values, fn (string $value): bool => $value !== '');
    }

    private function isDate(string $value): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $value);
    }
}
