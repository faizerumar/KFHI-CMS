@extends('layouts.admin')

@section('title', 'Child Management')
@section('page_title', 'Child Management')
@section('page_description', 'Manage and monitor all registered beneficiaries and children.')

@section('styles')
<style>
    .children-page {
        --forest: #063c30;
        --forest-2: #075b46;
        --green: #07835e;
        --mint: #36c99a;
        --ink: #142336;
        --muted: #718096;
        --line: #e3e9ee;
        --canvas: #f7f9fc;
        color: var(--ink);
    }

    .children-page .children-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .children-page .children-summary {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    .children-page .add-child-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border: 1px solid var(--green);
        border-radius: 9px;
        background: var(--green);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: background .2s ease, transform .2s ease;
    }

    .children-page .add-child-btn:hover {
        background: var(--forest);
        border-color: var(--forest);
        transform: translateY(-1px);
    }

    .children-page .children-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(20, 35, 54, .045);
    }

    .children-page .table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--line);
        flex-wrap: wrap;
    }

    .children-page .table-heading h2 {
        margin: 0;
        color: var(--forest);
        font-size: 16px;
        font-weight: 750;
    }

    .children-page .table-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .children-page .children-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #e9fbf3;
        color: var(--forest-2);
        font-size: 12px;
        font-weight: 750;
    }

    .children-page .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .children-page table {
        width: 100%;
        min-width: 1120px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    .children-page thead th {
        padding: 14px 13px;
        background: #f5faf8;
        color: #52665f;
        text-align: left;
        white-space: nowrap;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .045em;
        text-transform: uppercase;
        border-bottom: 1px solid var(--line);
    }

    .children-page tbody td {
        padding: 13px;
        color: #3b4b59;
        vertical-align: middle;
        border-bottom: 1px solid #edf1f4;
    }

    .children-page tbody tr:last-child td {
        border-bottom: 0;
    }

    .children-page tbody tr:hover td {
        background: #f8fcfa;
    }

    .children-page .child-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .children-page .child-avatar,
    .children-page .child-avatar-placeholder {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #d8f4e8;
    }

    .children-page .child-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e9fbf3;
        color: var(--forest-2);
        font-size: 14px;
        font-weight: 800;
    }

    .children-page .child-name {
        color: var(--ink);
        font-weight: 700;
        line-height: 1.4;
    }

    .children-page .child-code {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 6px;
        background: #f0f6f4;
        color: var(--forest-2);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .children-page .secondary-text {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    .children-page .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .children-page .status-active {
        background: #e4f8ef;
        color: #08734e;
    }

    .children-page .status-inactive {
        background: #fff0ef;
        color: #b42318;
    }

    .children-page .actions {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .children-page .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 9px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 750;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .children-page .view-btn {
        background: #e9fbf3;
        color: var(--forest-2);
    }

    .children-page .view-btn:hover {
        background: #d8f5e8;
    }

    .children-page .edit-btn {
        background: #edf4fe;
        color: #285e91;
    }

    .children-page .edit-btn:hover {
        background: #dceafe;
    }

    .children-page .id-btn {
        background: #f4edf9;
        color: #75419a;
    }

    .children-page .id-btn:hover {
        background: #eadcf5;
    }

    .children-page .del-btn {
        background: #fff0ef;
        color: #b42318;
    }

    .children-page .del-btn:hover {
        background: #ffe0dd;
    }

    .children-page .empty-state {
        padding: 64px 20px;
        text-align: center;
    }

    .children-page .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 16px;
        border-radius: 18px;
        background: #e9fbf3;
        color: var(--forest-2);
        font-size: 25px;
    }

    .children-page .empty-state h3 {
        margin: 0 0 8px;
        color: var(--forest);
        font-size: 17px;
    }

    .children-page .empty-state p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    @media (max-width: 700px) {
        .children-page .children-toolbar {
            align-items: stretch;
        }

        .children-page .add-child-btn {
            width: 100%;
        }

        .children-page .table-heading {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="children-page">
    <div class="children-toolbar">
        <p class="children-summary">
            Review child profiles, school details, status, and available actions.
        </p>

        <div style="display:flex;gap:10px;flex-wrap:wrap">
    @if(auth()->user()->role === 'admin')
  <a href="{{ route('qr.bulk', request()->only('gn_division')) }}" class="add-child-btn" style="background:#fff;color:#075b46"> QR Codes & ID Cards</a>
        <a href="{{ route('children.import') }}" class="add-child-btn" style="background:#fff;color:#075b46"> Import CSV</a>
    @endif
    <a href="{{ route('children.create') }}" class="add-child-btn">
        <span aria-hidden="true">+</span>
        Add New Child
    </a>
</div>
    </div>

      <form method="GET" action="{{ route('children.index') }}" class="children-filters">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, Child ID, GN division, school…">

    <select name="gn_division" onchange="this.form.submit()">
        <option value="">All GN divisions</option>
        <option value="none" @selected(request('gn_division') === 'none')>No GN set</option>
        @foreach($gnDivisions as $gn)
            <option value="{{ $gn }}" @selected(strcasecmp((string) request('gn_division'), $gn) === 0)>{{ $gn }}</option>
        @endforeach
    </select>

    <select name="status">
        <option value="">All statuses</option>
        <option value="active" @selected(request('status') === 'active')>Active</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
    </select>

    <button type="submit" class="add-child-btn">Search</button>

    @if(request()->anyFilled(['search', 'status', 'gn_division']))
        <a href="{{ route('children.index') }}" class="add-child-btn" style="background:#fff;color:#718096;border-color:#e3e9ee">Clear</a>
    @endif

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('children.export', request()->only(['search', 'status', 'gn_division'])) }}"
           class="add-child-btn" style="background:#fff;color:#075b46">⬇ Export CSV</a>
    @endif
</form>
  <style>
      .children-page .children-filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}
      .children-page .children-filters input,.children-page .children-filters select{padding:11px 13px;border:1px solid #d7e1e8;border-radius:9px;font-size:13px;background:#fff}
      .children-page .children-filters input{flex:1 1 280px;min-width:200px}
      .children-page .children-filters select{max-width:230px}
  </style>

    <section class="children-card">
        <div class="table-heading">
            <div>
                <h2>Registered Children</h2>
                <p>Child records currently available in the system.</p>
            </div>
              <span class="children-count">{{ number_format($children->total()) }} total</span>
                @include('partials.pagination', ['paginator' => $children])
        </div>

        <div class="table-wrapper">
            @if($children->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Child Code</th>
                            <th>Full Name</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>School</th>
                            <th>Grade</th>
                            <th>District / GN</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($children as $child)
                            <tr>
                                <td>
                                    @if($child->profile_photo)
                                        <img
                                            class="child-avatar"
                                            src="{{ asset('storage/' . $child->profile_photo) }}"
                                            alt="{{ $child->first_name }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="child-avatar-placeholder" aria-label="No profile photo">
                                            {{ strtoupper(substr($child->first_name ?? '?', 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="child-code">{{ $child->child_code }}</span>
                                </td>
                                <td>
                                    <span class="child-name">
                                        {{ trim(($child->first_name ?? '') . ' ' . ($child->middle_name ?? '') . ' ' . ($child->last_name ?? '')) }}
                                    </span>
                                </td>
                                <td>{{ $child->date_of_birth?->format('d M Y') ?? '-' }}</td>
                                <td>{{ ucfirst($child->gender ?? '-') }}</td>
                                <td>{{ $child->school_name ?: '-' }}</td>
                                <td>{{ $child->grade ?: '-' }}</td>
                                <td>
                                    {{ $child->district ?: '-' }}
                                    @if($child->gn_division)
                                        <span class="secondary-text">{{ $child->gn_division }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $child->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                        {{ ucfirst($child->status ?? 'inactive') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('children.show', $child) }}" class="action-btn view-btn">View</a>
                                        <a href="{{ route('children.edit', $child) }}" class="action-btn edit-btn">Edit</a>
                                        <a href="{{ route('children.qr.show', $child) }}" class="action-btn id-btn">ID Card</a>
                                        <form method="POST" action="{{ route('children.destroy', $child) }}" onsubmit="return confirm('Delete this child record?');" style="display:inline;">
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
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">♧</div>
                    <h3>No Children Registered</h3>
                    <p>No child records have been added to the system yet.</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
