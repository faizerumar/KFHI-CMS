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
    .sd-answer{padding:14px 0;border-bottom:1px solid #edf1f4}
    .sd-answer:last-child{border-bottom:0}
    .sd-q{color:#52665f;font-size:12px;font-weight:700;margin-bottom:5px}
    .sd-a{color:#142336;font-size:14px;white-space:pre-wrap}
</style>
@endsection

@section('content')
<div style="margin-bottom:18px">
    <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">← Back to Submissions</a>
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
    @foreach($submission->answers as $answer)
        <div class="sd-answer">
            <div class="sd-q">{{ $answer->question?->question_text ?? 'Question removed' }}</div>
            <div class="sd-a">{{ is_array($answer->answer_json) ? implode(', ', $answer->answer_json) : ($answer->answer_text ?: '-') }}</div>
        </div>
    @endforeach
</div>
@endsection