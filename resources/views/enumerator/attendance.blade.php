<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $event->title }} Attendance | KFHI CMS</title>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f3f8f4;color:#183d2a;font-family:Arial,sans-serif}.page{width:min(1120px,100%);margin:auto;padding:32px 22px 56px}.back{display:inline-flex;margin-bottom:20px;color:#267343;font-weight:600;text-decoration:none}.back:hover{text-decoration:underline}.heading{margin-bottom:24px}.heading h1{margin:0;font-size:clamp(26px,4vw,36px);letter-spacing:-.5px}.muted{color:#6e8174}.heading p{margin:9px 0 0;font-size:15px}.layout{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(300px,.85fr);gap:18px;align-items:start}.panel{background:#fff;border:1px solid #dce8df;border-radius:16px;padding:24px;box-shadow:0 8px 24px #1a4b2b08}.panel h2{margin:0 0 16px;font-size:21px}.camera-frame{overflow:hidden;width:100%;min-height:260px;border-radius:12px;background:#14271b;display:grid;place-items:center}.camera-frame video{display:block;width:100%;max-height:420px;object-fit:cover}.camera-placeholder{padding:24px;color:#cfdfd3;text-align:center}.camera-actions,.form-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}.button{display:inline-flex;justify-content:center;align-items:center;padding:11px 16px;border:0;border-radius:9px;background:#287843;color:#fff;font:inherit;font-weight:600;text-decoration:none;cursor:pointer}.button:hover{background:#206538}.button.secondary{background:#e8f4ea;color:#23653b}.button.secondary:hover{background:#d9ebdd}.button:disabled{opacity:.55;cursor:not-allowed}.status,.flash{margin-top:15px;padding:12px 14px;border-radius:9px;background:#eff7f0;color:#47634f;line-height:1.45}.flash{margin:0 0 18px;background:#e4f4e7;color:#1f6538}.form-row{align-items:center}.field{flex:1 1 150px;min-width:0;width:100%;padding:11px 12px;border:1px solid #cbd8ce;border-radius:9px;background:#fff;font:inherit;color:#183d2a}.field:focus{outline:3px solid #28784326;border-color:#287843}.records{grid-column:1/-1}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:580px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #e7eee9}th{color:#66796c;font-size:13px}td{font-size:14px}.status-pill{display:inline-block;padding:5px 9px;border-radius:99px;background:#e8f4ea;color:#23653b;font-size:12px;font-weight:600}.empty{padding:16px;border:1px dashed #c8d8cc;border-radius:10px;color:#718176}@media(max-width:760px){.page{padding:22px 15px 40px}.layout{grid-template-columns:1fr}.records{grid-column:auto}.panel{padding:19px}.camera-frame{min-height:210px}.form-row>*{flex:1 1 100%}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="officer-app-shell">
    <aside class="officer-sidebar">@include('enumerator.partials.sidebar')</aside>
    <div class="officer-main-shell">
<main class="page">
    <a class="back" href="{{ route('enumerator.dashboard') }}">← Back to dashboard</a>
    <header class="heading">
        <h1>{{ $event->title }} · Attendance</h1>
        <p class="muted">{{ $event->event_date?->format('M j, Y') }} · {{ $event->location ?: 'Location not set' }}</p>
    </header>

    @if(session('success'))<div class="flash" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="flash" role="alert">{{ $errors->first() }}</div>@endif

    <div class="layout">
        <section class="panel">
            <h2>Scan child QR code</h2>
            <div id="camera" class="camera-frame" aria-live="polite">
                <div id="camera-placeholder" class="camera-placeholder">Start the scanner and allow camera access when prompted.</div>
            </div>
            <p id="scan-result" class="status" role="status">Ready to scan an event attendee.</p>
            <div class="camera-actions">
                <button id="start-scan" class="button" type="button">Start camera</button>
                <button id="stop-scan" class="button secondary" type="button" disabled>Stop camera</button>
            </div>
        </section>

        <section class="panel">
            <h2>Record manually</h2>
            <p class="muted">Use the child code if a QR scan is unavailable.</p>
            <form method="POST" action="{{ route('enumerator.events.attendance.manual', $event) }}">
                @csrf
                <div class="form-row">
                    <input class="field" name="child_code" value="{{ old('child_code') }}" placeholder="Child code" required>
                    <select class="field" name="status" aria-label="Attendance status">
                        <option value="present">Present</option><option value="absent">Absent</option>
                    </select>
                    <input class="field" name="remarks" value="{{ old('remarks') }}" placeholder="Optional note">
                    <button class="button" type="submit">Save attendance</button>
                </div>
            </form>
        </section>

        <section class="panel records">
            <h2>Attendance records <span class="muted">({{ $attendances->count() }})</span></h2>
            @if($attendances->isEmpty())
                <div class="empty">No attendance records have been recorded for this event yet.</div>
            @else
                <div class="table-wrap"><table>
                    <thead><tr><th>Child</th><th>Child code</th><th>Time</th><th>Method</th><th>Status</th></tr></thead>
                    <tbody>@foreach($attendances as $attendance)
                        <tr><td>{{ trim(($attendance->child?->first_name ?? '').' '.($attendance->child?->last_name ?? '')) ?: 'Child unavailable' }}</td><td>{{ $attendance->child?->child_code ?? '—' }}</td><td>{{ $attendance->attendance_time?->format('M j, Y g:i A') ?? '—' }}</td><td>{{ ucfirst($attendance->method ?? 'manual') }}</td><td><span class="status-pill">{{ ucfirst($attendance->status) }}</span></td></tr>
                    @endforeach</tbody>
                </table></div>
            @endif
        </section>
    </div>
</main>
    </div>
</div>
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const cameraContainer = document.getElementById('camera');
    const cameraPlaceholder = document.getElementById('camera-placeholder');
    const startButton = document.getElementById('start-scan');
    const stopButton = document.getElementById('stop-scan');
    const result = document.getElementById('scan-result');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const scanUrl = @json(route('enumerator.events.attendance.scan', $event));
    let scanner = null;
    let nativeStream = null;
    let nativeVideo = null;
    let nativeDetector = null;
    let nativeFrame = null;
    let busy = false;

    function setStatus(message) { result.textContent = message; }

    async function stopScanner() {
        if (nativeFrame !== null) cancelAnimationFrame(nativeFrame);
        nativeFrame = null;
        nativeStream?.getTracks().forEach(track => track.stop());
        nativeStream = null;
        nativeVideo?.remove();
        nativeVideo = null;
        nativeDetector = null;
        if (scanner) {
            try {
                const state = scanner.getState?.();
                if (state === 2) await scanner.stop();
                scanner.clear();
            } catch (error) {
                console.warn('Unable to stop scanner cleanly.', error);
            }
            scanner = null;
        }
        startButton.disabled = false;
        stopButton.disabled = true;
        cameraPlaceholder.hidden = false;
    }

    async function recordAttendance(decodedValue) {
        if (busy) return;
        busy = true;
        startButton.disabled = true;
        setStatus('QR code detected. Recording attendance…');
        try {
            await stopScanner();
            const response = await fetch(scanUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken},
                body: JSON.stringify({token: decodedValue})
            });
            const data = await response.json();
            setStatus(data.message || 'The attendance request could not be completed.');
            if (response.ok && data.success) window.location.reload();
            else startButton.disabled = false;
        } catch (error) {
            console.error(error);
            setStatus('Could not save attendance. Check your connection and try again.');
            startButton.disabled = false;
        } finally {
            busy = false;
        }
    }

    startButton.addEventListener('click', async () => {
        if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(window.location.hostname)) {
            setStatus('Camera access requires HTTPS. Open this page on localhost or through HTTPS.');
            return;
        }
        if (!navigator.mediaDevices?.getUserMedia) {
            setStatus('This browser does not provide camera access. Use the manual attendance form.');
            return;
        }
        if (typeof Html5Qrcode === 'undefined') {
            setStatus('The QR scanner could not load. Check your connection, or record attendance manually.');
            return;
        }

        startButton.disabled = true;
        setStatus('Starting camera. Allow access if your browser asks.');
        try {
            cameraPlaceholder.hidden = true;
            if ('BarcodeDetector' in window) {
                nativeStream = await navigator.mediaDevices.getUserMedia({video: {facingMode: {ideal: 'environment'}}, audio: false});
                nativeVideo = document.createElement('video');
                nativeVideo.playsInline = true;
                nativeVideo.muted = true;
                nativeVideo.srcObject = nativeStream;
                cameraContainer.appendChild(nativeVideo);
                await nativeVideo.play();
                nativeDetector = new BarcodeDetector({formats: ['qr_code']});
                const detect = async () => {
                    if (!nativeVideo || busy) return;
                    try {
                        const codes = await nativeDetector.detect(nativeVideo);
                        if (codes.length) {
                            await recordAttendance(codes[0].rawValue);
                            return;
                        }
                    } catch (error) {
                        console.warn('QR detection failed for this frame.', error);
                    }
                    nativeFrame = requestAnimationFrame(detect);
                };
                nativeFrame = requestAnimationFrame(detect);
            } else {
                if (typeof Html5Qrcode === 'undefined') throw new Error('Scanner library unavailable');
                scanner = new Html5Qrcode('camera');
                await scanner.start({facingMode: 'environment'}, {fps: 10, qrbox: {width: 240, height: 240}}, recordAttendance, () => {});
            }
            stopButton.disabled = false;
            setStatus('Camera is on. Point it at the child’s QR code.');
        } catch (error) {
            console.error(error);
            await stopScanner();
            const message = error?.name === 'NotAllowedError'
                ? 'Camera permission was denied. Allow camera access in browser settings, then try again.'
                : error?.name === 'NotFoundError'
                    ? 'No camera was found on this device.'
                    : error?.message === 'Scanner library unavailable'
                        ? 'This browser cannot scan QR codes here. Check your connection, or record attendance manually.'
                        : 'Camera could not start. Check camera permission and use the manual form if needed.';
            setStatus(message);
        }
    });

    stopButton.addEventListener('click', async () => {
        await stopScanner();
        setStatus('Camera stopped.');
    });
</script>
</body>
</html>
