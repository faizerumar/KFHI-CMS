@extends('layouts.admin')

@section('title', 'Attendance - ' . $event->title)
@section('page_title', 'Event Attendance')
@section('page_description', $event->title . ' • ' . $event->event_code)

@section('styles')
<style>
    .top-bar {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 18px;
    }

    .scanner-card {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
        margin-bottom: 20px;
    }

    .scanner-icon {
        font-size: 40px;
        margin-bottom: 12px;
    }

    .scanner-card h2 {
        color: var(--ink, #142336);
        margin-bottom: 6px;
        font-size: 16px;
    }

    .scanner-card p {
        color: var(--muted, #718096);
        margin-bottom: 20px;
        font-size: 13px;
    }

    .token-form {
        max-width: 500px;
        margin: 0 auto;
    }

    .token-form input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 10px;
        outline: none;
        background: var(--white, #fff);
        color: var(--ink, #142336);
        transition: border-color 0.15s;
    }

    .token-form input:focus {
        border-color: var(--mint, #36c99a);
        box-shadow: 0 0 0 3px rgba(54, 201, 154, 0.12);
    }

    .scan-btn {
        width: 100%;
        padding: 11px 18px;
        border: none;
        border-radius: 10px;
        background: var(--green, #07835e);
        color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }

    .scan-btn:hover {
        background: var(--forest-2, #075b46);
    }

    .result {
        max-width: 500px;
        margin: 16px auto 0;
        padding: 16px;
        border-radius: 12px;
        display: none;
        font-size: 13px;
        text-align: left;
    }

    .result.success {
        display: block;
        background: #e9fbf3;
        border: 1px solid #d7f5e9;
        color: #087a56;
    }

    .result.error {
        display: block;
        background: #fbeaea;
        border: 1px solid #f7dada;
        color: #b33a3a;
    }

    .child-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink, #142336);
        margin-bottom: 4px;
    }

    .child-code {
        color: var(--muted, #718096);
        font-size: 12px;
    }

    .attendance-section {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
    }

    .attendance-section h2 {
        color: var(--ink, #142336);
        margin-bottom: 16px;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-wrapper {
        overflow-x: auto;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    th, td {
        padding: 13px 14px;
        text-align: left;
        border-bottom: 1px solid var(--line, #e3e9ee);
    }

    th {
        background: #f3f6f9;
        color: var(--muted, #718096);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    td {
        color: var(--ink, #142336);
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: var(--canvas, #f7f9fc);
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e9fbf3;
        color: #087a56;
        font-size: 10px;
        font-weight: 700;
    }

    .empty {
        text-align: center;
        padding: 40px;
        color: var(--muted, #718096);
        font-size: 13px;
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
</style>
@endsection

@section('content')
<div class="top-bar">
    <a href="{{ route('events.show', $event) }}" class="btn-theme-secondary">
        ← Back to Event
    </a>
</div>

<div class="scanner-card">
    <div class="scanner-icon">📷</div>
    <h2>QR Attendance Scanner</h2>
    <p>Scan a child's secure QR code to mark attendance.</p>
    
    <div id="reader" style="max-width: 400px; margin: 0 auto 20px;"></div>

    <form id="scanForm" class="token-form">
        @csrf
        <input
            type="text"
            id="token"
            name="token"
            placeholder="Enter QR token for testing"
            autocomplete="off"
            required
        >
        <button type="submit" class="scan-btn">
            Mark Attendance
        </button>
    </form>

    <div id="result" class="result"></div>
</div>

<div class="attendance-section">
 <h2>
    <span>Attendance List</span>
    <span style="display:flex; align-items:center; gap:12px; font-size:12px; color: var(--muted, #718096); font-weight: normal;">
        ({{ $attendances->count() }} records)
        @if($attendances->count())
            <a href="{{ route('events.attendance.export', $event) }}"
               class="btn-theme-secondary"
               style="color: var(--green, #07835e); border-color: var(--green, #07835e);">
                ⬇ Export CSV
            </a>
        @endif
    </span>
</h2>

    @if($attendances->count())
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Child Code</th>
                        <th>Child Name</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $attendance->child->child_code }}</strong></td>
                            <td>
                                {{ trim(
                                    $attendance->child->first_name . ' ' .
                                    $attendance->child->middle_name . ' ' .
                                    $attendance->child->last_name
                                ) }}
                            </td>
                            <td>{{ $attendance->attendance_time?->format('h:i A') }}</td>
                            <td>
                                <span class="status">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty">
            No attendance has been recorded for this event yet.
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const form = document.getElementById('scanForm');
    const result = document.getElementById('result');
    const tokenInput = document.getElementById('token');

    async function processToken(token) {
        result.className = 'result';
        result.innerHTML = '';

        try {
            const response = await fetch(
                "{{ route('events.attendance.scan', $event) }}",
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ token: token })
                }
            );

            const data = await response.json();

            if (data.success) {
                result.className = 'result success';
                result.innerHTML = `
                    <div class="child-name">${data.child.name}</div>
                    <div class="child-code">Child Code: ${data.child.child_code}</div>
                    <div style="margin-top: 6px; font-weight: 600;">✓ ${data.message}</div>
                `;
                tokenInput.value = '';
                setTimeout(() => {
                    window.location.reload();
                }, 1200);
            } else {
                result.className = 'result error';
                result.innerHTML = `<strong>${data.message}</strong>`;
            }
        } catch (error) {
            result.className = 'result error';
            result.innerHTML = `<strong>Something went wrong while processing the QR code.</strong>`;
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const token = tokenInput.value.trim();
        if (!token) return;
        processToken(token);
    });

    function onScanSuccess(decodedText) {
        let token = decodedText;
        const marker = '/qr/scan/';
        if (decodedText.includes(marker)) {
            token = decodedText.split(marker)[1];
        }
        processToken(token);
    }

    function onScanFailure(error) {
        // Ignore normal scanning failures.
    }

    const html5QrCode = new Html5Qrcode("reader");

    Html5Qrcode.getCameras()
        .then(cameras => {
            if (cameras && cameras.length) {
                const cameraId = cameras[0].id;
                html5QrCode.start(
                    cameraId,
                    {
                        fps: 10,
                        qrbox: { width: 220, height: 220 }
                    },
                    onScanSuccess,
                    onScanFailure
                );
            }
        })
        .catch(error => {
            console.log('Camera access unavailable:', error);
        });
</script>
@endsection