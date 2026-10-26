@extends('layouts.admin')

@section('title', 'Follow-up Management | KFHI-CMS')
@section('page_title', 'Follow-up Management')
@section('page_description', 'Create, assign, and monitor follow-ups across operational modules.')

@section('styles')
<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card, .panel {
        background: var(--white, #fff);
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 16px;
        box-shadow: 0 2px 5px #14233605;
    }

    .stat-card {
        padding: 20px;
    }

    .stat-label {
        color: var(--muted, #718096);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-number {
        color: var(--ink, #142336);
        font-size: 24px;
        font-weight: 800;
        margin-top: 6px;
        letter-spacing: -0.03em;
    }

    .stat-card.overdue .stat-number {
        color: #b33a3a;
    }

    .panel {
        padding: 24px;
        margin-bottom: 24px;
    }

    .panel-heading {
        margin-bottom: 18px;
    }

    .panel-heading h2 {
        color: var(--ink, #142336);
        font-size: 15px;
        font-weight: 700;
    }

    .panel-heading p {
        color: var(--muted, #718096);
        font-size: 12px;
        margin-top: 4px;
    }

    .create-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .field label {
        color: var(--ink, #142336);
        font-size: 12px;
        font-weight: 600;
    }

    .field small {
        color: var(--muted, #718096);
        font-size: 11px;
    }

    .field-wide {
        grid-column: 1 / -1;
    }

    .create-form textarea {
        min-height: 90px;
        resize: vertical;
    }

    .target-message {
        color: #b33a3a;
        font-size: 12px;
        margin-top: 4px;
    }

    .filters {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 160px 180px auto auto;
        gap: 10px;
        margin-bottom: 20px;
    }

    input, select, textarea {
        width: 100%;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 10px;
        background: var(--white, #fff);
        color: var(--ink, #142336);
        padding: 10px 14px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    input:focus, select:focus, textarea:focus {
        border-color: var(--mint, #36c99a);
        box-shadow: 0 0 0 3px rgba(54, 201, 154, 0.12);
    }

    .button {
        display: inline-block;
        border: 0;
        border-radius: 10px;
        padding: 10px 18px;
        background: var(--green, #07835e);
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
        transition: background 0.15s;
    }

    .button:hover {
        background: var(--forest-2, #075b46);
    }

    .button-muted {
        background: var(--white, #fff);
        color: var(--muted, #718096);
        border: 1px solid var(--line, #e3e9ee);
    }

    .button-muted:hover {
        background: var(--canvas, #f7f9fc);
        color: var(--ink, #142336);
    }

    .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
        font-size: 13px;
    }

    th {
        background: var(--canvas, #f7f9fc);
        color: var(--muted, #718096);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        padding: 13px 14px;
        border-bottom: 1px solid var(--line, #e3e9ee);
    }

    td {
        padding: 14px;
        border-bottom: 1px solid var(--line, #e3e9ee);
        vertical-align: top;
        color: var(--ink, #142336);
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: var(--canvas, #f7f9fc);
    }

    .child-name {
        color: var(--ink, #142336);
        font-size: 13px;
        font-weight: 700;
    }

    .muted {
        color: var(--muted, #718096);
        font-size: 11px;
        margin-top: 4px;
    }

    .module-tag {
        display: inline-block;
        color: #087a56;
        background: #e9fbf3;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid #d7f5e9;
    }

    .description {
        max-width: 220px;
        color: var(--ink, #142336);
        font-size: 12px;
        line-height: 1.4;
    }

    .row-controls {
        display: grid;
        gap: 8px;
        min-width: 180px;
    }

    .row-controls textarea {
        min-height: 60px;
        resize: vertical;
        font-size: 12px;
    }

    .row-controls .button {
        justify-self: start;
        padding: 6px 12px;
        font-size: 11px;
    }

    .status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending { background: #fff6df; color: #ac5e0b; }
    .status-in_progress { background: #eaf6ff; color: #12618b; }
    .status-completed { background: #e9fbf3; color: #087a56; }
    .status-overdue { background: #fbeaea; color: #b33a3a; }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: var(--muted, #718096);
        font-size: 13px;
    }

    .pagination {
        margin-top: 18px;
    }

    .notice, .error-notice {
        padding: 14px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .notice {
        background: #e9fbf3;
        border: 1px solid #d7f5e9;
        color: #087a56;
    }

    .error-notice {
        background: #fbeaea;
        border: 1px solid #f7dada;
        color: #b33a3a;
    }

    .error-notice ul {
        padding-left: 18px;
        margin: 4px 0 0;
    }

    @media (max-width: 1050px) {
        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .filters {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .stats {
            grid-template-columns: 1fr;
        }
        .create-form {
            grid-template-columns: 1fr;
        }
        .field-wide {
            grid-column: auto;
        }
    }
</style>
@endsection

@section('content')
@if(session('success'))
    <div class="notice" role="status">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="error-notice" role="alert">
        <strong>Please correct the following:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="stats" aria-label="Follow-up summary">
    <article class="stat-card">
        <div class="stat-label">Open follow-ups</div>
        <div class="stat-number">{{ number_format($stats['open']) }}</div>
    </article>
    <article class="stat-card">
        <div class="stat-label">Unassigned</div>
        <div class="stat-number">{{ number_format($stats['unassigned']) }}</div>
    </article>
    <article class="stat-card">
        <div class="stat-label">In progress</div>
        <div class="stat-number">{{ number_format($stats['inProgress']) }}</div>
    </article>
    <article class="stat-card overdue">
        <div class="stat-label">Overdue</div>
        <div class="stat-number">{{ number_format($stats['overdue']) }}</div>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>Create a follow-up</h2>
        <p>Choose a record from any supported module and assign an officer if known.</p>
    </div>
    <form method="POST" action="{{ route('admin.follow-ups.store') }}" class="create-form">
        @csrf
        <div class="field">
            <label for="target-module">Module</label>
            <select id="target-module" name="module" required>
                <option value="">Choose a module</option>
                @foreach($modules as $key => $label)
                    <option value="{{ $key }}" @selected(old('module') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="target-search">Find record</label>
            <input
                id="target-search"
                type="search"
                placeholder="Select a module first"
                autocomplete="off"
                disabled
            >
            <small>Search by name, code, event, or title.</small>
        </div>
        <div class="field field-wide">
            <label for="target-record">Related record</label>
            <select id="target-record" name="target_id" required disabled>
                <option value="">Select a module to load records</option>
            </select>
            <div id="target-message" class="target-message" role="status" aria-live="polite"></div>
        </div>
        <div class="field">
            <label for="follow-up-category">Category</label>
            <input
                id="follow-up-category"
                type="text"
                name="category"
                maxlength="100"
                value="{{ old('category') }}"
                placeholder="e.g. Welfare check"
            >
        </div>
        <div class="field">
            <label for="follow-up-priority">Priority</label>
            <select id="follow-up-priority" name="priority" required>
                <option value="low" @selected(old('priority') === 'low')>Low</option>
                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                <option value="high" @selected(old('priority') === 'high')>High</option>
            </select>
        </div>
        <div class="field">
            <label for="follow-up-officer">Assign officer</label>
            <select id="follow-up-officer" name="assigned_to">
                <option value="">Unassigned</option>
                @foreach($officers as $officer)
                    <option value="{{ $officer->id }}" @selected(old('assigned_to') == $officer->id)>
                        {{ $officer->name }} — {{ ucwords(str_replace('_', ' ', $officer->role)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="next-follow-up-date">Due date</label>
            <input
                id="next-follow-up-date"
                type="date"
                name="next_follow_up_date"
                value="{{ old('next_follow_up_date') }}"
            >
        </div>
        <div class="field field-wide">
            <label for="follow-up-description">Follow-up details</label>
            <textarea
                id="follow-up-description"
                name="description"
                maxlength="5000"
                required
                placeholder="Describe what needs to be followed up"
            >{{ old('description') }}</textarea>
        </div>
        <div class="field field-wide">
            <button type="submit" class="button">Create follow-up</button>
        </div>
    </form>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>Follow-up queue</h2>
        <p>Pending and completed follow-ups from every supported module.</p>
    </div>

    <form method="GET" action="{{ route('admin.follow-ups.index') }}" class="filters">
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search child, officer, or details"
            aria-label="Search follow-ups"
        >
        <select name="status" aria-label="Filter by status">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>In progress</option>
            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            <option value="overdue" @selected(request('status') === 'overdue')>Overdue</option>
            <option value="unassigned" @selected(request('status') === 'unassigned')>Unassigned</option>
        </select>
        <select name="module" aria-label="Filter by module">
            <option value="">All modules</option>
            @foreach($modules as $key => $label)
                <option value="{{ $key }}" @selected(request('module') === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="button">Apply filters</button>
        <a href="{{ route('admin.follow-ups.index') }}" class="button button-muted">Clear</a>
    </form>

    @if($followUps->isEmpty())
        <div class="empty-state">
            No follow-ups match these filters.
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Related record</th>
                        <th>Follow-up</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th>Assignment &amp; progress</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($followUps as $followUp)
                    @php
                        $isOverdue = $followUp->status !== 'completed'
                            && $followUp->next_follow_up_date
                            && $followUp->next_follow_up_date->lt(today());
                        $statusClass = $isOverdue ? 'overdue' : $followUp->status;
                    @endphp
                    <tr>
                        <td><span class="module-tag">{{ $followUp->targetModuleLabel() }}</span></td>
                        <td><div class="child-name">{{ $followUp->targetDisplayName() }}</div></td>
                        <td>
                            <div class="description">
                                <strong>{{ $followUp->category ?: 'General follow-up' }}</strong>
                                <div class="muted">{{ $followUp->description ?: 'No description provided.' }}</div>
                            </div>
                        </td>
                        <td>
                            {{ $followUp->next_follow_up_date?->format('M d, Y') ?? 'Not scheduled' }}
                            @if($isOverdue)
                                <div class="muted" style="color: #b33a3a;">Overdue</div>
                            @endif
                        </td>
                        <td>
                            <span class="status status-{{ $statusClass }}">
                                {{ $isOverdue ? 'Overdue' : ucfirst(str_replace('_', ' ', $followUp->status)) }}
                            </span>
                            <div class="muted">Priority: {{ ucfirst($followUp->priority) }}</div>
                        </td>
                        <td>
                            <form
                                method="POST"
                                action="{{ route('admin.follow-ups.update', $followUp) }}"
                                class="row-controls"
                            >
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="filter_status" value="{{ request('status') }}">
                                <input type="hidden" name="filter_module" value="{{ request('module') }}">
                                <input type="hidden" name="filter_search" value="{{ request('search') }}">
                                <select name="assigned_to" aria-label="Assign officer">
                                    <option value="">Unassigned</option>
                                    @foreach($officers as $officer)
                                        <option
                                            value="{{ $officer->id }}"
                                            @selected((string) $followUp->assigned_to === (string) $officer->id)
                                        >
                                            {{ $officer->name }} — {{ ucwords(str_replace('_', ' ', $officer->role)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="status" aria-label="Update status">
                                    <option value="pending" @selected($followUp->status === 'pending')>Pending</option>
                                    <option value="in_progress" @selected($followUp->status === 'in_progress')>In progress</option>
                                    <option value="completed" @selected($followUp->status === 'completed')>Completed</option>
                                </select>
                                <input
                                    type="date"
                                    name="next_follow_up_date"
                                    value="{{ $followUp->next_follow_up_date?->format('Y-m-d') }}"
                                    aria-label="Next follow-up date"
                                >
                                <textarea
                                    name="action_taken"
                                    maxlength="5000"
                                    placeholder="Record progress or action taken"
                                    aria-label="Progress notes"
                                >{{ $followUp->action_taken }}</textarea>
                                <button type="submit" class="button">Save changes</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $followUps->links() }}</div>
    @endif
</section>
@endsection

@section('scripts')
<script>
    const moduleSelect = document.getElementById('target-module');
    const targetSearch = document.getElementById('target-search');
    const targetSelect = document.getElementById('target-record');
    const targetMessage = document.getElementById('target-message');
    const targetsUrl = @json(route('admin.follow-ups.targets'));
    let searchTimer;
    let activeRequest;

    async function loadTargets() {
        const module = moduleSelect.value;
        const search = targetSearch.value.trim();
        targetSelect.replaceChildren(new Option(
            module ? 'Loading records...' : 'Select a module to load records',
            ''
        ));
        targetSelect.disabled = true;
        targetMessage.textContent = '';
        targetSearch.disabled = !module;

        if (!module) {
            return;
        }

        if (activeRequest) {
            activeRequest.abort();
        }
        activeRequest = new AbortController();

        const params = new URLSearchParams({ module, search });

        try {
            const response = await fetch(`${targetsUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: activeRequest.signal
            });
            if (!response.ok) {
                throw new Error(`Request failed with status ${response.status}`);
            }

            const result = await response.json();
            targetSelect.replaceChildren(new Option('Choose a related record', ''));

            for (const record of result.data) {
                targetSelect.add(new Option(record.label, record.id));
            }

            targetSelect.disabled = result.data.length === 0;
            if (result.data.length === 0) {
                targetMessage.textContent = search
                    ? 'No records match this search.'
                    : 'No records are available in this module.';
            } else if (result.data.length === 30) {
                targetMessage.textContent = 'Showing the first 30 matches. Refine your search to find another record.';
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            targetSelect.replaceChildren(new Option('Records could not be loaded', ''));
            targetMessage.textContent = 'Could not load records. Please change the search or try again.';
            console.error('Unable to load follow-up targets.', error);
        }
    }

    moduleSelect.addEventListener('change', loadTargets);
    targetSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadTargets, 250);
    });

    if (moduleSelect.value) {
        loadTargets();
    }
</script>
@endsection