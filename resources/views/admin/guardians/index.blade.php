@extends('layouts.admin')

@section('title', 'Guardian Management')
@section('page_title', 'Guardian Management')
@section('page_description', 'Manage parent and guardian information connected to registered children.')

@section('styles')
<style>
    .card {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
        margin-bottom: 20px;
    }

    .top-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }

    .filter-card {
        background: var(--canvas, #f7f9fc);
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-input, .filter-select {
        flex: 1;
        min-width: 240px;
        padding: 10px 14px;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 10px;
        font-size: 13px;
        background: var(--white, #fff);
        color: var(--ink, #142336);
        outline: none;
        transition: border-color 0.15s;
    }

    .filter-input:focus, .filter-select:focus {
        border-color: var(--mint, #36c99a);
    }

    .table-wrapper {
        overflow-x: auto;
        background: var(--white, #fff);
        border-radius: 12px;
        border: 1px solid var(--line, #e3e9ee);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    th {
        background: #f3f6f9;
        color: var(--muted, #718096);
        text-align: left;
        padding: 13px 14px;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border-bottom: 1px solid var(--line, #e3e9ee);
    }

    td {
        padding: 14px;
        border-bottom: 1px solid var(--line, #e3e9ee);
        color: var(--ink, #142336);
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: var(--canvas, #f7f9fc);
    }

    .primary-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #e9fbf3;
        color: #087a56;
    }

    .secondary-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #f3f6f9;
        color: #68788c;
    }

    .actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .action-btn {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background 0.15s;
    }

    .view-btn { background: #eaf6ff; color: #12618b; }
    .view-btn:hover { background: #d3edff; }

    .edit-btn { background: #fff6df; color: #ac5e0b; }
    .edit-btn:hover { background: #fdecc5; }

    .del-btn { background: #fbeaea; color: #b33a3a; }
    .del-btn:hover { background: #f7dada; }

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
    }

    .empty {
        text-align: center;
        padding: 45px 20px;
        color: var(--muted, #718096);
    }
    .empty h3 {
        margin: 0 0 5px;
        color: var(--ink, #142336);
        font-size: 15px;
    }
    .empty p {
        margin: 0;
        font-size: 12px;
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('guardians.create') }}" class="btn-theme-primary">
        + Add New Guardian
    </a>
</div>

<div class="card">
    <form method="GET" action="{{ route('guardians.index') }}" class="filter-card">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search guardian, child code, or phone..."
            class="filter-input"
        >

        <select name="relationship" class="filter-select">
            <option value="">All Relationships</option>
            <option value="Father" {{ request('relationship') === 'Father' ? 'selected' : '' }}>Father</option>
            <option value="Mother" {{ request('relationship') === 'Mother' ? 'selected' : '' }}>Mother</option>
            <option value="Guardian" {{ request('relationship') === 'Guardian' ? 'selected' : '' }}>Guardian</option>
            <option value="Grandparent" {{ request('relationship') === 'Grandparent' ? 'selected' : '' }}>Grandparent</option>
            <option value="Other" {{ request('relationship') === 'Other' ? 'selected' : '' }}>Other</option>
        </select>

        <button type="submit" class="btn-theme-primary">Search</button>
        <a href="{{ route('guardians.index') }}" class="btn-theme-secondary">Clear</a>
    </form>

    <div class="table-wrapper">
        @if($guardians->count())
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Guardian</th>
                        <th>Associated Child</th>
                        <th>Relationship</th>
                        <th>Phone</th>
                        <th>Occupation</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($guardians as $guardian)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $guardian->full_name }}</strong></td>
                            <td>
                                @if($guardian->child)
                                    <div><strong>{{ $guardian->child->first_name }} {{ $guardian->child->last_name }}</strong></div>
                                    <small style="color: var(--muted); font-family: monospace;">{{ $guardian->child->child_code }}</small>
                                @else
                                    <span style="color: #b33a3a;">Child unavailable</span>
                                @endif
                            </td>
                            <td>{{ $guardian->relationship }}</td>
                            <td>{{ $guardian->phone ?? '-' }}</td>
                            <td>{{ $guardian->occupation ?? '-' }}</td>
                            <td>
                                @if($guardian->is_primary)
                                    <span class="primary-badge">Primary</span>
                                @else
                                    <span class="secondary-badge">Guardian</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('guardians.show', $guardian) }}" class="action-btn view-btn">View</a>
                                    <a href="{{ route('guardians.edit', $guardian) }}" class="action-btn edit-btn">Edit</a>
                                    <form method="POST" action="{{ route('guardians.destroy', $guardian) }}" onsubmit="return confirm('Delete this guardian?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn del-btn">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                <h3>No Guardians Found</h3>
                <p>No guardian records have been registered or matched your search.</p>
            </div>
        @endif
    </div>
</div>
@endsection