@php
    $opts = fn (string $q, string $set = 'options'): array => collect($questions[$q][$set])
        ->mapWithKeys(fn (array $o, string $k): array => [$k => $t("{$q}.opt.{$k}")])->all();
    $hubs = $form->city !== '' ? ($cities[$form->city]['hubs'] ?? []) : [];
    $hubIsOther = $form->hub_area !== '' && str_contains($form->hub_area, 'Other');
    $q7Full = count($form->q7_top_features) >= 2;
    $q7Disabled = $q7Full ? array_values(array_diff(array_keys($questions['q7']['options']), $form->q7_top_features)) : [];
@endphp

<div x-data x-on:form-invalid.window="$nextTick(() => document.querySelector('.field-error')?.closest('.q-block, div')?.scrollIntoView({ behavior: 'smooth', block: 'center' }))">
    {{-- Page heading + language switch --}}
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            @if ($entry)
                <a href="{{ route('entries.show', $entry) }}" class="text-sm font-medium text-brand-700 hover:underline">← Back to entry</a>
                <h1 class="mt-1 text-xl font-semibold text-slate-900">Edit Entry <span class="text-slate-400">· {{ $entry->reference_code }}</span></h1>
            @else
                <h1 class="text-xl font-semibold text-slate-900">{{ $t('ui.app_title') }}</h1>
                <p class="text-sm text-slate-500">{{ now()->format('l, d M Y') }} · IST</p>
            @endif
        </div>
        <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm" role="group" aria-label="Survey language">
            @foreach ($languages as $code => $language)
                <button type="button" wire:click="setLanguage('{{ $code }}')" wire:key="lang-{{ $code }}"
                        @class(['rounded-lg px-3 py-1.5 text-sm font-semibold transition', 'bg-brand-600 text-white shadow-sm' => $lang === $code, 'text-slate-600 hover:bg-slate-100' => $lang !== $code])>
                    {{ $language['native'] }}
                </button>
            @endforeach
        </div>
    </div>

    @if ($entry)
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
            {{ $t('ui.edit_notice') }}
        </div>
    @else
        <div class="mb-5 rounded-2xl border border-brand-100 bg-brand-50/60 p-4">
            <p class="text-xs font-semibold tracking-wide text-brand-700 uppercase">{{ $t('ui.opening_title') }}</p>
            <p class="mt-1.5 text-sm leading-relaxed text-slate-700">{{ $t('ui.opening_body') }}</p>
        </div>
    @endif

    <form wire:submit="save" class="space-y-5">
        {{-- Business details --}}
        <x-survey.section number="A" :title="$t('ui.sec_business')">
            <label class="chip">
                <input type="checkbox" wire:model="form.eligible_decision_maker">
                <span>{{ $t('ui.lbl_eligible') }}</span>
            </label>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="business_name">{{ $t('ui.lbl_business_name') }} <span class="req">*</span></label>
                    <input id="business_name" type="text" wire:model="form.business_name" class="input" maxlength="160">
                    @error('form.business_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="owner_name">{{ $t('ui.lbl_owner_name') }} <span class="req">*</span></label>
                    <input id="owner_name" type="text" wire:model="form.owner_name" class="input" maxlength="120">
                    @error('form.owner_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="owner_mobile">{{ $t('ui.lbl_owner_mobile') }} <span class="req">*</span></label>
                    <div class="flex">
                        <select wire:model="form.owner_mobile_prefix" aria-label="Mobile prefix"
                                class="shrink-0 rounded-l-xl border border-r-0 border-slate-300 bg-slate-50 px-2.5 text-sm text-slate-700 outline-none focus:border-brand-500">
                            <option value="91">+91</option>
                            <option value="0">0</option>
                        </select>
                        <input id="owner_mobile" type="tel" inputmode="numeric" maxlength="16" pattern="[0-9]{12}"
                               x-on:input="$el.value = $el.value.replace(/\D/g, '').slice(0, 12)"
                               wire:model="form.owner_mobile" class="input rounded-l-none" placeholder="919830012345">
                    </div>
                    @error('form.owner_mobile_prefix') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="hint">{{ $t('ui.hint_mobile') }}</p>
                    @error('form.owner_mobile') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="business_category">{{ $t('ui.lbl_category') }} <span class="req">*</span></label>
                    <select id="business_category" wire:model.live="form.business_category" class="input">
                        <option value="">{{ $t('ui.select_placeholder') }}</option>
                        @foreach ($categories as $key => $category)
                            <option value="{{ $key }}" wire:key="cat-{{ $key }}">{{ $t('cat.'.$key) }}</option>
                        @endforeach
                    </select>
                    @error('form.business_category') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="city">{{ $t('ui.lbl_city') }} <span class="req">*</span></label>
                    <select id="city" wire:model.live="form.city" class="input">
                        <option value="">{{ $t('ui.select_placeholder') }}</option>
                        @foreach ($cities as $key => $city)
                            <option value="{{ $key }}" wire:key="city-{{ $key }}">{{ $t('city.'.$key) }}</option>
                        @endforeach
                    </select>
                    @error('form.city') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="hub_area">{{ $t('ui.lbl_hub') }} <span class="req">*</span></label>
                    <select id="hub_area" wire:model.live="form.hub_area" class="input" @disabled($hubs === [])>
                        <option value="">{{ $t('ui.select_placeholder') }}</option>
                        @foreach ($hubs as $hub)
                            <option value="{{ $hub }}" wire:key="hub-{{ $loop->index }}">{{ $hub }}</option>
                        @endforeach
                    </select>
                    @error('form.hub_area') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                @if ($hubIsOther)
                    <div class="sm:col-span-2">
                        <label class="label" for="hub_area_other">{{ $t('ui.lbl_hub_other') }} <span class="req">*</span></label>
                        <input id="hub_area_other" type="text" wire:model="form.hub_area_other" class="input" maxlength="150">
                        @error('form.hub_area_other') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                @endif
                <div>
                    <label class="label" for="survey_date">{{ $t('ui.lbl_visit_date') }} <span class="req">*</span></label>
                    <input id="survey_date" type="date" wire:model="form.survey_date" max="{{ now()->toDateString() }}" class="input">
                    @error('form.survey_date') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">{{ $t('ui.lbl_interviewer') }}</label>
                    <input type="text" value="{{ $entry?->interviewer_name ?? auth()->user()->name }}" class="input" disabled>
                </div>
            </div>
        </x-survey.section>

        {{-- Part 1 --}}
        <x-survey.section number="1" :title="$t('ui.sec_part1')">
            <x-survey.question :title="$t('q1.title')" :prompt="$t('q1.prompt')" class="border-0 pt-0">
                <x-survey.options model="form.q1_channels" type="checkbox" :options="$opts('q1')" />
            </x-survey.question>

            <x-survey.question :title="$t('ui.lbl_q1_primary')" :required="false">
                <select wire:model="form.q1_primary" class="input">
                    <option value="">{{ $t('ui.select_placeholder') }}</option>
                    @foreach ($opts('q1') as $key => $label)
                        <option value="{{ $key }}" wire:key="q1p-{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </x-survey.question>

            <x-survey.question :title="$t('q2_last.title')" :prompt="$t('q2_last.prompt')">
                <x-survey.options model="form.q2_last_posted" :options="$opts('q2_last')" />
            </x-survey.question>

            <x-survey.question :title="$t('ui.lbl_q2_chal')">
                <x-survey.options model="form.q2_challenges" type="checkbox" :options="$opts('q2_challenges')" />
            </x-survey.question>

            <x-survey.question :title="$t('q3.title')" :prompt="$t('q3.prompt')">
                <x-survey.options model="form.q3_spend" :options="$opts('q3')" />
            </x-survey.question>
        </x-survey.section>

        {{-- Part 2 --}}
        <x-survey.section number="2" :title="$t('ui.sec_part2')">
            <x-survey.question :title="$t('q4.title')" :prompt="$t('q4.prompt')" class="border-0 pt-0">
                <x-survey.options model="form.q4_enquiry" :options="$opts('q4')" />
            </x-survey.question>

            <x-survey.question :title="$t('q5.title')" :prompt="$t('q5.prompt')">
                <x-survey.options model="form.q5_handoff" :options="$opts('q5')" />
            </x-survey.question>

            <x-survey.question :title="$t('q6.title')" :prompt="$t($track === 'service' ? 'q6.prompt_service' : 'q6.prompt_product')">
                <p class="-mt-1 mb-3">
                    <span class="badge-brand">{{ $t('ui.lbl_track_switch') }} {{ $t($track === 'service' ? 'ui.track_service' : 'ui.track_product') }}</span>
                </p>
                <x-survey.options model="form.q6_pain_points" type="checkbox"
                                  :options="$opts('q6', $track === 'service' ? 'options_service' : 'options_product')" />
            </x-survey.question>
        </x-survey.section>

        {{-- Part 3 --}}
        <x-survey.section number="3" :title="$t('ui.sec_part3')">
            <div class="rounded-xl border border-accent-500/25 bg-accent-500/5 p-4">
                <p class="text-xs font-bold tracking-wide text-accent-600 uppercase">{{ $t('ui.concept_badge') }}</p>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-700">{{ $t('ui.concept_body') }}</p>
            </div>

            <x-survey.question :title="$t('q7.title')" :prompt="$t('q7.prompt')">
                <p class="-mt-1 mb-3 text-xs text-slate-500">{{ $t('ui.lbl_q7_hint') }}</p>
                <x-survey.options model="form.q7_top_features" type="checkbox" live :options="$opts('q7')" :disabled="$q7Disabled" />
            </x-survey.question>

            <x-survey.question :title="$t('q8.title')" :prompt="$t('q8.prompt')">
                <x-survey.options model="form.q8_status" live :options="$opts('q8')" cols="sm:grid-cols-3" />
                @if (in_array($form->q8_status, ['current', 'past'], true))
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label">{{ $t('ui.lbl_q8_tool') }}</label>
                            <input type="text" wire:model="form.q8_tool_name" class="input" maxlength="120">
                            @error('form.q8_tool_name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label">{{ $t('ui.lbl_q8_gap') }}</label>
                            <input type="text" wire:model="form.q8_gap" class="input" maxlength="400">
                            @error('form.q8_gap') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                @endif
            </x-survey.question>

            <x-survey.question :title="$t('q9.title')" :prompt="$t('q9.prompt')">
                <x-survey.options model="form.q9_wtp" :options="$opts('q9')" />
            </x-survey.question>

            <x-survey.question :title="$t('q10.title')" :prompt="$t('q10.prompt')">
                <x-survey.options model="form.q10_beta" :options="$opts('q10')" cols="sm:grid-cols-3" />
                <div class="mt-4 space-y-3 rounded-xl bg-slate-50 p-4">
                    <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
                        <input type="checkbox" wire:model.live="form.beta_whatsapp_consent" class="size-4 accent-brand-600">
                        {{ $t('ui.lbl_q10_wa_consent') }}
                    </label>
                    @if ($form->beta_whatsapp_consent)
                        <div>
                            <label class="label">{{ $t('ui.lbl_q10_wa_other') }}</label>
                            <input type="tel" inputmode="numeric" maxlength="14" wire:model="form.beta_whatsapp_number" class="input" placeholder="{{ $t('ui.lbl_q10_wa_same') }}">
                            @error('form.beta_whatsapp_number') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>
            </x-survey.question>
        </x-survey.section>

        {{-- Verification --}}
        <x-survey.section number="✓" :title="$t('ui.sec_verify')">
            <div class="q-block border-0 pt-0">
                <h3 class="q-title mb-3">{{ $t('ui.lbl_warmth') }} <span class="req">*</span></h3>
                <div class="grid grid-cols-5 gap-2">
                    @foreach ($warmthLevels as $score => $label)
                        <label class="chip flex-col items-center gap-0 px-1 py-2.5 text-center" wire:key="warmth-{{ $score }}">
                            <input type="radio" value="{{ $score }}" wire:model="form.warmth_score" class="sr-only">
                            <span class="text-lg font-semibold">{{ $score }}</span>
                            <span class="text-[11px] font-medium text-slate-500">{{ $t('warmth.'.$score) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('form.warmth_score') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="customer_quote">{{ $t('ui.lbl_quote') }}</label>
                <textarea id="customer_quote" rows="2" maxlength="500" wire:model="form.customer_quote" class="input" placeholder="{{ $t('ui.ph_quote') }}"></textarea>
                @error('form.customer_quote') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="photo">{{ $t('ui.lbl_photo') }}</label>
                    <input id="photo" type="file" accept="image/*" capture="environment" wire:model="form.photo"
                           class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                    <p class="hint">{{ $t('ui.hint_photo') }}</p>
                    <div wire:loading wire:target="form.photo" class="hint">Uploading…</div>
                    @error('form.photo') <p class="field-error">{{ $message }}</p> @enderror
                    @if ($form->photo && ! $errors->has('form.photo'))
                        <img src="{{ $form->photo->temporaryUrl() }}" alt="" class="mt-3 h-28 w-auto rounded-lg border border-slate-200 object-cover">
                    @elseif ($entry?->proof_photo_path)
                        <p class="hint mt-3">{{ $t('ui.lbl_current_photo') }}:</p>
                        <img src="{{ route('entries.photo', $entry) }}" alt="" class="mt-1 h-28 w-auto rounded-lg border border-slate-200 object-cover">
                    @endif
                </div>

                <div x-data="{ status: '', busy: false }">
                    <span class="label">{{ $t('ui.lbl_gps') }}</span>
                    <button type="button" class="btn-secondary w-full" :disabled="busy"
                            @click="busy = true; status = ''; navigator.geolocation.getCurrentPosition(
                                (p) => { $wire.set('form.gps_lat', String(p.coords.latitude.toFixed(7)), false); $wire.set('form.gps_lng', String(p.coords.longitude.toFixed(7)), false); $wire.set('form.gps_accuracy', String(Math.round(p.coords.accuracy)), true); busy = false; status = 'ok'; },
                                () => { busy = false; status = 'fail'; },
                                { enableHighAccuracy: true, timeout: 15000 })">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                        <span x-text="busy ? '…' : @js($t('ui.btn_gps'))"></span>
                    </button>
                    @if ($form->gps_lat)
                        <p class="mt-2 text-xs font-medium text-emerald-700">✓ {{ $t('ui.gps_captured') }}: {{ $form->gps_lat }}, {{ $form->gps_lng }} @if ($form->gps_accuracy) (±{{ (int) $form->gps_accuracy }} m) @endif</p>
                    @endif
                    <p x-show="status === 'fail'" x-cloak class="field-error">{{ $t('ui.gps_failed') }}</p>
                </div>
            </div>
        </x-survey.section>

        <div class="sticky bottom-16 z-20 -mx-4 border-t border-slate-200 bg-white/95 px-4 py-3 backdrop-blur sm:static sm:mx-0 sm:rounded-2xl sm:border sm:p-4">
            <div class="flex gap-3">
                @if ($entry)
                    <a href="{{ route('entries.show', $entry) }}" class="btn-secondary">Cancel</a>
                @endif
                <button type="submit" class="btn-primary flex-1 py-3 text-[15px]" wire:loading.attr="disabled" wire:target="save, form.photo">
                    <span wire:loading.remove wire:target="save">{{ $entry ? $t('ui.btn_update') : $t('ui.btn_submit') }}</span>
                    <span wire:loading wire:target="save">Saving…</span>
                </button>
            </div>
        </div>
    </form>
</div>
