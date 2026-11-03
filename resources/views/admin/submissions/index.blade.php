@extends('layouts.admin')

@section('title', 'Submissions')
@section('page_title', 'Enumerator Submissions')
@section('page_description', 'Responses submitted by enumerators through event links.')

@section('styles')
<style>
    .sub-card{background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:22px;box-shadow:0 2px 5px #14233605}
    .sub-filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
    .sub-filters select,.sub-filters input{padding:10px 12px;border:1px solid #d7e1e8;border-radius:9px;font-size:13px;min-width:200px}
    .sub-table{width:100%;border-collapse:collapse;font-size:13px}
    .sub-table th{padding:12px;background:#f5faf8;color:#52665f;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.04em}
    .sub-table td{padding:12px;border-bottom:1px solid #edf1f4;color:#3b4b59}
    .sub-name{font-weight:700;color:#142336}
    .sub-muted{display:block;color:#718096;font-size:11px;margin-top:2px}
    .sub-actions{display:flex;gap:6px}
    .sub-btn{padding:7px 10px;border:0;border-radius:7px;font-size:11px;font-weight:700;text-decoration:none;cursor:pointer}
    .sub-view{background:#e9fbf3;color:#075b46}
    .sub-del{background:#fff0ef;color:#b42318}
    .sub-empty{padding:40px;text-align:center;color:#718096}
</style>
@endsection

@section('content')
<div class="sub-card">
    <form class="sub-filters" method="GET" action="{{ route('admin.submissions.index') }}">
        <select name="event_id" onchange="this.form.submit()">
            <option value="">All events</option>
            @foreach($events as $event)
                <option value="{{ $event->id }}" @selected(request('event_id') == $event->id)>{{ $event->title }}</option>
            @endforeach
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search enumerator name">
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn btn-secondary" href="{{ route('admin.submissions.export', request()->query()) }}">Export to Excel (CSV)</a>
    </form>

    <div style="overflow-x:auto">
    <table class="sub-table">
        <thead>
            <tr><th>Enumerator</th><th>Event</th><th>Questionnaire</th><th>Answers</th><th>Submitted</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($submissions as $submission)
            <tr>
                <td>
                    <span class="sub-name">{{ $submission->enumerator_name }}</span>
                    @if($submission->enumerator_phone)<span class="sub-muted">{{ $submission->enumerator_phone }}</span>@endif
                </td>
                <td>{{ $submission->questionnaire?->event?->title ?? '-' }}</td>
                <td>{{ $submission->questionnaire?->title ?? '-' }}</td>
                <td>{{ $submission->answers_count }}</td>
                <td>{{ $submission->submitted_at?->format('M j, Y g:i A') }}</td>
                <td>
                    <div class="sub-actions">
                        <a class="sub-btn sub-view" href="{{ route('admin.submissions.show', $submission) }}">View</a>
                        <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" onsubmit="return confirm('Delete this submission?');">
                            @csrf @method('DELETE')
                            <button class="sub-btn sub-del" type="submit">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="sub-empty">No enumerator submissions yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    <div style="margin-top:16px">@include('partials.pagination', ['paginator' => $submissions])</div>
</div>
@endsection