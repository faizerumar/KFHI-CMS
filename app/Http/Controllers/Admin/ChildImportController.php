<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ChildCsvImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChildImportController extends Controller
{
    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.children.import');
    }

    public function template(): StreamedResponse
    {
        $this->authorizeAdmin();

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ChildCsvImporter::templateHeaders(), ',', '"', '\\');
            fputcsv($out, ChildCsvImporter::templateExample(), ',', '"', '\\');
            fclose($out);
        }, 'children-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function upload(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $request->validate([
            'file'             => ['required', 'file', 'max:5120', 'extensions:csv,txt'],
            'default_district' => ['nullable', 'string', 'max:100'],
        ], [
            'file.extensions' => 'Please upload a .csv file (in Excel: Save As > CSV UTF-8).',
            'file.max'        => 'The file must be smaller than 5 MB.',
        ]);

        $token = (string) Str::uuid();
        $request->file('file')->storeAs('imports', $token . '.csv', 'local');

        session(['child_import.' . $token => [
            'update'   => $request->boolean('update_existing'),
            'district' => trim((string) $request->input('default_district', '')),
        ]]);

        return redirect()->route('children.import.preview', $token);
    }

    public function preview(string $token, ChildCsvImporter $importer): View|RedirectResponse
    {
        $this->authorizeAdmin();

        [$path, $options] = $this->resolve($token);
        $result = $importer->analyse($path, $options);

        if (isset($result['error'])) {
            return redirect()->route('children.import')->with('error', $result['error']);
        }

        return view('admin.children.import-preview', [
            'token'   => $token,
            'result'  => $result,
            'options' => $options,
        ]);
    }

    public function confirm(string $token, ChildCsvImporter $importer): RedirectResponse
    {
        $this->authorizeAdmin();
        set_time_limit(300);

        [$path, $options] = $this->resolve($token);
        $result = $importer->analyse($path, $options);

        if (isset($result['error'])) {
            return redirect()->route('children.import')->with('error', $result['error']);
        }

        $counts = $result['counts'];

        if ($counts['create'] + $counts['update'] === 0) {
            return redirect()->route('children.import.preview', $token)
                ->with('error', 'There is nothing to import.');
        }

        $saved = $importer->commit($result['rows'], (int) auth()->id());

        Storage::disk('local')->delete('imports/' . $token . '.csv');
        session()->forget('child_import.' . $token);

        $message = sprintf(
            'Import finished: %s new children added, %s updated, %s guardians saved.',
            number_format($saved['created']),
            number_format($saved['updated']),
            number_format($saved['guardians'])
        );

        if ($counts['skip'] > 0) {
            $message .= ' ' . number_format($counts['skip']) . ' existing children were skipped.';
        }
        if ($counts['error'] > 0) {
            $message .= ' ' . number_format($counts['error']) . ' rows had errors and were not imported.';
        }

        return redirect()->route('children.index')->with('success', $message);
    }

    public function errors(string $token, ChildCsvImporter $importer): StreamedResponse|RedirectResponse
    {
        $this->authorizeAdmin();

        [$path, $options] = $this->resolve($token);
        $result = $importer->analyse($path, $options);

        if (isset($result['error'])) {
            return redirect()->route('children.import')->with('error', $result['error']);
        }

        return response()->streamDownload(function () use ($result) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Line', 'Child ID', 'Name', 'Type', 'Problem'], ',', '"', '\\');

            foreach ($result['rows'] as $row) {
                foreach ($row['errors'] as $problem) {
                    fputcsv($out, [$row['line'], $row['code'], $row['name'], 'Error (row not imported)', $problem], ',', '"', '\\');
                }
                foreach ($row['warnings'] as $problem) {
                    fputcsv($out, [$row['line'], $row['code'], $row['name'], 'Warning (value left blank)', $problem], ',', '"', '\\');
                }
            }

            fclose($out);
        }, 'children-import-problems.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: string, 1: array{update: bool, district: string}} */
    private function resolve(string $token): array
    {
        abort_unless(Str::isUuid($token), 404);
        abort_unless(Storage::disk('local')->exists('imports/' . $token . '.csv'), 404);

        $options = session('child_import.' . $token, ['update' => false, 'district' => '']);

        return [Storage::disk('local')->path('imports/' . $token . '.csv'), $options];
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }
}