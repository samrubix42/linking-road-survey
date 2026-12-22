<?php

namespace Database\Factories;

use App\Models\SurveyResponse;
use App\Models\User;
use App\Support\SurveyCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SurveyResponse>
 */
class SurveyResponseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $q = SurveyCatalog::questions();
        $category = fake()->randomElement(array_keys(SurveyCatalog::categories()));
        $track = SurveyCatalog::trackForCategory($category);
        $city = fake()->randomElement(['Kolkata', 'Delhi NCR']);
        $pick = fn (string $key, int $max = 1): array => fake()->randomElements(array_keys($q[$key]['options']), fake()->numberBetween(1, $max));
        $q6Options = array_keys($track === 'service' ? $q['q6']['options_service'] : $q['q6']['options_product']);

        return [
            'reference_code' => 'LR-'.now()->format('ymd').'-'.strtoupper(Str::random(6)),
            'user_id' => User::factory(),
            'interviewer_name' => fn (array $attributes) => User::find($attributes['user_id'])?->name,
            'survey_language' => fake()->randomElement(['en', 'hi', 'bn']),
            'survey_date' => fake()->dateTimeBetween('-20 days')->format('Y-m-d'),
            'business_name' => fake()->company(),
            'owner_name' => fake()->name(),
            'owner_mobile' => (string) fake()->numberBetween(7000000000, 9999999999),
            'business_category' => $category,
            'q6_track' => $track,
            'city' => $city,
            'hub_area' => fake()->randomElement(SurveyCatalog::cities()[$city]['hubs']),
            'eligible_decision_maker' => true,
            'q1_channels' => $pick('q1', 3),
            'q1_primary' => fake()->randomElement(array_keys($q['q1']['options'])),
            'q2_last_posted' => fake()->randomElement(array_keys($q['q2_last']['options'])),
            'q2_challenges' => $pick('q2_challenges', 2),
            'q3_spend' => fake()->randomElement(array_keys($q['q3']['options'])),
            'q4_enquiry' => fake()->randomElement(array_keys($q['q4']['options'])),
            'q5_handoff' => fake()->randomElement(array_keys($q['q5']['options'])),
            'q6_pain_points' => fake()->randomElements($q6Options, fake()->numberBetween(1, 2)),
            'q7_top_features' => fake()->randomElements(['A', 'B', 'C', 'D', 'E'], 2),
            'q8_status' => fake()->randomElement(array_keys($q['q8']['options'])),
            'q9_wtp' => fake()->randomElement(array_keys($q['q9']['options'])),
            'q10_beta' => fake()->randomElement(['yes', 'yes', 'maybe', 'no']),
            'beta_whatsapp_consent' => fake()->boolean(),
            'warmth_score' => fake()->numberBetween(1, 5),
            'customer_quote' => fake()->optional()->sentence(),
            'follow_up_status' => 'new',
        ];
    }
}
