<?php

namespace App\Http\Controllers;

use App\Models\SurveyResponse;
use App\Services\SurveyEntryService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProofPhotoController extends Controller
{
    public function __invoke(SurveyResponse $entry): StreamedResponse
    {
        Gate::authorize('view', $entry);
        abort_unless(SurveyEntryService::photoExists($entry->proof_photo_path), 404);

        return Storage::disk('local')->response($entry->proof_photo_path, null, [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
