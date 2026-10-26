@extends('layouts.admin')

@section('title', 'Guardian Details')
@section('page_title', 'Guardian Details')
@section('page_description', 'View complete guardian information.')

@section('styles')
<style>
    .profile-card {
        background: var(--white, #fff);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
        margin-bottom: 20px;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 22px;
        border-bottom: 1px solid var(--line, #e3e9ee);
    }

    .profile-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #e9fbf3;
        color: #087a56;
        display: grid;
        place-items: center;
        font-size: 20px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .profile-header h2 {
        margin: 0 0 4px;
        color: var(--ink, #142336);
        font-size: 20px;
    }

    .profile-header p {
        margin: 0;
        color: var(--muted, #718096);
        font-size: 13px;
    }

    .badge {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .badge-primary {
        background: #e9fbf3;
        color: #087a56;
    }

    .badge-secondary {
        background: #f3f6f9;
        color: #68788c;
    }

    .section {
        margin-top: 24px;
    }

    .section h3 {
        margin: 0 0 14px;
        color: var(--ink, #142336);
        font-size: 15px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .detail-item {
        padding: 16px;
        background: var(--canvas, #f7f9fc);
        border-radius: 12px;
        border: 1px solid var(--line, #e3e9ee);
    }

    .detail-label {
        display: block;
        margin-bottom: 5px;
        font-size: 10px;
        color: var(--muted, #718096);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .detail-value {
        color: var(--ink, #142336);
        font-weight: 600;
        font-size: 13px;
    }

    .child-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 18px;
        background: var(--canvas, #f7f9fc);
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 12px;
    }

    .child-info h4 {
        margin: 0 0 4px;
        color: var(--ink, #142336);
        font-size: 14px;
    }

    .child-info p {
        margin: 0;
        color: var(--muted, #718096);
        font-size: 12px;
    }

    .empty-child {
        padding: 16px;
        background: #fbeaea;
        border-radius: 12px;
        color: #b33a3a;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #f7dada;
    }

    .top-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 18px;
    }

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
        color: var(--ink, #142336);
    }

    @media (max-width: 700px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
        .child-card {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<div class="top-actions">
    <a href="{{ route('guardians.index') }}" class="btn-theme-secondary">
        ← Back to Guardians
    </a>
    <a href="{{ route('guardians.edit', $guardian) }}" class="btn-theme-primary">
        Edit Guardian
    </a>
</div>

<div class="profile-card">
    <div class="profile-header">
        <div class="profile-icon">
            {{ strtoupper(substr($guardian->full_name, 0, 1)) }}
        </div>
        <div>
            <h2>{{ $guardian->full_name }}</h2>
            <p>{{ $guardian->relationship }}</p>
            @if($guardian->is_primary)
                <span class="badge badge-primary">Primary Guardian</span>
            @else
                <span class="badge badge-secondary">Guardian</span>
            @endif
        </div>
    </div>

    {{-- Guardian Information --}}
    <div class="section">
        <h3>Guardian Information</h3>
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Full Name</span>
                <div class="detail-value">{{ $guardian->full_name }}</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Relationship</span>
                <div class="detail-value">{{ $guardian->relationship }}</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Phone Number</span>
                <div class="detail-value">{{ $guardian->phone }}</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Alternate Phone</span>
                <div class="detail-value">{{ $guardian->alternate_phone ?? '—' }}</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Occupation</span>
                <div class="detail-value">{{ $guardian->occupation ?? '—' }}</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Guardian Type</span>
                <div class="detail-value">{{ $guardian->is_primary ? 'Primary Guardian' : 'Guardian' }}</div>
            </div>
        </div>
    </div>

    {{-- Address --}}
    <div class="section">
        <h3>Address</h3>
        <div class="detail-item">
            <div class="detail-value">{{ $guardian->address ?? 'No address provided.' }}</div>
        </div>
    </div>

    {{-- Connected Child --}}
    <div class="section">
        <h3>Connected Child</h3>
        @if($guardian->child)
            <div class="child-card">
                <div class="child-info">
                    <h4>
                        {{ $guardian->child->first_name }}
                        {{ $guardian->child->middle_name }}
                        {{ $guardian->child->last_name }}
                    </h4>
                    <p>Child Code: <strong>{{ $guardian->child->child_code }}</strong></p>
                </div>
                <a href="{{ route('children.show', $guardian->child) }}" class="btn-theme-secondary">
                    View Child
                </a>
            </div>
        @else
            <div class="empty-child">
                The child connected to this guardian is no longer available.
            </div>
        @endif
    </div>
</div>
@endsection