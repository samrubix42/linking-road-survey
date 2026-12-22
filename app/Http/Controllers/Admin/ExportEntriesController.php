<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyResponse;
use App\Support\EntryFilters;
use App\Support\SurveyCatalog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportEntriesController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $filters = EntryFilters::fromRequest($request);
        $labels = SurveyCatalog::fieldLabels();
        $fields = array_values(array_diff(SurveyResponse::EDITABLE_FIELDS, ['proof_photo_path']));

        return response()->streamDownload(function () use ($filters, $labels, $fields): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Reference', 'Interviewer', 'Submitted At (IST)',
                ...array_map(fn (string $field): string => $labels[$field] ?? $field, $fields),
                'Proof Photo', 'Edits', 'Last Edited (IST)', 'Follow-up', 'Admin Notes',
            ]);

            $filters->apply(SurveyResponse::query())->with('user:id,name')
                ->lazyById(500)
                ->each(function (SurveyResponse $entry) use ($out, $fields): void {
                    fputcsv($out, [
                        $entry->reference_code,
                        $entry->user?->name ?? $entry->interviewer_name,
                        $entry->created_at?->format('d-m-Y h:i A'),
                        ...array_map(fn (string $field): string => $entry->answerLabel($field), $fields),
                        $entry->proof_photo_path ? 'Yes' : 'No',
                        $entry->edit_count,
                        $entry->last_edited_at?->format('d-m-Y h:i A') ?? '',
                        SurveyCatalog::followUpStatuses()[$entry->follow_up_status]['label'] ?? $entry->follow_up_status,
                        $entry->admin_notes,
                    ]);
                });

            fclose($out);
        }, 'linkingroad-survey-'.now()->format('Y-m-d-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
