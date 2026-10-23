@extends('layouts.admin')

@section('title', 'User Management')
@section('page_title', 'User Management')
@section('page_description', 'Manage KFHI CMS administrators and field members.')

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

    .user-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .user-card {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #dce8df;
        border-radius: 16px;
        transition: 0.2s ease;
    }

    .user-card:hover {
        background: #ffffff;
        border-color: #bcdac5;
        box-shadow: 0 8px 22px rgba(40, 80, 55, 0.08);
        transform: translateY(-1px);
    }

    .profile-section {
        width: 105px;
        min-width: 105px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .profile-image,
    .profile-placeholder {
        width: 76px;
        height: 76px;
        border-radius: 50%;
    }

    .profile-image {
        object-fit: cover;
        border: 3px solid #dcebe1;
        background: #e8f4eb;
    }

    .profile-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e3f1e7;
        border: 3px solid #d4e7da;
        color: #2e7d4f;
        font-size: 24px;
        font-weight: 700;
    }

    .user-main {
        flex: 1;
    }

    .user-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .user-name {
        font-size: 18px;
        font-weight: 700;
        color: #1f5d34;
        margin-bottom: 4px;
    }

    .system-role {
        font-size: 13px;
        color: #63776b;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        background: #d3f3db;
        color: #1e7033;
    }

    .status-inactive {
        background: #fcdbd9;
        color: #9a2820;
    }

    .user-divider {
        height: 1px;
        background: #e5ece7;
        margin: 15px 0;
    }

    .user-details {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 32px;
    }

    .detail {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #53645a;
        white-space: nowrap;
    }

    .detail-label {
        color: #829087;
        font-weight: 600;
    }

    .user-bottom {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 16px;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-btn {
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        background: #eaf4ed;
        color: #2f7045;
    }

    .edit-btn:hover {
        background: #dceee1;
    }

    .delete-btn {
        background: #fbeaea;
        color: #b43c3c;
    }

    .delete-btn:hover {
        background: #f5dcdc;
    }

    .empty {
        text-align: center;
        padding: 60px 20px;
        color: #7b887f;
    }

    .empty strong {
        display: block;
        color: #526158;
        font-size: 16px;
        margin-bottom: 6px;
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        + Add New User
    </a>
</div>

<div class="card">
    <div class="user-list">
        @forelse($users as $user)
            <div class="user-card">
                <div class="profile-section">
                    @if($user->profile_photo)
                        <img
                            src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="{{ $user->name }}"
                            class="profile-image"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="profile-placeholder" style="display:none;">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>
                    @else
                        <div class="profile-placeholder">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="user-main">
                    <div class="user-top">
                        <div>
                            <div class="user-name">
                                {{ $user->name }}
                            </div>
                            <div class="system-role">
                                System Role: {{ ucwords(str_replace('_', ' ', $user->role)) }}
                            </div>
                        </div>

                        @if($user->status === 'active')
                            <span class="status status-active">Active</span>
                        @else
                            <span class="status status-inactive">Inactive</span>
                        @endif
                    </div>

                    <div class="user-divider"></div>

                    <div class="user-details">
                        <div class="detail">
                            <span class="detail-label">Email:</span>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div class="detail">
                            <span class="detail-label">Phone:</span>
                            <span>{{ $user->phone ?? '-' }}</span>
                        </div>
                        <div class="detail">
                            <span class="detail-label">Username:</span>
                            <span>{{ $user->username }}</span>
                        </div>
                    </div>

                    <div class="user-bottom">
                        <div class="actions">
                            <a href="{{ route('users.show', $user) }}" class="action-btn edit-btn">
                                View
                            </a>
                            <a href="{{ route('users.edit', $user) }}" class="action-btn edit-btn">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty">
                <strong>No users found</strong>
                <p>There are currently no users in the system.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
