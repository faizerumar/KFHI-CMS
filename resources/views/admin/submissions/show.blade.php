@extends('layouts.admin')

@section('title', 'Submission')
@section('page_title', 'Submission Details')
@section('page_description', 'Everything this enumerator submitted.')

@section('styles')
<style>
    .sd-card{background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:24px;margin-bottom:18px}
    .sd-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px}
    .sd-item small{display:block;color:#718096;font-size:11px;margin-bottom:4px}
    .sd-item strong{font-size:14px;color:#142336}
    .sd-section{margin:22px 0 4px;padding-bottom:8px;border-bottom:2px solid #e9fbf3;color:#075b46;font-size:14px;font-weight:800}
    .sd-answer{padding:12px 0;border-bottom:1px solid #edf1f4}
    .sd-answer:last-child{border-bottom:0}
    .sd-q{color:#52665f;font-size:12px;font-weight:700;margin-bottom:5px}
    .sd-a{color:#142336;font-size:14px;white-space:pre-wrap}
    .sd-photo{width:140px;height:170px;object-fit:cover;border-radius:10px;border:1px solid #e3e9ee}
    .sd-table{width:100%;border-collapse:collapse;font-size:13px}
    .sd-table th{padding:8px;background:#f5faf8;color:#52665f;text-align:left;font-size:11px;text-transform:uppercase}
    .sd-table td{padding:8px;border-bottom:1px solid #edf1f4}
    .sd-table a{color:#087957;font-weight:700}
</style>
@endsection

@section('content')
<div style="margin-bottom:18px;display:flex;gap:10px;flex-wrap:wrap">
    <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">← Back to Submissions</a>
    <a href="{{ route('admin.submissions.export-one', $submission) }}" class="btn btn-primary">Export to Excel (CSV)</a>
</div>

<div class="sd-card">
    <div class="sd-grid">
        <div class="sd-item"><small>Enumerator</small><strong>{{ $submission->enumerator_name }}</strong></div>
        <div class="sd-item"><small>Phone</small><strong>{{ $submission->enumerator_phone ?: '-' }}</strong></div>
        <div class="sd-item"><small>Event</small><strong>{{ $submission->questionnaire?->event?->title ?? '-' }}</strong></div>
        <div class="sd-item"><small>Questionnaire</small><strong>{{ $submission->questionnaire?->title ?? '-' }}</strong></div>
        <div class="sd-item"><small>Submitted</small><strong>{{ $submission->submitted_at?->format('M j, Y g:i A') }}</strong></div>
    </div>
</div>

<div class="sd-card">
    <h3 style="margin:0 0 8px">Answers</h3>

    @php $lastSection = null; $number = 0; @endphp
    @foreach($submission->answers->sortBy(fn ($a) => $a->question?->sort_order ?? 0) as $answer)
        @php
            $q = $answer->question;
            $kind = $q?->settings['kind'] ?? null;
            $section = $q?->settings['section'] ?? null;
        @endphp

        @if($section && $section !== $lastSection)
            <div class="sd-section">{{ $section }}</div>
            @php $lastSection = $section; @endphp
        @endif

        <div class="sd-answer">
            <div class="sd-q">{{ ++$number }}. {{ $q?->question_text ?? 'Question removed' }}</div>

            @if($kind === 'photo')
                @if($answer->answer_text)
                    <a href="{{ asset('storage/' . $answer->answer_text) }}" target="_blank">
                        <img class="sd-photo" src="{{ asset('storage/' . $answer->answer_text) }}" alt="Child photo">
                    </a>
                @else
                    <div class="sd-a">-</div>
                @endif

            @elseif($kind === 'repeater')
                @php $fields = $q->settings['fields'] ?? []; $rows = is_array($answer->answer_json) ? $answer->answer_json : []; @endphp
                @if(count($rows))
                    <div style="overflow-x:auto">
                    <table class="sd-table">
                        <thead><tr>@foreach($fields as $f)<th>{{ $f['label'] }}</th>@endforeach</tr></thead>
                        <tbody>
                        @foreach($rows as $row)
                            <tr>
                            @foreach($fields as $f)
                                @php $value = $row[$f['key']] ?? null; @endphp
                                <td>
                                    @if(($f['type'] ?? '') === 'file' && $value)
                                        <a href="{{ asset('storage/' . $value) }}" target="_blank">View file</a>
                                    @else
                                        {{ $value !== null && $value !== '' ? $value : '-' }}
                                    @endif
                                </td>
                            @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="sd-a">-</div>
                @endif

            @else
                <div class="sd-a">{{ is_array($answer->answer_json) ? implode(', ', array_filter($answer->answer_json, 'is_scalar')) : ($answer->answer_text ?: '-') }}</div>
            @endif
        </div>
    @endforeach
</div>
@endsection