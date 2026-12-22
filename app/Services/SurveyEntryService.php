<?php

namespace App\Services;

use App\Models\SurveyResponse;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SurveyEntryService
{
    public const PHOTO_DIRECTORY = 'survey_proofs';

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(User $interviewer, array $attributes, ?UploadedFile $photo = null, ?string $ip = null, ?string $userAgent = null): SurveyResponse
    {
        if ($photo) {
            $attributes['proof_photo_path'] = $this->storePhoto($photo);
        }

        return SurveyResponse::create([
            ...$attributes,
            'reference_code' => $this->newReferenceCode(),
            'user_id' => $interviewer->id,
            'interviewer_name' => $interviewer->name,
            'submitted_ip' => $ip,
            'user_agent' => Str::limit((string) $userAgent, 250, ''),
        ]);
    }

    /**
     * Apply changes and record a before/after snapshot of every changed field.
     *
     * @param  array<string, mixed>  $attributes
     * @return int Number of fields that changed.
     */
    public function update(SurveyResponse $entry, User $editor, array $attributes, ?UploadedFile $photo = null, ?string $ip = null): int
    {
        if ($photo) {
            $attributes['proof_photo_path'] = $this->storePhoto($photo);
        }

        $entry->fill($attributes);

        $changes = [];
        foreach (array_keys($entry->getDirty()) as $field) {
            if (in_array($field, SurveyResponse::EDITABLE_FIELDS, true)) {
                $changes[$field] = [
                    'before' => $this->snapshot($entry->getOriginal($field)),
                    'after' => $this->snapshot($entry->getAttribute($field)),
                ];
            }
        }

        if ($changes === []) {
            return 0;
        }

        DB::transaction(function () use ($entry, $editor, $changes, $ip): void {
            $entry->edit_count++;
            $entry->last_edited_at = now();
            $entry->save();

            $entry->edits()->create([
                'user_id' => $editor->id,
                'changes' => $changes,
                'ip_address' => $ip,
            ]);
        });

        return count($changes);
    }

    public static function photoExists(?string $path): bool
    {
        return $path !== null && Storage::disk('local')->exists($path);
    }

    private function storePhoto(UploadedFile $photo): string
    {
        return $photo->store(self::PHOTO_DIRECTORY, 'local');
    }

    private function snapshot(mixed $value): mixed
    {
        return $value instanceof CarbonInterface ? $value->toDateString() : $value;
    }

    private function newReferenceCode(): string
    {
        do {
            $code = 'LR-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (SurveyResponse::where('reference_code', $code)->exists());

        return $code;
    }
}
