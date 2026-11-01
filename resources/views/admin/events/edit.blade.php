@extends('layouts.admin')

@section('title', 'Edit Event')
@section('page_title', 'Edit Event')
@section('page_description', 'Update the event details, status and enabled features.')

@section('styles')
<style>
    .form-card{background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:24px;box-shadow:0 2px 5px #14233605}
    .section{margin-bottom:24px}
    .section-title{color:#142336;font-size:15px;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid #e3e9ee}
    .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
    .full{grid-column:1/-1}
    .field{display:flex;flex-direction:column}
    label{font-size:12px;font-weight:600;color:#142336;margin-bottom:6px}
    .required{color:#b33a3a}
    input,textarea,select{width:100%;padding:10px 14px;border:1px solid #e3e9ee;border-radius:10px;background:#fff;color:#142336;font-size:13px;font-family:inherit;outline:none}
    input:focus,textarea:focus,select:focus{border-color:#36c99a;box-shadow:0 0 0 3px rgba(54,201,154,.12)}
    textarea{min-height:90px;resize:vertical}
    .feature-box{background:#f7f9fc;border:1px solid #e3e9ee;border-radius:12px;padding:16px;display:flex;flex-direction:column;gap:12px}
    .feature{display:flex;align-items:flex-start;gap:12px;padding:10px;border-radius:8px;cursor:pointer}
    .feature:hover{background:rgba(54,201,154,.08)}
    .feature input{width:16px;height:16px;margin-top:2px;accent-color:#07835e}
    .feature-content strong{display:block;font-size:13px;margin-bottom:3px}
    .feature-content span{display:block;color:#718096;font-size:11px;line-height:1.4}
    .error-box{background:#fbeaea;border:1px solid #f7dada;color:#b33a3a;padding:14px;border-radius:10px;margin-bottom:20px;font-size:13px}
    .error-box ul{padding-left:18px;margin:6px 0 0}
    .actions{display:flex;justify-content:flex-end;gap:10px;padding-top:20px;border-top:1px solid #e3e9ee}
    .btn-theme-primary{padding:10px 18px;border-radius:10px;background:#07835e;color:#fff;font-size:12px;font-weight:600;border:none;cursor:pointer;text-decoration:none}
    .btn-theme-primary:hover{background:#075b46}
    .btn-theme-secondary{padding:10px 18px;border-radius:10px;background:#fff;color:#718096;border:1px solid #e3e9ee;font-size:12px;font-weight:600;text-decoration:none}
    @media(max-width:700px){.grid{grid-template-columns:1fr}.full{grid-column:auto}.actions{flex-direction:column-reverse}}
</style>
@endsection

@section('content')
<div style="margin-bottom:18px">
    <a href="{{ route('events.show', $event) }}" class="btn-theme-secondary">← Back to Event</a>
</div>

<div class="form-card">
    @if($errors->any())
        <div class="error-box">
            <strong>Please correct the following:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('events.update', $event) }}">
        @csrf
        @method('PUT')

        <div class="section">
            <h2 class="section-title">Event Information</h2>
            <div class="grid">
                <div class="field">
                    <label>Event Code <span class="required">*</span></label>
                    <input type="text" name="event_code" value="{{ old('event_code', $event->event_code) }}" required>
                </div>
                <div class="field">
                    <label>Event Name <span class="required">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $event->title) }}" required>
                </div>
                <div class="field">
                    <label>Event Date <span class="required">*</span></label>
                    <input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" required>
                </div>
                <div class="field">
                    <label>Location</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}">
                </div>
                <div class="field">
                    <label>Start Time</label>
                    <input type="time" name="start_time" value="{{ old('start_time', $event->start_time ? substr($event->start_time, 0, 5) : '') }}">
                </div>
                <div class="field">
                    <label>End Time</label>
                    <input type="time" name="end_time" value="{{ old('end_time', $event->end_time ? substr($event->end_time, 0, 5) : '') }}">
                </div>
                <div class="field">
                    <label>Status <span class="required">*</span></label>
                    <select name="status" required>
                        @foreach(['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $event->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field full">
                    <label>Description</label>
                    <textarea name="description">{{ old('description', $event->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Event Features</h2>
            <div class="feature-box">
                <label class="feature">
                    <input type="checkbox" name="enable_attendance" value="1" @checked(old('enable_attendance', $event->enable_attendance))>
                    <span class="feature-content">
                        <strong>📷 QR Code Attendance</strong>
                        <span>Let officers scan child QR codes to mark attendance for this event.</span>
                    </span>
                </label>
                <label class="feature">
                    <input type="checkbox" name="enable_questionnaires" value="1" @checked(old('enable_questionnaires', $event->enable_questionnaires))>
                    <span class="feature-content">
                        <strong>📝 Questionnaires</strong>
                        <span>Let admins create assessment forms for this event.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('events.show', $event) }}" class="btn-theme-secondary">Cancel</a>
            <button type="submit" class="btn-theme-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection