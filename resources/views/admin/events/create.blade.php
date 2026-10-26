@extends('layouts.admin')

@section('title', 'Create Event')
@section('page_title', 'Create New Event')
@section('page_description', 'Create an event and choose the features that will be available.')

@section('styles')
<style>
    .form-card {
        background: var(--white, #fff);
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 5px #14233605;
    }

    .section {
        margin-bottom: 24px;
    }

    .section-title {
        color: var(--ink, #142336);
        font-size: 15px;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--line, #e3e9ee);
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .full {
        grid-column: 1 / -1;
    }

    .field {
        display: flex;
        flex-direction: column;
    }

    label {
        font-size: 12px;
        font-weight: 600;
        color: var(--ink, #142336);
        margin-bottom: 6px;
    }

    .required {
        color: #b33a3a;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 10px;
        background: var(--white, #fff);
        color: var(--ink, #142336);
        font-size: 13px;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: var(--mint, #36c99a);
        box-shadow: 0 0 0 3px rgba(54, 201, 154, 0.12);
    }

    textarea {
        min-height: 90px;
        resize: vertical;
    }

    .feature-box {
        background: var(--canvas, #f7f9fc);
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .feature {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.15s;
    }

    .feature:hover {
        background: rgba(54, 201, 154, 0.08);
    }

    .feature input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--green, #07835e);
    }

    .feature-content strong {
        display: block;
        color: var(--ink, #142336);
        font-size: 13px;
        margin-bottom: 3px;
    }

    .feature-content span {
        display: block;
        color: var(--muted, #718096);
        font-size: 11px;
        line-height: 1.4;
    }

    .info-box {
        background: #e9fbf3;
        border-left: 3px solid var(--green, #07835e);
        padding: 12px 14px;
        border-radius: 8px;
        color: #087a56;
        font-size: 12px;
        line-height: 1.5;
        margin-top: 14px;
    }

    .error-box {
        background: #fbeaea;
        border: 1px solid #f7dada;
        color: #b33a3a;
        padding: 14px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .error-box ul {
        padding-left: 18px;
        margin: 6px 0 0;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid var(--line, #e3e9ee);
    }

    .btn-theme-primary {
        padding: 10px 18px;
        border-radius: 10px;
        background: var(--green, #07835e);
        color: white;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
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
    }

    .btn-theme-secondary:hover {
        background: var(--canvas, #f7f9fc);
        color: var(--ink, #142336);
    }

    @media (max-width: 700px) {
        .grid {
            grid-template-columns: 1fr;
        }
        .full {
            grid-column: auto;
        }
        .actions {
            flex-direction: column-reverse;
        }
        .actions .btn-theme-primary,
        .actions .btn-theme-secondary {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 18px;">
    <a href="{{ route('events.index') }}" class="btn-theme-secondary">
        ← Back to Events
    </a>
</div>

<div class="form-card">
    @if($errors->any())
        <div class="error-box">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('events.store') }}">
        @csrf

        <!-- Event Information -->
        <div class="section">
            <h2 class="section-title">Event Information</h2>

            <div class="grid">
                <div class="field">
                    <label>Event Code <span class="required">*</span></label>
                    <input
                        type="text"
                        name="event_code"
                        value="{{ old('event_code') }}"
                        placeholder="Example: EVT-2026-001"
                        required
                    >
                </div>

                <div class="field">
                    <label>Event Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Example: Children's Day 2026"
                        required
                    >
                </div>

                <div class="field">
                    <label>Event Date <span class="required">*</span></label>
                    <input
                        type="date"
                        name="event_date"
                        value="{{ old('event_date') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Location</label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Example: KFHI Badulla"
                    >
                </div>

                <div class="field">
                    <label>Start Time</label>
                    <input
                        type="time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                    >
                </div>

                <div class="field">
                    <label>End Time</label>
                    <input
                        type="time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                    >
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea
                        name="description"
                        placeholder="Describe the purpose or details of this event..."
                    >{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Event Features -->
        <div class="section">
            <h2 class="section-title">Event Features</h2>

            <div class="feature-box">
                <label class="feature">
                    <input
                        type="checkbox"
                        name="enable_attendance"
                        value="1"
                        {{ old('enable_attendance') ? 'checked' : '' }}
                    >
                    <span class="feature-content">
                        <strong>📷 QR Code Attendance</strong>
                        <span>Enable QR code scanning so the officer can scan a child's QR code and mark attendance for this event.</span>
                    </span>
                </label>

                <label class="feature">
                    <input
                        type="checkbox"
                        name="enable_questionnaires"
                        value="1"
                        {{ old('enable_questionnaires') ? 'checked' : '' }}
                    >
                    <span class="feature-content">
                        <strong>📝 Questionnaires</strong>
                        <span>Enable questionnaires for this event. Admins will be able to create dynamic assessment forms.</span>
                    </span>
                </label>
            </div>

            <div class="info-box">
                You can enable either feature or both. The event will appear as a dedicated workspace where Attendance and Questionnaires can be managed separately.
            </div>
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="{{ route('events.index') }}" class="btn-theme-secondary">
                Cancel
            </a>
            <button type="submit" class="btn-theme-primary">
                Create Event
            </button>
        </div>
    </form>
</div>
@endsection