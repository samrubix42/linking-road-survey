<?php

use App\Models\SurveyResponse;
use App\Models\User;
use Livewire\Livewire;

/**
 * @return array<string, mixed>
 */
function validSurveyForm(): array
{
    return [
        'form.business_name' => 'Gariahat Sarees',
        'form.owner_name' => 'Rita Das',
        'form.owner_mobile' => '+91 98300 12345',
        'form.business_category' => 'boutique',
        'form.city' => 'Kolkata',
        'form.hub_area' => 'Gariahat / Ballygunge',
        'form.q1_channels' => ['instagram', 'whatsapp'],
        'form.q2_last_posted' => 'weekly',
        'form.q2_challenges' => ['no_time'],
        'form.q3_spend' => 'none',
        'form.q4_enquiry' => 'few_hours',
        'form.q5_handoff' => '30_60m',
        'form.q6_pain_points' => ['repeated_questions'],
        'form.q7_top_features' => ['A', 'C'],
        'form.q8_status' => 'never',
        'form.q9_wtp' => '499_999',
        'form.q10_beta' => 'yes',
        'form.warmth_score' => 4,
    ];
}

test('interviewer can sign in with mobile number', function () {
    $interviewer = User::factory()->create(['phone' => '9830000001']);

    Livewire::test('pages::auth.login')
        ->set('login', '+91 98300 00001')
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('entries.create'));

    $this->assertAuthenticatedAs($interviewer);
});

test('inactive interviewer cannot sign in', function () {
    User::factory()->inactive()->create(['phone' => '9830000002']);

    Livewire::test('pages::auth.login')
        ->set('login', '9830000002')
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasErrors('login');

    $this->assertGuest();
});

test('deactivated interviewer is signed out on next request', function () {
    $interviewer = User::factory()->inactive()->create();

    $this->actingAs($interviewer)->get(route('entries.index'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('interviewer cannot open the admin panel', function () {
    $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('interviewer submits a survey', function () {
    $interviewer = User::factory()->create();
    $this->actingAs($interviewer);

    Livewire::test('pages::field.survey-form')
        ->set(validSurveyForm())
        ->call('save')
        ->assertHasNoErrors();

    $entry = SurveyResponse::sole();
    expect($entry->user_id)->toBe($interviewer->id)
        ->and($entry->owner_mobile)->toBe('919830012345')
        ->and($entry->q6_track)->toBe('product')
        ->and($entry->q7_top_features)->toBe(['A', 'C']);
});

test('survey requires the mandatory answers', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::field.survey-form')
        ->call('save')
        ->assertHasErrors(['form.business_name', 'form.owner_mobile', 'form.q1_channels', 'form.q10_beta']);
});

test('editing an entry records before and after values', function () {
    $interviewer = User::factory()->create();
    $entry = SurveyResponse::factory()->for($interviewer)->create(['business_name' => 'Old Name', 'q10_beta' => 'no']);
    $this->actingAs($interviewer);

    Livewire::test('pages::field.survey-form', ['entry' => $entry])
        ->set('form.business_name', 'New Name')
        ->set('form.q10_beta', 'yes')
        ->call('save')
        ->assertHasNoErrors();

    $entry->refresh();
    $edit = $entry->edits()->sole();

    expect($entry->business_name)->toBe('New Name')
        ->and($entry->edit_count)->toBe(1)
        ->and($edit->user_id)->toBe($interviewer->id)
        ->and($edit->changes)->toHaveKeys(['business_name', 'q10_beta'])
        ->and($edit->changes['business_name'])->toBe(['before' => 'Old Name', 'after' => 'New Name']);
});

test('interviewer cannot view or edit another interviewers entry', function () {
    $entry = SurveyResponse::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('entries.edit', $entry))->assertForbidden();
    $this->get(route('entries.show', $entry))->assertForbidden();
    $this->get(route('entries.photo', $entry))->assertForbidden();
});

test('interviewer cannot save changes to another interviewers entry', function () {
    $entry = SurveyResponse::factory()->create(['business_name' => 'Original']);

    $this->actingAs(User::factory()->create());

    Livewire::test('pages::field.survey-form', ['entry' => $entry])->assertForbidden();

    expect($entry->fresh()->business_name)->toBe('Original')
        ->and($entry->edits()->count())->toBe(0);
});

test('entry urls use the uuid, not the sequential id', function () {
    $interviewer = User::factory()->create();
    $entry = SurveyResponse::factory()->for($interviewer)->create();

    expect($entry->uuid)->toBeString()->toHaveLength(36)
        ->and(route('entries.show', $entry))->toEndWith('/my-entries/'.$entry->uuid);

    $this->actingAs($interviewer);
    $this->get('/my-entries/'.$entry->id)->assertNotFound();
    $this->get('/my-entries/'.$entry->uuid)->assertOk();
});

test('my entries lists only the interviewers own entries', function () {
    $interviewer = User::factory()->create();
    SurveyResponse::factory()->for($interviewer)->create(['business_name' => 'Mine Boutique']);
    SurveyResponse::factory()->create(['business_name' => 'Someone Else Store']);

    $this->actingAs($interviewer)->get(route('entries.index'))
        ->assertOk()
        ->assertSee('Mine Boutique')
        ->assertDontSee('Someone Else Store');
});

test('there is no route to delete an entry', function () {
    $interviewer = User::factory()->create();
    $entry = SurveyResponse::factory()->for($interviewer)->create();

    $this->actingAs($interviewer)->delete('/my-entries/'.$entry->uuid)->assertStatus(405);
    expect(SurveyResponse::count())->toBe(1);
});

test('owner number must be exactly 12 digits', function (string $number) {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::field.survey-form')
        ->set(validSurveyForm())
        ->set('form.owner_mobile', $number)
        ->call('save')
        ->assertHasErrors('form.owner_mobile');

    expect(SurveyResponse::count())->toBe(0);
})->with(['10 digits' => '9830012345', '11 digits' => '09830012345', '13 digits' => '9198300123456']);

test('owner number is saved as the 12 digits typed', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::field.survey-form')
        ->set(validSurveyForm())
        ->set('form.owner_mobile_prefix', '0')
        ->set('form.owner_mobile', '0332 2334 4556')
        ->call('save')
        ->assertHasNoErrors(['form.owner_mobile', 'form.owner_mobile_prefix']);

    expect(SurveyResponse::sole()->owner_mobile)->toBe('033223344556');
});

test('owner number prefix must be +91 or 0', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::field.survey-form')
        ->set(validSurveyForm())
        ->set('form.owner_mobile_prefix', '44')
        ->call('save')
        ->assertHasErrors('form.owner_mobile_prefix');
});

test('editing an older entry pads its 10-digit number to 12 digits', function () {
    $interviewer = User::factory()->create();
    $entry = SurveyResponse::factory()->for($interviewer)->create(['owner_mobile' => '9830012345']);
    $this->actingAs($interviewer);

    Livewire::test('pages::field.survey-form', ['entry' => $entry])
        ->assertSet('form.owner_mobile', '919830012345');

    expect($entry->ownerDialNumber())->toBe('919830012345');
});

test('admin can add and deactivate an interviewer', function () {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('pages::admin.interviewers')
        ->call('create')
        ->set('name', 'Arjun Sen')
        ->set('phone', '98300 00009')
        ->set('email', '')
        ->set('password', 'secret123')
        ->call('save')
        ->assertHasNoErrors();

    $interviewer = User::where('phone', '9830000009')->sole();
    expect($interviewer->email)->toBeNull()->and($interviewer->is_active)->toBeTrue();

    Livewire::test('pages::admin.interviewers')->call('toggle', $interviewer->id);
    expect($interviewer->fresh()->is_active)->toBeFalse();
});

test('admin pages render with data', function () {
    $admin = User::factory()->admin()->create();
    $entry = SurveyResponse::factory()->create();

    $this->actingAs($admin);
    $this->get(route('admin.dashboard'))->assertOk()->assertSee('Interviewer Performance');
    $this->get(route('admin.entries.index', ['interviewer' => $entry->user_id]))->assertOk()->assertSee($entry->business_name);
    $this->get(route('admin.entries.show', $entry))->assertOk()->assertSee('Edit History');
    $this->get(route('admin.interviewers'))->assertOk();
    $this->get(route('admin.entries.export'))->assertOk();
});

test('app runs on Kolkata time', function () {
    expect(config('app.timezone'))->toBe('Asia/Kolkata')
        ->and(now()->timezoneName)->toBe('Asia/Kolkata');
});
