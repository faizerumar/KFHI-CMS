<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Officer Dashboard - KFHI CMS</title>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f8f5; color: #1f2937; font-family: Arial, sans-serif; }
        .main-content { max-width: 1500px; margin: auto; padding: 28px 36px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 15px; padding-bottom: 22px; border-bottom: 1px solid #e2e8e4; }
        .header h1 { margin: 0; font-size: 24px; }
        .signed-in { color: #64748b; font-size: 14px; }
        .signed-in strong { color: #2e7d32; }
        .welcome { margin: 28px 0 22px; }
        .welcome h2 { margin: 0 0 7px; font-size: 27px; }
        .welcome p, .muted { color: #6b7280; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .stat-card, .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 13px; }
        .stat-card { padding: 20px; }
        .stat-title { color: #64748b; font-size: 13px; }
        .stat-value { margin-top: 9px; color: #2e7d32; font-size: 30px; font-weight: 700; }
        .summary { margin-top: 22px; }
        .summary-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
        .summary-item { padding: 14px; border-radius: 9px; background: #f8faf8; }
        .summary-item strong { display: block; margin-top: 6px; font-size: 21px; }
        .sections { display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 22px; }
        .panel { padding: 20px; min-width: 0; }
        .panel h3 { margin: 0 0 15px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #eef1ef; text-align: left; font-size: 13px; vertical-align: top; }
        th { color: #64748b; font-size: 11px; text-transform: uppercase; }
        .badge { display: inline-block; border-radius: 999px; background: #eef6ef; color: #2e7d32; padding: 5px 9px; font-size: 11px; }
        .badge.overdue { background: #fff0ed; color: #a33c2b; }
        .badge.done { background: #edf2f7; color: #475569; }
        .child-list { display: grid; gap: 11px; }
        .child-row { padding: 12px 0; border-bottom: 1px solid #eef1ef; }
        .child-row strong { display: block; margin-bottom: 4px; }
        .empty { padding: 18px 0; color: #6b7280; font-size: 14px; }
        .notice { margin: 16px 0; padding: 12px 15px; border-radius: 8px; background: #e8f5e9; color: #276b38; }
        .visit-form { display: grid; min-width: 190px; gap: 6px; }
        .visit-form select, .visit-form input, .visit-form textarea { width: 100%; padding: 7px; border: 1px solid #d5ddd7; border-radius: 6px; font: inherit; font-size: 12px; }
        .visit-form textarea { min-height: 52px; resize: vertical; }
        .visit-form button { padding: 8px; border: 0; border-radius: 6px; background: #2e7d32; color: white; cursor: pointer; }
        .validation-errors { margin: 12px 0; color: #a33c2b; font-size: 13px; }
        @media (max-width: 950px) { .stats { grid-template-columns: repeat(2, 1fr); } .summary-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 650px) { .main-content { padding: 20px 15px; } .header { align-items: flex-start; flex-direction: column; } .stats { grid-template-columns: 1fr 1fr; gap: 10px; } .stat-card { padding: 15px; } .stat-value { font-size: 25px; } }
        /* Match the shared admin and child officer dashboard visual system. */
        body { background:#f7f9fc; color:#142336; font-family:Arial,Helvetica,sans-serif; }
        .main-content { width:auto; max-width:none; min-width:0; flex:1 1 0%; margin:0; padding:0 34px 42px; }
        .header { min-height:66px; margin:0 0 22px; padding:0; border-bottom:1px solid #e3e9ee; }
        .header h1 { color:#142336; font-size:17px; }
        .signed-in { padding:8px 12px; border:1px solid #e3e9ee; border-radius:10px; background:#fff; color:#718096; font-size:11px; }
        .signed-in strong { display:block; margin-top:3px; color:#142336; font-size:13px; }
        .welcome { position:relative; overflow:hidden; margin:0 0 22px; padding:26px 32px; border-radius:23px; background:linear-gradient(110deg,#07533f 0%,#08725a 68%,#168875 100%); color:#fff; box-shadow:0 12px 24px #07533f20; }
        .welcome::after { position:absolute; top:-80px; right:40px; width:260px; height:260px; border:30px solid #ffffff10; border-radius:50%; content:""; }
        .welcome h2 { position:relative; z-index:1; margin:0 0 8px; color:#fff; font-size:clamp(22px,3vw,28px); letter-spacing:-.03em; }
        .welcome p { position:relative; z-index:1; color:#d2ece3; font-size:12px; }
        .stats { grid-template-columns:repeat(4,minmax(0,1fr)); gap:13px; }
        .stat-card,.panel { border:1px solid #e3e9ee; border-radius:15px; background:#fff; box-shadow:0 2px 5px #14233606; }
        .stat-card { min-height:125px; padding:17px 18px; }
        .stat-title { color:#718096; font-size:12px; }
        .stat-value { margin-top:12px; color:#087957; font-size:26px; letter-spacing:-.03em; }
        .panel { padding:21px; }
        .panel h3 { color:#142336; font-size:14px; }
        .summary { margin-top:20px; }
        .summary-grid { gap:10px; }
        .summary-item { padding:14px; border:1px solid #e6ebef; border-radius:11px; background:#fafbfd; }
        .summary-item strong { color:#142336; }
        .sections { gap:16px; margin-top:20px; }
        .table-wrap { max-width:100%; overflow-x:auto; border:1px solid #e3e9ee; border-radius:12px; }
        .table-wrap table { min-width:760px; }
        th { background:#f7f9fc; color:#718096; }
        td { color:#344256; }
        .badge { background:#e9fbf3; color:#087a56; }
        .notice { border:1px solid #c9eddd; background:#e9f8f1; color:#176b4d; }
        .visit-form button { border-radius:8px; background:#087957; }
        @media(max-width:1100px) { .main-content { padding-right:22px; padding-left:22px; }.stats { grid-template-columns:repeat(2,minmax(0,1fr)); }.summary-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
        @media(max-width:760px) { .main-content { padding:0 16px 28px; }.header { min-height:58px; margin-bottom:14px; }.welcome { padding:21px; }.sections { gap:12px; }.panel { padding:16px; } }
        @media(max-width:420px) { .header { align-items:flex-start; flex-direction:column; padding:12px 0; }.stats { grid-template-columns:1fr 1fr; }.summary-grid { grid-template-columns:1fr 1fr; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="officer-app-shell">
    <aside class="officer-sidebar">@include('field_officer.partials.sidebar-nav')</aside>
    <main class="main-content">
        <header class="header">
            <h1>Field Officer Dashboard</h1>
            <div class="signed-in">Field Officer &nbsp; <strong>{{ auth()->user()->name }}</strong></div>
        </header>
        <section class="welcome">
            <h2>{{ $greeting }}, {{ auth()->user()->name }}</h2>
            <p>Your assigned follow-ups and upcoming field work are shown here.</p>
        </section>
        @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="validation-errors" role="alert">Please review the follow-up update and try again.</div>@endif
        <section class="stats" id="assignments" aria-label="Assignment overview">
            <div class="stat-card"><div class="stat-title">Open Assignments</div><div class="stat-value">{{ $stats['open'] }}</div></div>
            <div class="stat-card"><div class="stat-title">Due Today</div><div class="stat-value">{{ $stats['due_today'] }}</div></div>
            <div class="stat-card"><div class="stat-title">Overdue Visits</div><div class="stat-value">{{ $stats['overdue'] }}</div></div>
            <div class="stat-card"><div class="stat-title">Completed Follow-ups</div><div class="stat-value">{{ $stats['completed'] }}</div></div>
        </section>
        <section class="panel summary" id="work-summary">
            <h3>My Work Summary</h3>
            <div class="summary-grid">
                <div class="summary-item"><span class="muted">Total assignments</span><strong>{{ $workSummary['total'] }}</strong></div>
                <div class="summary-item"><span class="muted">Pending</span><strong>{{ $workSummary['pending'] }}</strong></div>
                <div class="summary-item"><span class="muted">In progress</span><strong>{{ $workSummary['in_progress'] }}</strong></div>
                <div class="summary-item"><span class="muted">Completed</span><strong>{{ $workSummary['completed'] }}</strong></div>
                <div class="summary-item"><span class="muted">Completion rate</span><strong>{{ $workSummary['completion_rate'] }}%</strong></div>
            </div>
        </section>
        <div class="sections">
            <section class="panel" id="visits">
                <h3>Field Visits</h3>
                @if($fieldVisits->isEmpty())
                    <div class="empty">No scheduled field visits yet. Set a next visit date when updating a follow-up.</div>
                @else
                    <div class="table-wrap"><table>
                        <thead><tr><th>Child</th><th>Visit / Follow-up</th><th>Visit date</th><th>Status</th><th>Priority</th></tr></thead>
                        <tbody>
                        @foreach($fieldVisits as $followUp)
                            @php($isOverdue = $followUp->status !== 'completed' && $followUp->next_follow_up_date->lt(today()))
                            <tr>
                                <td>{{ trim(implode(' ', array_filter([$followUp->child?->first_name, $followUp->child?->middle_name, $followUp->child?->last_name]))) ?: 'Child unavailable' }}<br><span class="muted">{{ $followUp->child?->child_code }}</span></td>
                                <td>{{ $followUp->category ?: 'Follow-up' }}<br><span class="muted">{{ \Illuminate\Support\Str::limit($followUp->description, 75) }}</span></td>
                                <td>{{ $followUp->next_follow_up_date->format('d M Y') }}</td>
                                <td><span class="badge {{ $isOverdue ? 'overdue' : ($followUp->status === 'completed' ? 'done' : '') }}">{{ $isOverdue ? 'Overdue' : ucwords(str_replace('_', ' ', $followUp->status)) }}</span></td>
                                <td>{{ ucfirst($followUp->priority) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </section>
            <section class="panel" id="follow-ups">
                <h3>Follow-ups</h3>
                @if($followUps->isEmpty())
                    <div class="empty">No follow-ups have been assigned to you yet.</div>
                @else
                    <div class="table-wrap"><table>
                        <thead><tr><th>Child</th><th>Visit / Follow-up</th><th>Due date</th><th>Status</th><th>Priority</th><th>Record visit</th></tr></thead>
                        <tbody>
                        @foreach($followUps as $followUp)
                            @php($isOverdue = $followUp->status !== 'completed' && $followUp->next_follow_up_date && $followUp->next_follow_up_date->lt(today()))
                            <tr>
                                <td>{{ trim(implode(' ', array_filter([$followUp->child?->first_name, $followUp->child?->middle_name, $followUp->child?->last_name]))) ?: 'Child unavailable' }}<br><span class="muted">{{ $followUp->child?->child_code }}</span></td>
                                <td>{{ $followUp->category ?: 'Follow-up' }}<br><span class="muted">{{ \Illuminate\Support\Str::limit($followUp->description, 75) }}</span></td>
                                <td>{{ $followUp->next_follow_up_date?->format('d M Y') ?? 'Not scheduled' }}</td>
                                <td><span class="badge {{ $isOverdue ? 'overdue' : ($followUp->status === 'completed' ? 'done' : '') }}">{{ $isOverdue ? 'Overdue' : ucwords(str_replace('_', ' ', $followUp->status)) }}</span></td>
                                <td>{{ ucfirst($followUp->priority) }}</td>
                                <td>
                                    @if($followUp->status !== 'completed')
                                        <form class="visit-form" action="{{ route('field_officer.follow-ups.update', $followUp) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="status" aria-label="Follow-up status">
                                                @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
                                                    <option value="{{ $value }}" {{ $followUp->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <input type="date" name="next_follow_up_date" value="{{ $followUp->next_follow_up_date?->format('Y-m-d') }}" aria-label="Next visit date">
                                            <textarea name="action_taken" maxlength="5000" placeholder="Visit outcome or action taken" aria-label="Visit outcome or action taken"></textarea>
                                            <button type="submit">Save visit update</button>
                                        </form>
                                    @else
                                        <span class="muted">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </section>
            <section class="panel" id="children">
                <h3>Children in Your Caseload</h3>
                @if($recentChildren->isEmpty())
                    <div class="empty">Children appear here when a follow-up is assigned to you.</div>
                @else
                    <div class="child-list">
                        @foreach($recentChildren as $child)
                            <div class="child-row">
                                <strong>{{ trim(implode(' ', array_filter([$child->first_name, $child->middle_name, $child->last_name]))) }}</strong>
                                <span class="muted">{{ $child->child_code }} · {{ $child->district ?: 'District not set' }} · {{ $child->gn_division ?: 'GN division not set' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>
</div>
</body>
</html>
