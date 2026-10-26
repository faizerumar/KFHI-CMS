<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Follow-up Management | KFHI-CMS</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f3f7f4; color: #26352c; font-family: Arial, sans-serif; }
        .topbar { background: #fff; border-bottom: 1px solid #dce7df; padding: 16px max(22px, calc((100% - 1180px) / 2)); display:flex; justify-content:space-between; align-items:center; }
        .brand { color:#276b43; font-weight:700; font-size:18px; }
        .topbar a, .link { color:#276b43; text-decoration:none; font-weight:600; }
        main { width:min(1180px, 94%); margin:28px auto 55px; }
        h1 { margin:0; font-size:27px; }
        .intro { color:#6b7b70; margin:7px 0 22px; }
        .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px; }
        .stat, .panel, .follow-card { background:#fff; border:1px solid #e0e9e3; border-radius:12px; box-shadow:0 3px 12px #193e2510; }
        .stat { padding:17px 19px; }
        .stat-label { color:#6b7b70; font-size:13px; }
        .stat-value { font-size:25px; font-weight:700; color:#276b43; margin-top:7px; }
        .panel { padding:21px; margin-bottom:20px; }
        .panel h2 { font-size:18px; margin:0 0 5px; }
        .hint { color:#718077; font-size:13px; margin:0 0 17px; }
        .form-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; }
        .field { display:flex; flex-direction:column; gap:6px; }
        .field.wide { grid-column:1/-1; }
        label { color:#53645a; font-weight:600; font-size:13px; }
        input, select, textarea { width:100%; border:1px solid #cedbd1; border-radius:8px; padding:10px 11px; background:#fff; color:#26352c; font:inherit; }
        textarea { min-height:78px; resize:vertical; }
        .button { display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:8px; padding:10px 15px; color:#fff; background:#2d7749; text-decoration:none; font-weight:700; cursor:pointer; }
        .button:hover { background:#235f3a; }
        .button.light { background:#e8f2eb; color:#276b43; }
        .button.small { padding:8px 12px; font-size:13px; }
        .success { padding:12px 15px; margin-bottom:17px; background:#e7f5eb; color:#28683e; border:1px solid #c8e6d0; border-radius:9px; }
        .errors { padding:12px 15px; margin-bottom:17px; background:#fff0ef; color:#923a34; border:1px solid #f0cecb; border-radius:9px; }
        .errors ul { margin:5px 0 0; padding-left:20px; }
        .filters { display:grid; grid-template-columns:2fr 1fr 1fr auto auto; gap:9px; margin:17px 0; }
        .follow-card { padding:18px; margin-top:13px; }
        .card-head { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; }
        .child-name { font-size:16px; font-weight:700; color:#263b2d; }
        .muted { font-size:13px; color:#718077; margin-top:4px; }
        .badges { display:flex; flex-wrap:wrap; gap:6px; justify-content:flex-end; }
        .badge { border-radius:20px; padding:5px 9px; font-size:11px; font-weight:700; background:#eef2ef; color:#52645a; }
        .badge.high, .badge.overdue { background:#fff0ed; color:#a13f34; }
        .badge.medium { background:#fff7df; color:#8b6918; }
        .badge.low, .badge.completed { background:#e9f5ec; color:#337449; }
        .details { margin:15px 0; line-height:1.5; white-space:pre-wrap; }
        .meta { display:flex; flex-wrap:wrap; gap:8px 20px; color:#65766b; font-size:13px; }
        .update-grid { display:grid; grid-template-columns:1fr 1fr 1.2fr 1.5fr auto; gap:9px; align-items:end; margin-top:16px; padding-top:15px; border-top:1px solid #e8eee9; }
        .update-grid textarea { min-height:41px; height:41px; }
        details { margin-top:14px; border-top:1px solid #e8eee9; padding-top:12px; }
        summary { cursor:pointer; color:#276b43; font-weight:700; font-size:13px; }
        .activity { border-left:2px solid #cfe0d3; margin:12px 0 0 5px; padding:0 0 11px 13px; font-size:13px; }
        .activity strong { color:#34493b; }
        .empty { padding:30px; text-align:center; color:#718077; border:1px dashed #cbd9ce; border-radius:10px; }
        .pagination { margin-top:18px; }
        @media(max-width:800px) { .stats { grid-template-columns:repeat(2,1fr); } .form-grid { grid-template-columns:1fr 1fr; } .filters { grid-template-columns:1fr 1fr; } .filters input { grid-column:1/-1; } .update-grid { grid-template-columns:1fr 1fr; } }
        @media(max-width:520px) { .topbar { padding:14px 4%; } .stats, .form-grid, .filters, .update-grid { grid-template-columns:1fr; } .field.wide { grid-column:auto; } .card-head { display:block; } .badges { justify-content:flex-start; margin-top:10px; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="officer-app-shell">
<aside class="officer-sidebar">@include('child_officer.partials.sidebar-nav')</aside>
<div class="officer-main-shell">
<header class="topbar">
    <div class="brand">KFHI-CMS · Follow-ups</div>
    <a href="{{ route('child_officer.dashboard') }}">← Dashboard</a>
</header>
<main>
    <h1>Follow-up Management</h1>
    <p class="intro">Plan child support actions, track progress, and keep a record of each update.</p>

    @if(session('success')) <div class="success">{{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="errors">Please check the fields below.<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="stats" aria-label="Follow-up summary">
        <div class="stat"><div class="stat-label">Open follow-ups</div><div class="stat-value">{{ $stats['open'] }}</div></div>
        <div class="stat"><div class="stat-label">In progress</div><div class="stat-value">{{ $stats['in_progress'] }}</div></div>
        <div class="stat"><div class="stat-label">Overdue</div><div class="stat-value">{{ $stats['overdue'] }}</div></div>
        <div class="stat"><div class="stat-label">Upcoming</div><div class="stat-value">{{ $stats['upcoming'] }}</div></div>
    </section>

    <section class="panel" id="create-follow-up">
        <h2>Create a follow-up</h2>
        <p class="hint">Choose a child, describe the next action, and set a due date or priority.</p>
        <form method="POST" action="{{ route('child_officer.follow-ups.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="child_id">Child</label>
                    <select id="child_id" name="child_id" required>
                        <option value="">Choose a child</option>
                        @foreach($children as $child)
                            <option value="{{ $child->id }}" @selected((string) old('child_id', request('child')) === (string) $child->id)>
                                {{ $child->child_code }} · {{ trim($child->first_name.' '.$child->middle_name.' '.$child->last_name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="category">Follow-up type</label>
                    <input id="category" name="category" maxlength="100" value="{{ old('category') }}" placeholder="e.g. Welfare check">
                </div>
                <div class="field">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" required>
                        @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="assigned_to">Assign to</label>
                    <select id="assigned_to" name="assigned_to">
                        <option value="">Me ({{ auth()->user()->name }})</option>
                        @foreach($officers as $officer)
                            @if($officer->id !== auth()->id())
                                <option value="{{ $officer->id }}" @selected(old('assigned_to') == $officer->id)>{{ $officer->name }} · {{ ucwords(str_replace('_', ' ', $officer->role)) }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="next_follow_up_date">Next action due</label>
                    <input id="next_follow_up_date" type="date" name="next_follow_up_date" value="{{ old('next_follow_up_date') }}">
                </div>
                <div class="field wide">
                    <label for="description">Follow-up details</label>
                    <textarea id="description" name="description" maxlength="5000" required placeholder="Describe what needs follow-up and the intended outcome.">{{ old('description') }}</textarea>
                </div>
                <div class="field wide"><button class="button" type="submit">Create follow-up</button></div>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Follow-up queue</h2>
        <p class="hint">Search by child, type, or description. Update assignment, progress, and due dates from each record.</p>
        <form class="filters" method="GET" action="{{ route('child_officer.follow-ups.index') }}">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search children or follow-up details" aria-label="Search follow-ups">
            <select name="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed', 'overdue' => 'Overdue', 'unassigned' => 'Unassigned'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" aria-label="Filter by priority">
                <option value="">All priorities</option>
                @foreach(['high' => 'High priority', 'medium' => 'Medium priority', 'low' => 'Low priority'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="due" aria-label="Filter by due date">
                <option value="">Any due date</option>
                <option value="upcoming" @selected(request('due') === 'upcoming')>Upcoming</option>
                <option value="unscheduled" @selected(request('due') === 'unscheduled')>Unscheduled</option>
            </select>
            <button class="button" type="submit">Filter</button>
            <a class="button light" href="{{ route('child_officer.follow-ups.index') }}">Clear</a>
        </form>

        @forelse($followUps as $followUp)
            @php
                $isOverdue = $followUp->status !== 'completed' && $followUp->next_follow_up_date && $followUp->next_follow_up_date->lt(today());
                $childName = $followUp->child
                    ? trim(implode(' ', array_filter([$followUp->child->first_name, $followUp->child->middle_name, $followUp->child->last_name])))
                    : 'Child record unavailable';
            @endphp
            <article class="follow-card">
                <div class="card-head">
                    <div>
                        <div class="child-name">
                            @if($followUp->child)
                                <a class="link" href="{{ route('child_officer.children.show', $followUp->child) }}">{{ $childName }} · {{ $followUp->child->child_code }}</a>
                            @else {{ $childName }} @endif
                        </div>
                        <div class="muted">{{ $followUp->category ?: 'General follow-up' }} · Created {{ $followUp->follow_up_date?->format('M d, Y') ?? $followUp->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="badges">
                        <span class="badge {{ $followUp->priority }}">{{ ucfirst($followUp->priority) }} priority</span>
                        <span class="badge {{ $isOverdue ? 'overdue' : $followUp->status }}">{{ $isOverdue ? 'Overdue' : ucfirst(str_replace('_', ' ', $followUp->status)) }}</span>
                    </div>
                </div>
                <div class="details">{{ $followUp->description ?: 'No details provided.' }}</div>
                @if($followUp->action_taken)
                    <div class="muted" style="white-space:pre-wrap;margin:0 0 14px;"><strong>Previous progress notes:</strong><br>{{ $followUp->action_taken }}</div>
                @endif
                <div class="meta">
                    <span>Assigned: {{ $followUp->assignedTo?->name ?? 'Unassigned' }}</span>
                    <span>Due: {{ $followUp->next_follow_up_date?->format('M d, Y') ?? 'Not scheduled' }}</span>
                    <span>Updated: {{ $followUp->updated_at->format('M d, Y g:i A') }}</span>
                </div>
                <form method="POST" action="{{ route('child_officer.follow-ups.update', $followUp) }}" class="update-grid">
                    @csrf @method('PATCH')
                    <input type="hidden" name="filter_status" value="{{ request('status') }}">
                    <input type="hidden" name="filter_priority" value="{{ request('priority') }}">
                    <input type="hidden" name="filter_due" value="{{ request('due') }}">
                    <input type="hidden" name="filter_search" value="{{ request('search') }}">
                    <div class="field"><label>Assign to</label><select name="assigned_to"><option value="">Unassigned</option>@foreach($officers as $officer)<option value="{{ $officer->id }}" @selected((string) $followUp->assigned_to === (string) $officer->id)>{{ $officer->name }}</option>@endforeach</select></div>
                    <div class="field"><label>Status</label><select name="status">@foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)<option value="{{ $value }}" @selected($followUp->status === $value)>{{ $label }}</option>@endforeach</select></div>
                    <div class="field"><label>Next action due</label><input type="date" name="next_follow_up_date" value="{{ $followUp->next_follow_up_date?->format('Y-m-d') }}"></div>
                    <div class="field"><label>Progress note</label><textarea name="action_taken" maxlength="5000" placeholder="Add an update or action taken"></textarea></div>
                    <button class="button small" type="submit">Save update</button>
                </form>
                <details>
                    <summary>Update history ({{ $followUp->activities->count() }})</summary>
                    @forelse($followUp->activities as $activity)
                        <div class="activity"><strong>{{ $activity->user?->name ?? 'System' }}</strong> · {{ $activity->created_at->format('M d, Y g:i A') }}<br>{{ $activity->activity }}</div>
                    @empty
                        <p class="muted">No updates recorded yet.</p>
                    @endforelse
                </details>
            </article>
        @empty
            <div class="empty">No follow-ups match these filters. Create one above or clear the filters.</div>
        @endforelse
        <div class="pagination">{{ $followUps->links() }}</div>
    </section>
</main>
</div>
</div>
</body>
</html>
