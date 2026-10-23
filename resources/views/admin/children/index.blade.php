@extends('layouts.admin')

@section('title', 'Child Management')
@section('page_title', 'Child Management')
@section('page_description', 'Manage and monitor all registered beneficiaries and children.')

@section('styles')
<style>
    .card {
        background: #f4faf5;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 5px 5px 16px rgba(0, 70, 30, 0.07);
        border: 1px solid #e1eee4;
    }

    .top-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .table-wrapper {
        overflow-x: auto;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e0ede4;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    th {
        background: #e3f0e6;
        color: #245c3a;
        text-align: left;
        padding: 14px 12px;
        font-weight: 700;
        border-bottom: 2px solid #cfe0d3;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #e8f1eb;
        color: #3b5042;
        vertical-align: middle;
    }

    tr:hover td {
        background: #f7fbf8;
    }

    .child-code {
        font-weight: 700;
        color: #1f5d34;
        font-family: monospace;
        font-size: 13px;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-active { background: #d3f3db; color: #1e7033; }
    .status-inactive { background: #fcdbd9; color: #9a2820; }

    .actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .action-btn {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .view-btn { background: #eaf4ed; color: #2f7045; }
    .view-btn:hover { background: #dceee1; }

    .edit-btn { background: #edf4fe; color: #2a6496; }
    .edit-btn:hover { background: #d9e8fb; }

    .del-btn { background: #fbeaea; color: #b33a3a; }
    .del-btn:hover { background: #f7dada; }

    .empty {
        text-align: center;
        padding: 50px 20px;
        color: #7b887f;
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('children.create') }}" class="btn btn-primary">
        + Add New Child
    </a>
</div>

<div class="card">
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
                                        src="{{ asset('storage/' . $child->profile_photo) }}"
                                        alt="{{ $child->first_name }}"
                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #dcece1;"
                                    >
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #e4f2e8; color: #2e7d4f; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                        {{ strtoupper(substr($child->first_name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="child-code">{{ $child->child_code }}</span>
                            </td>
                            <td>
                                <strong>{{ $child->first_name }} {{ $child->middle_name }} {{ $child->last_name }}</strong>
                            </td>
                            <td>{{ $child->date_of_birth?->format('d M Y') ?? '-' }}</td>
                            <td>{{ ucfirst($child->gender ?? '-') }}</td>
                            <td>{{ $child->school_name ?? '-' }}</td>
                            <td>{{ $child->grade ?? '-' }}</td>
                            <td>{{ $child->district ?? '-' }} <br><small style="color:#777;">{{ $child->gn_division ?? '' }}</small></td>
                            <td>
                                <span class="status-badge {{ $child->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                    {{ ucfirst($child->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('children.show', $child) }}" class="action-btn view-btn">View</a>
                                    <a href="{{ route('children.edit', $child) }}" class="action-btn edit-btn">Edit</a>
                                    <a href="{{ route('children.qr.show', $child) }}" class="action-btn" style="background:#f4edf8; color:#783f98;">ID Card</a>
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
            <div class="empty">
                <h3>No Children Registered</h3>
                <p>No child records have been added to the system yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection