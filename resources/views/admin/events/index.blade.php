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
        gap: 20px;
    }

    .event-card {
        background: #f4faf5;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 5px 5px 16px rgba(0, 70, 30, 0.07);
        border: 1px solid #e1eee4;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 70, 30, 0.12);
        border-color: #bcdac5;
    }

    .event-code {
        display: inline-block;
        font-family: monospace;
        font-weight: 700;
        font-size: 12px;
        color: #27733f;
        background: #e3f1e7;
        padding: 4px 10px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .event-card h2 {
        font-size: 18px;
        color: #205c34;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .event-info {
        font-size: 13px;
        color: #556c5c;
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
        padding: 12px;
        background: #ffffff;
        border-radius: 10px;
        border: 1px solid #e4efe7;
    }

    .event-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        border-top: 1px solid #dce8df;
        padding-top: 15px;
    }

    .btn-small {
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-view { background: #e0f0e3; color: #236b3b; }
    .btn-attendance { background: #e6f0fa; color: #1e5a8f; }
    .btn-questionnaire { background: #f2eaf7; color: #6d3a8e; }
    .btn-edit { background: #eaf1ed; color: #355d44; }
    .btn-delete { background: #fbeaea; color: #b33a3a; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f4faf5;
        border-radius: 18px;
        border: 1px solid #e1eee4;
    }

    .empty-state h2 {
        color: #205c34;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #798b7e;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('events.create') }}" class="btn btn-primary">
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
        <a href="{{ route('events.create') }}" class="btn btn-primary">+ Create First Event</a>
    </div>
@endif
@endsection