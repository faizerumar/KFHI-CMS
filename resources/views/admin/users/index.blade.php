@extends('layouts.admin')

@section('title', 'User Management')
@section('page_title', 'User Management')
@section('page_description', 'Manage KFHI CMS administrators and field members.')

@section('styles')
<style>
    :root {
        --users-forest: #063c30;
        --users-green: #07835e;
        --users-mint: #36c99a;
        --users-ink: #142336;
        --users-muted: #718096;
        --users-line: #e3e9ee;
        --users-canvas: #f7f9fc;
    }

    .card {
        min-width: 0;
        padding: 21px;
        border: 1px solid var(--users-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(20, 35, 54, .04);
    }

    .top-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
    }

    .top-actions .btn-primary {
        background: var(--users-green);
        box-shadow: 0 4px 12px rgba(7, 131, 94, .16);
    }

    .top-actions .btn-primary:hover {
        background: var(--users-forest);
    }

    .user-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .user-card {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 19px 20px;
        border: 1px solid var(--users-line);
        border-radius: 13px;
        background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
    }

    .user-card:hover {
        border-color: #b8dfcf;
        box-shadow: 0 6px 16px rgba(20, 35, 54, .06);
        transform: translateY(-1px);
    }

    .profile-section {
        width: 84px;
        min-width: 84px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .profile-image,
    .profile-placeholder {
        width: 66px;
        height: 66px;
        border-radius: 50%;
    }

    .profile-image {
        object-fit: cover;
        border: 3px solid #e9fbf3;
        background: #f2f8f5;
    }

    .profile-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #d7f5e9;
        background: #e9fbf3;
        color: #137454;
        font-size: 22px;
        font-weight: 700;
    }

    .user-main {
        min-width: 0;
        flex: 1;
    }

    .user-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .user-name {
        color: var(--users-ink);
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .system-role {
        color: var(--users-muted);
        font-size: 11px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-active {
        background: #e9f8f1;
        color: #176b4d;
    }

    .status-inactive {
        background: #fff0ef;
        color: #a43a35;
    }

    .user-divider {
        height: 1px;
        margin: 13px 0;
        background: #edf0f3;
    }

    .user-details {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px 24px;
    }

    .detail {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #526176;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .detail-label {
        color: #8190a2;
        font-weight: 600;
    }

    .user-bottom {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 14px;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .actions form {
        margin: 0;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        padding: 8px 13px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .edit-btn {
        background: #eaf9f3;
        color: #197859;
    }

    .edit-btn:hover {
        background: #d7f5e9;
        color: var(--users-forest);
    }

    .delete-btn {
        background: #fff0ef;
        color: #a43a35;
    }

    .delete-btn:hover {
        background: #ffe0de;
    }

    .empty {
        text-align: center;
        padding: 48px 20px;
        color: #8794a6;
    }

    .empty strong {
        display: block;
        margin-bottom: 6px;
        color: #46556a;
        font-size: 14px;
    }

    .empty p {
        font-size: 11px;
    }


    .list-toolbar { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px; }
    .list-toolbar h2 { margin:0; font-size:15px; }
    .list-toolbar p { margin:3px 0 0; color:var(--users-muted); font-size:12px; }
    .system-role { font-size:12px; }
    .status { font-size:11px; }
    .detail { font-size:12px; }
    .detail-label { opacity:.75; }
    .detail-value { font-weight:500; color:#526176; }
    .action-btn { padding:8px 14px; font-size:12px; }
    .actions { flex-shrink:0; }
    @media (max-width: 760px) {
        .user-card { flex-wrap:wrap; }
        .user-card .actions { width:100%; justify-content:flex-end; }
    }
    @media (max-width: 760px) {
        .card {
            padding: 14px;
        }

        .user-card {
            align-items: flex-start;
            gap: 14px;
            padding: 15px;
        }

        .profile-section {
            width: 58px;
            min-width: 58px;
        }

        .profile-image,
        .profile-placeholder {
            width: 54px;
            height: 54px;
        }

        .profile-placeholder {
            font-size: 18px;
        }

        .user-top {
            gap: 9px;
        }

        .user-details {
            gap: 8px 16px;
        }
    }

    @media (max-width: 520px) {
        .top-actions {
            margin-bottom: 12px;
        }

        .user-card {
            gap: 11px;
            padding: 13px;
        }

        .user-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .user-details {
            flex-direction: column;
            align-items: flex-start;
        }

        .user-bottom {
            justify-content: flex-start;
        }

        .actions {
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 8px 11px;
        }
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="list-toolbar">
        <div>
            <h2>All users</h2>
            <p>{{ $users->count() }} {{ \Illuminate\Support\Str::plural('account', $users->count()) }}</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add New User</a>
    </div>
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
                            <span class="status status-badge status-active">Active</span>
                        @else
                            <span class="status status-badge status-inactive">Inactive</span>
                        @endif
                    </div>

                    <div class="user-divider"></div>

                    <div class="user-details">
                        <div class="detail">
                            <span class="detail-label">Email:</span>
                            <strong class="detail-value">{{ $user->email }}</strong>
                        </div>
                        <div class="detail">
                            <span class="detail-label">Phone:</span>
                            <strong class="detail-value">{{ $user->phone ?: '—' }}</strong>
                        </div>
                        <div class="detail">
                            <span class="detail-label">Username:</span>
                            <strong class="detail-value">{{ $user->username }}</strong>
                        </div>
                    </div>
                </div>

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
        @empty
            <div class="empty">
                <strong>No users found</strong>
                <p>There are currently no users in the system.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection