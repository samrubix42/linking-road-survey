<?php

namespace App\Models;

use App\Support\SurveyCatalog;
use Database\Factories\SurveyResponseFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded(['id', 'uuid'])]
class SurveyResponse extends Model
{
    /** @use HasFactory<SurveyResponseFactory> */
    use HasFactory, HasUuids;

    /**
     * Only the public `uuid` column is auto-generated; `id` stays the internal auto-increment key.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Route model binding and generated URLs use the non-guessable UUID.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Survey answer columns an interviewer may change; every change to these is written to the edit history.
     *
     * @var list<string>
     */
    public const EDITABLE_FIELDS = [
        'survey_language', 'survey_date', 'business_name', 'owner_name', 'owner_mobile', 'business_category',
        'q6_track', 'city', 'hub_area', 'eligible_decision_maker', 'q1_channels', 'q1_primary', 'q2_last_posted',
        'q2_challenges', 'q3_spend', 'q4_enquiry', 'q5_handoff', 'q6_pain_points', 'q7_top_features', 'q8_status',
        'q8_tool_name', 'q8_gap', 'q9_wtp', 'q10_beta', 'beta_whatsapp_consent', 'beta_whatsapp_number',
        'warmth_score', 'customer_quote', 'proof_photo_path', 'gps_lat', 'gps_lng', 'gps_accuracy',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'survey_date' => 'date:Y-m-d',
            'eligible_decision_maker' => 'boolean',
            'q1_channels' => 'array',
            'q2_challenges' => 'array',
            'q6_pain_points' => 'array',
            'q7_top_features' => 'array',
            'beta_whatsapp_consent' => 'boolean',
            'warmth_score' => 'integer',
            'gps_lat' => 'float',
            'gps_lng' => 'float',
            'gps_accuracy' => 'float',
            'edit_count' => 'integer',
            'last_edited_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<SurveyResponseEdit, $this>
     */
    public function edits(): HasMany
    {
        return $this->hasMany(SurveyResponseEdit::class)->latest('id');
    }

    public function categoryLabel(): string
    {
        return SurveyCatalog::categoryShort($this->business_category);
    }

    public function answerLabel(string $field): string
    {
        return SurveyCatalog::formatValue($field, $this->getAttribute($field), $this->q6_track);
    }

    /**
     * The number with its country code, ready for tel: and wa.me links (older entries stored only 10 digits).
     */
    public static function dialNumber(?string $number): string
    {
        $number = (string) $number;

        return strlen($number) === 10 ? '91'.$number : $number;
    }

    public function ownerDialNumber(): string
    {
        return self::dialNumber($this->owner_mobile);
    }

    public function activeWhatsappNumber(): string
    {
        return self::dialNumber($this->beta_whatsapp_number ?: $this->owner_mobile);
    }

    public function mapsUrl(): ?string
    {
        if ($this->gps_lat === null || $this->gps_lng === null) {
            return null;
        }

        return 'https://www.google.com/maps?q='.$this->gps_lat.','.$this->gps_lng;
    }

    public function isHotLead(): bool
    {
        return $this->q10_beta === 'yes' && $this->warmth_score >= 4;
    }
}
