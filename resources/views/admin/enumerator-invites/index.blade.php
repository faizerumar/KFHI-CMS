@extends('layouts.admin')
@section('title', 'Enumerator Links')
@section('page_title', 'Enumerator Access Links')
@section('page_description', 'Create event-specific links for enumerators to submit questionnaire responses.')
@section('content')
<style>.invite-panel{background:#fff;border:1px solid #e1eee4;border-radius:14px;padding:22px;margin-bottom:20px}.invite-form{display:flex;flex-wrap:wrap;align-items:end;gap:12px}.invite-form label{display:grid;gap:6px;color:#52675a;font-size:13px}.invite-form select,.invite-form input{padding:10px;border:1px solid #cbd8ce;border-radius:7px;min-width:200px}.invite-table{width:100%;border-collapse:collapse}.invite-table th,.invite-table td{text-align:left;padding:12px;border-bottom:1px solid #e7eee9}.copy-link{max-width:460px;word-break:break-all;color:#237443}.notice{padding:12px;border-radius:8px;background:#e8f5e9;color:#276b38;margin-bottom:16px}.revoke{border:0;border-radius:7px;padding:8px 10px;background:#fbeaea;color:#a33c2b;cursor:pointer}.count-pill{display:inline-block;min-width:28px;padding:4px 10px;border-radius:999px;background:#e9fbf3;color:#075b46;font-weight:700;text-align:center}</style>

@if(session('generated_link'))
    <div class="notice">
        Link created. Copy and share it with enumerators:
        <div class="copy-link" id="generated-link">{{ session('generated_link') }}</div>
        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('generated-link').textContent)">Copy link</button>
    </div>
@endif

@if(session('success'))
    <div class="notice">{{ session('success') }}</div>
@endif

<section class="invite-panel">
    <h2>Create an enumerator link</h2>
    <form class="invite-form" method="POST" action="{{ route('admin.enumerator-invites.store') }}">
        @csrf
        <label>Event
            <select name="event_id" required>
                <option value="">Choose event</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}">{{ $event->title }} · {{ $event->event_date?->format('M j, Y') }}</option>
                @endforeach
            </select>
        </label>
        <label>Expires at (optional)
            <input type="datetime-local" name="expires_at">
        </label>
        <button class="btn btn-primary" type="submit">Generate link</button>
    </form>
</section>

<section class="invite-panel">
    <h2>Generated links</h2>
    <div style="overflow-x:auto">
        <table class="invite-table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Share link</th>
                    <th>Created by</th>
                    <th>Expires</th>
                    <th>Status</th>
                    <th>Submissions</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invites as $invite)
                    <tr>
                        <td>{{ $invite->event->title }}</td>
                        <td class="copy-link">
                            <span>{{ $invite->share_url }}</span>
                            <button type="button" onclick="navigator.clipboard.writeText(@js($invite->share_url))">Copy</button>
                        </td>
                        <td>{{ $invite->creator->name }}</td>
                        <td>{{ $invite->expires_at?->format('M j, Y g:i A') ?? 'Never' }}</td>
                        <td>{{ $invite->revoked_at ? 'Revoked' : ($invite->expires_at?->isPast() ? 'Expired' : 'Active') }}</td>
                        <td>
                            <a href="{{ route('admin.submissions.index', ['event_id' => $invite->event_id]) }}" style="text-decoration:none">
                                <span class="count-pill">{{ $invite->responses_count }}</span>
                            </a>
                        </td>
                        <td>
                            @if(!$invite->revoked_at && (!$invite->expires_at || !$invite->expires_at->isPast()))
                                <form method="POST" action="{{ route('admin.enumerator-invites.destroy', $invite) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="revoke" type="submit">Revoke</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No enumerator links created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection