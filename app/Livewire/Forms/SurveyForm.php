<?php

namespace App\Livewire\Forms;

use App\Models\SurveyResponse;
use App\Support\PhoneNumber;
use App\Support\SurveyCatalog;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class SurveyForm extends Form
{
    public string $survey_language = 'en';

    public string $survey_date = '';

    public string $business_name = '';

    public string $owner_name = '';

    public string $owner_mobile_prefix = '91';

    public string $owner_mobile = '';

    public string $business_category = '';

    public string $city = '';

    public string $hub_area = '';

    public string $hub_area_other = '';

    public bool $eligible_decision_maker = true;

    /** @var list<string> */
    public array $q1_channels = [];

    public string $q1_primary = '';

    public string $q2_last_posted = '';

    /** @var list<string> */
    public array $q2_challenges = [];

    public string $q3_spend = '';

    public string $q4_enquiry = '';

    public string $q5_handoff = '';

    /** @var list<string> */
    public array $q6_pain_points = [];

    /** @var list<string> */
    public array $q7_top_features = [];

    public string $q8_status = '';

    public string $q8_tool_name = '';

    public string $q8_gap = '';

    public string $q9_wtp = '';

    public string $q10_beta = '';

    public bool $beta_whatsapp_consent = false;

    public string $beta_whatsapp_number = '';

    public int $warmth_score = 3;

    public string $customer_quote = '';

    public ?TemporaryUploadedFile $photo = null;

    public ?string $gps_lat = null;

    public ?string $gps_lng = null;

    public ?string $gps_accuracy = null;

    public function track(): string
    {
        return SurveyCatalog::trackForCategory($this->business_category ?: null);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $q = SurveyCatalog::questions();
        $q6 = $this->track() === 'service' ? $q['q6']['options_service'] : $q['q6']['options_product'];
        $hubRequired = $this->hub_area === '' || str_contains($this->hub_area, 'Other');

        return [
            'survey_language' => ['required', Rule::in(array_keys(SurveyCatalog::languages()))],
            'survey_date' => ['required', 'date', 'before_or_equal:today'],
            'business_name' => ['required', 'string', 'max:160'],
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_mobile_prefix' => ['required', Rule::in(['91', '0'])],
            'owner_mobile' => ['required', 'regex:/^[0-9]{12}$/'],
            'business_category' => ['required', Rule::in(array_keys(SurveyCatalog::categories()))],
            'city' => ['required', Rule::in(array_keys(SurveyCatalog::cities()))],
            'hub_area' => ['required', 'string', 'max:150'],
            'hub_area_other' => [$hubRequired ? 'required' : 'nullable', 'string', 'max:150'],
            'eligible_decision_maker' => ['boolean'],
            'q1_channels' => ['required', 'array', 'min:1'],
            'q1_channels.*' => [Rule::in(array_keys($q['q1']['options']))],
            'q1_primary' => ['nullable', Rule::in(array_keys($q['q1']['options']))],
            'q2_last_posted' => ['required', Rule::in(array_keys($q['q2_last']['options']))],
            'q2_challenges' => ['required', 'array', 'min:1'],
            'q2_challenges.*' => [Rule::in(array_keys($q['q2_challenges']['options']))],
            'q3_spend' => ['required', Rule::in(array_keys($q['q3']['options']))],
            'q4_enquiry' => ['required', Rule::in(array_keys($q['q4']['options']))],
            'q5_handoff' => ['required', Rule::in(array_keys($q['q5']['options']))],
            'q6_pain_points' => ['required', 'array', 'min:1'],
            'q6_pain_points.*' => [Rule::in(array_keys($q6))],
            'q7_top_features' => ['required', 'array', 'min:1', 'max:2'],
            'q7_top_features.*' => [Rule::in(array_keys($q['q7']['options']))],
            'q8_status' => ['required', Rule::in(array_keys($q['q8']['options']))],
            'q8_tool_name' => ['nullable', 'string', 'max:120'],
            'q8_gap' => ['nullable', 'string', 'max:400'],
            'q9_wtp' => ['required', Rule::in(array_keys($q['q9']['options']))],
            'q10_beta' => ['required', Rule::in(array_keys($q['q10']['options']))],
            'beta_whatsapp_consent' => ['boolean'],
            'beta_whatsapp_number' => ['nullable', 'regex:/^[6-9][0-9]{9}$/'],
            'warmth_score' => ['required', 'integer', 'between:1,5'],
            'customer_quote' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'gps_accuracy' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'owner_mobile.regex' => 'Enter a 12-digit number (e.g. 919830012345).',
            'owner_mobile_prefix.in' => 'Choose +91 or 0 as the prefix.',
            'beta_whatsapp_number.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'q7_top_features.max' => 'Select up to 2 features.',
            'survey_date.before_or_equal' => 'Survey date cannot be in the future.',
            'hub_area_other.required' => 'Please enter the market / area name.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return collect(SurveyCatalog::fieldLabels())
            ->mapWithKeys(fn (string $label, string $field): array => [$field => $label])
            ->merge(['hub_area_other' => 'Market / Area', 'photo' => 'Proof Photo'])
            ->all();
    }

    public function fillFromEntry(SurveyResponse $entry): void
    {
        $hubs = SurveyCatalog::cities()[$entry->city]['hubs'] ?? [];
        $knownHub = in_array($entry->hub_area, $hubs, true);
        $otherHub = collect($hubs)->first(fn (string $hub): bool => str_contains($hub, 'Other')) ?? '';

        $answers = collect($entry->only(array_diff(SurveyResponse::EDITABLE_FIELDS, ['proof_photo_path', 'hub_area', 'survey_date', 'gps_lat', 'gps_lng', 'gps_accuracy'])))
            ->map(fn (mixed $value): mixed => $value ?? '')
            ->all();

        $this->fill([
            ...$answers,
            'survey_date' => $entry->survey_date->toDateString(),
            'hub_area' => $knownHub ? $entry->hub_area : $otherHub,
            'hub_area_other' => $knownHub ? '' : $entry->hub_area,
            'gps_lat' => $entry->gps_lat !== null ? (string) $entry->gps_lat : null,
            'gps_lng' => $entry->gps_lng !== null ? (string) $entry->gps_lng : null,
            'gps_accuracy' => $entry->gps_accuracy !== null ? (string) $entry->gps_accuracy : null,
            'owner_mobile' => strlen((string) $entry->owner_mobile) === 10 ? '91'.$entry->owner_mobile : (string) $entry->owner_mobile,
        ]);
    }

    /**
     * Normalise, validate and return the column values for a survey_responses row.
     *
     * @return array<string, mixed>
     */
    public function attributesForSave(): array
    {
        $this->owner_mobile = preg_replace('/\D+/', '', $this->owner_mobile) ?? '';
        $this->beta_whatsapp_number = (string) PhoneNumber::normalize($this->beta_whatsapp_number);

        if (in_array('F', $this->q7_top_features, true)) {
            $this->q7_top_features = ['F'];
        }

        $this->validate();

        $usesTool = in_array($this->q8_status, ['current', 'past'], true);
        $hub = str_contains($this->hub_area, 'Other') && trim($this->hub_area_other) !== '' ? $this->hub_area_other : $this->hub_area;
        $nullable = fn (?string $value): ?string => ($value = trim((string) $value)) === '' ? null : $value;
        $number = fn (?string $value, int $precision): ?float => $value === null || $value === '' ? null : round((float) $value, $precision);

        return [
            'survey_language' => $this->survey_language,
            'survey_date' => $this->survey_date,
            'business_name' => trim($this->business_name),
            'owner_name' => trim($this->owner_name),
            'owner_mobile' => $this->owner_mobile,
            'business_category' => $this->business_category,
            'q6_track' => $this->track(),
            'city' => $this->city,
            'hub_area' => trim($hub),
            'eligible_decision_maker' => $this->eligible_decision_maker,
            'q1_channels' => array_values(array_unique($this->q1_channels)),
            'q1_primary' => $nullable($this->q1_primary),
            'q2_last_posted' => $this->q2_last_posted,
            'q2_challenges' => array_values(array_unique($this->q2_challenges)),
            'q3_spend' => $this->q3_spend,
            'q4_enquiry' => $this->q4_enquiry,
            'q5_handoff' => $this->q5_handoff,
            'q6_pain_points' => array_values(array_unique($this->q6_pain_points)),
            'q7_top_features' => array_values(array_unique($this->q7_top_features)),
            'q8_status' => $this->q8_status,
            'q8_tool_name' => $usesTool ? $nullable($this->q8_tool_name) : null,
            'q8_gap' => $usesTool ? $nullable($this->q8_gap) : null,
            'q9_wtp' => $this->q9_wtp,
            'q10_beta' => $this->q10_beta,
            'beta_whatsapp_consent' => $this->beta_whatsapp_consent,
            'beta_whatsapp_number' => $this->beta_whatsapp_consent ? $nullable($this->beta_whatsapp_number) : null,
            'warmth_score' => $this->warmth_score,
            'customer_quote' => $nullable($this->customer_quote),
            'gps_lat' => $number($this->gps_lat, 7),
            'gps_lng' => $number($this->gps_lng, 7),
            'gps_accuracy' => $number($this->gps_accuracy, 2),
        ];
    }
}
