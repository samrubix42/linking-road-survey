@props(['entry'])
@php
    $groups = [
        'Business Details' => ['business_name', 'owner_name', 'owner_mobile', 'business_category', 'city', 'hub_area', 'survey_date', 'survey_language', 'eligible_decision_maker'],
        'Part 1 · Social Media & Content' => ['q1_channels', 'q1_primary', 'q2_last_posted', 'q2_challenges', 'q3_spend'],
        'Part 2 · Enquiries & WhatsApp' => ['q4_enquiry', 'q5_handoff', 'q6_track', 'q6_pain_points'],
        'Part 3 · Concept & Validation' => ['q7_top_features', 'q8_status', 'q8_tool_name', 'q8_gap', 'q9_wtp', 'q10_beta', 'beta_whatsapp_consent', 'beta_whatsapp_number'],
        'Verification' => ['warmth_score', 'customer_quote'],
    ];
    $labels = \App\Support\SurveyCatalog::fieldLabels();
@endphp
<div class="space-y-5">
    @foreach ($groups as $group => $fields)
        <section class="card overflow-hidden" wire:key="group-{{ $loop->index }}">
            <h2 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold text-slate-900">{{ $group }}</h2>
            <dl class="divide-y divide-slate-100">
                @foreach ($fields as $field)
                    <div class="grid gap-1 px-5 py-3 sm:grid-cols-3 sm:gap-4" wire:key="field-{{ $field }}">
                        <dt class="text-sm text-slate-500">{{ $labels[$field] ?? $field }}</dt>
                        <dd class="text-sm font-medium text-slate-800 sm:col-span-2">{{ $entry->answerLabel($field) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endforeach

    <section class="card overflow-hidden">
        <h2 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold text-slate-900">Proof of Visit</h2>
        <div class="grid gap-4 p-5 sm:grid-cols-2">
            <div>
                <div class="text-sm text-slate-500">Proof Photo</div>
                @if ($entry->proof_photo_path)
                    <a href="{{ route('entries.photo', $entry) }}" target="_blank">
                        <img src="{{ route('entries.photo', $entry) }}" alt="Proof photo" class="mt-2 h-40 w-auto rounded-xl border border-slate-200 object-cover">
                    </a>
                @else
                    <div class="mt-1 text-sm font-medium text-slate-800">—</div>
                @endif
            </div>
            <div>
                <div class="text-sm text-slate-500">GPS Location</div>
                @if ($entry->mapsUrl())
                    <a href="{{ $entry->mapsUrl() }}" target="_blank" rel="noopener" class="mt-1 inline-flex text-sm font-medium text-brand-700 hover:underline">
                        {{ $entry->gps_lat }}, {{ $entry->gps_lng }} @if ($entry->gps_accuracy) (±{{ (int) $entry->gps_accuracy }} m) @endif ↗
                    </a>
                @else
                    <div class="mt-1 text-sm font-medium text-slate-800">—</div>
                @endif
            </div>
        </div>
    </section>
</div>
