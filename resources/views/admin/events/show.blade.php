@extends('layouts.admin')

@section('title', $event->title . ' - KFHI-CMS')
@section('page_title', 'Event Details')
@section('page_description', 'View event information, schedule, and manage available modules.')

@section('styles')
<style>
    .top-bar {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 18px;
    }

    .event-header {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
        margin-bottom: 24px;
    }

    .event-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 6px;
        color: var(--ink, #142336);
    }

    .event-code {
        color: var(--muted, #718096);
        font-size: 12px;
        font-family: monospace;
        margin-bottom: 20px;
        display: inline-block;
        background: var(--canvas, #f7f9fc);
        padding: 4px 10px;
        border-radius: 20px;
        border: 1px solid var(--line, #e3e9ee);
    }

    .event-info {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .info-box {
        background: var(--canvas, #f7f9fc);
        border-radius: 12px;
        padding: 14px;
        border: 1px solid var(--line, #e3e9ee);
    }

    .info-label {
        font-size: 10px;
        color: var(--muted, #718096);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .info-value {
        font-weight: 600;
        color: var(--ink, #142336);
        font-size: 13px;
    }

    .description {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid var(--line, #e3e9ee);
        line-height: 1.5;
        color: var(--muted, #718096);
        font-size: 13px;
    }

    .section-title {
        font-size: 15px;
        margin-bottom: 16px;
        color: var(--ink, #142336);
        font-weight: 700;
    }

    .folders {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .folder {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 24px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 2px 5px #14233605;
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        border: 1px solid var(--line, #e3e9ee);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .folder:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px #14233608;
        border-color: var(--mint, #36c99a);
    }

    .folder-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .folder h3 {
        font-size: 15px;
        color: var(--ink, #142336);
        margin-bottom: 6px;
    }

    .folder p {
        color: var(--muted, #718096);
        font-size: 12px;
        line-height: 1.4;
        margin-bottom: 16px;
    }

    .empty-message {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        color: var(--muted, #718096);
        border: 1px solid var(--line, #e3e9ee);
        font-size: 13px;
        box-shadow: 0 2px 5px #14233605;
    }

    .actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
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
        display: inline-block;
    }
    .btn-theme-primary:hover {
        background: var(--forest-2, #075b46);
    }

    .btn-theme-secondary {
        padding: 10px 18px;
        border-radius: 10px;
        background: var(--white, #fff);
        color: var(--muted, #718096);
        border: 1px solid var(--line, #e3e9ee);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s;
        display: inline-block;
    }
    .btn-theme-secondary:hover {
        background: var(--canvas, #f7f9fc);
        color: var(--ink, #142336);
    }

    @media (max-width: 700px) {
        .event-info {
            grid-template-columns: 1fr;
        }
        .folders {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="top-bar">
    <a href="{{ route('events.index') }}" class="btn-theme-secondary">
        ← Back to Events
    </a>
</div>

<div class="event-header">
    <div class="event-title">
        📁 {{ $event->title }}
    </div>

    <div class="event-code">
        Code: {{ $event->event_code }}
    </div>

    <div class="event-info">
        <div class="info-box">
            <div class="info-label">Event Date</div>
            <div class="info-value">
                {{ $event->event_date?->format('d M Y') }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Time</div>
            <div class="info-value">
                {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('h:i A') : 'Not specified' }}
                @if($event->end_time)
                    - {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                @endif
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Location</div>
            <div class="info-value">
                {{ $event->location ?? 'Not specified' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Status</div>
            <div class="info-value">
                {{ ucfirst($event->status) }}
            </div>
        </div>
    </div>

    @if($event->description)
        <div class="description">
            {{ $event->description }}
        </div>
    @endif

    <div class="actions">
        <a href="{{ route('events.edit', $event) }}" class="btn-theme-primary">
            Edit Event
        </a>
    </div>
</div>

<h2 class="section-title">Event Folders</h2>

@if($event->enable_attendance || $event->enable_questionnaires)
    <div class="folders">
        @if($event->enable_attendance)
            <a href="{{ route('events.attendance.index', $event) }}" class="folder">
                <div>
                    <div class="folder-icon">📷</div>
                    <h3>Attendance</h3>
                    <p>Scan child QR codes and manage attendance records for this event.</p>
                </div>
                <div style="color: var(--green, #07835e); font-weight: 700; font-size: 12px; margin-top: 12px;">
                    Open Attendance →
                </div>
            </a>
        @endif

        @if($event->enable_questionnaires)
            <a href="{{ route('events.questionnaires.index', $event) }}" class="folder">
                <div>
                    <div class="folder-icon">📝</div>
                    <h3>Questionnaires</h3>
                    <p>Create and manage questionnaires and collect assessment responses.</p>
                </div>
                <div style="color: var(--green, #07835e); font-weight: 700; font-size: 12px; margin-top: 12px;">
                    Open Questionnaires →
                </div>
            </a>
        @endif
    </div>
@else
    <div class="empty-message">
        No event features have been enabled for this event.
    </div>
@endif
@endsection