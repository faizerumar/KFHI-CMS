@extends('layouts.admin')

@section('title', 'Event Management')
@section('page_title', 'Event Management')
@section('page_description', 'Plan, organize, and monitor events, attendee registers, and assessment surveys.')

@section('styles')
<style>
    .top-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .event-card {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }

    .event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px #14233608;
        border-color: var(--mint, #36c99a);
    }

    .event-code {
        display: inline-block;
        font-family: monospace;
        font-weight: 700;
        font-size: 11px;
        color: #087a56;
        background: #e9fbf3;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .event-card h2 {
        font-size: 15px;
        color: var(--ink, #142336);
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .event-info {
        font-size: 12px;
        color: var(--muted, #718096);
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 18px;
        padding: 12px;
        background: var(--canvas, #f7f9fc);
        border-radius: 12px;
        border: 1px solid var(--line, #e3e9ee);
    }

    .event-info strong {
        color: var(--ink, #142336);
    }

    .event-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
        border-top: 1px solid var(--line, #e3e9ee);
        padding-top: 14px;
    }

    .btn-small {
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background 0.15s;
    }

    .btn-view { background: #eaf6ff; color: #12618b; }
    .btn-view:hover { background: #d3edff; }

    .btn-attendance { background: #e9fbf3; color: #087a56; }
    .btn-attendance:hover { background: #d7f5e9; }

    .btn-questionnaire { background: #f3edff; color: #7137b4; }
    .btn-questionnaire:hover { background: #e5d8ff; }

    .btn-edit { background: #fff6df; color: #ac5e0b; }
    .btn-edit:hover { background: #fdecc5; }

    .btn-delete { background: #fbeaea; color: #b33a3a; }
    .btn-delete:hover { background: #f7dada; }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        background: var(--white, #fff);
        border-radius: 16px;
        border: 1px solid var(--line, #e3e9ee);
        box-shadow: 0 2px 5px #14233605;
    }

    .empty-state h2 {
        color: var(--ink, #142336);
        margin-bottom: 6px;
        font-size: 16px;
    }

    .empty-state p {
        color: var(--muted, #718096);
        margin-bottom: 20px;
        font-size: 13px;
    }

    .btn-theme-primary {
        padding: 10px 18px;
        border-radius: 10px;
        background: var(--green, #07835e);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-theme-primary:hover {
        background: var(--forest-2, #075b46);
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('events.create') }}" class="btn-theme-primary">
        + Create New Event
    </a>
</div>

@if($events->count())
    <div class="events-grid">
        @foreach($events as $event)
            <div class="event-card">
                <div>
                    <span class="event-code">{{ $event->event_code }}</span>
                    <h2>{{ $event->title }}</h2>

                    <div class="event-info">
                        <div>📅 {{ $event->event_date?->format('d M Y') }}</div>
                        @if($event->start_time)
                            <div>⏰ {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }}
                                @if($event->end_time) - {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }} @endif
                            </div>
                        @endif
                        @if($event->location)
                            <div>📍 {{ $event->location }}</div>
                        @endif
                        <div>Status: <strong>{{ ucfirst($event->status) }}</strong></div>
                    </div>
                </div>

                <div class="event-actions">
                    <a href="{{ route('events.show', $event) }}" class="btn-small btn-view">Open</a>
                    <a href="{{ route('events.attendance.index', $event) }}" class="btn-small btn-attendance">Attendance</a>
                    <a href="{{ route('events.questionnaires.index', $event) }}" class="btn-small btn-questionnaire">Surveys</a>
                    <a href="{{ route('events.edit', $event) }}" class="btn-small btn-edit">Edit</a>
                    <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-small btn-delete">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h2>No Events Created Yet</h2>
        <p>Create your first KFHI event to track attendance and deploy questionnaires.</p>
        <a href="{{ route('events.create') }}" class="btn-theme-primary">+ Create First Event</a>
    </div>
@endif
@endsection