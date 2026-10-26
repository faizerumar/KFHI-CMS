@extends('layouts.admin')

@section('title', 'Child Details')
@section('page_title', 'Child Details')
@section('page_description', 'View complete information about the registered child.')

@section('styles')
<style>
    .child-details-page {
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

    .child-details-page .details-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .child-details-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .child-details-page .btn:hover {
        transform: translateY(-1px);
    }

    .child-details-page .back-btn {
        background: #fff;
        color: #526273;
        border-color: var(--line);
    }

    .child-details-page .back-btn:hover {
        background: #f5f8fa;
    }

    .child-details-page .edit-btn,
    .child-details-page .generate-btn {
        background: var(--green);
        color: #fff;
    }

    .child-details-page .edit-btn:hover,
    .child-details-page .generate-btn:hover {
        background: var(--forest);
    }

    .child-details-page .qr-btn {
        background: #e9fbf3;
        color: var(--forest-2);
        border-color: #c9efdf;
    }

    .child-details-page .qr-btn:hover {
        background: #d8f5e8;
    }

    .child-details-page .details-card {
        margin-bottom: 20px;
        padding: 26px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(20, 35, 54, .045);
    }

    .child-details-page .profile-header {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 23px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--line);
    }

    .child-details-page .profile-avatar,
    .child-details-page .profile-placeholder {
        width: 82px;
        height: 82px;
        flex: 0 0 82px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #d8f4e8;
        border-radius: 50%;
        background: #e9fbf3;
        color: var(--forest-2);
        font-size: 28px;
        font-weight: 800;
    }

    .child-details-page .profile-avatar {
        object-fit: cover;
    }

    .child-details-page .profile-name {
        min-width: 0;
    }

    .child-details-page .profile-name h2 {
        margin: 0 0 7px;
        color: var(--forest);
        font-size: 22px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .child-details-page .child-code {
        color: var(--muted);
        font-size: 12px;
    }

    .child-details-page .status {
        display: inline-flex;
        align-items: center;
        margin-top: 9px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .child-details-page .status-active {
        background: #e4f8ef;
        color: #08734e;
    }

    .child-details-page .status-inactive {
        background: #fff0ef;
        color: #b42318;
    }

    .child-details-page .section-title {
        margin: 0 0 15px;
        color: var(--forest);
        font-size: 15px;
        font-weight: 800;
    }

    .child-details-page .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 28px;
    }

    .child-details-page .info-item {
        min-width: 0;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f4;
    }

    .child-details-page .info-item.full-width {
        grid-column: 1 / -1;
    }

    .child-details-page .label {
        display: block;
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 650;
    }

    .child-details-page .value {
        color: #2b3b4b;
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .child-details-page .notes {
        padding: 14px;
        border: 1px solid #e2f1e9;
        border-radius: 10px;
        background: #f7fcf9;
        color: #526273;
        font-size: 13px;
        line-height: 1.65;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .child-details-page .subcard-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .child-details-page .subcard-heading h2 {
        margin: 0;
        color: var(--forest);
        font-size: 17px;
    }

    .child-details-page .subcard-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .child-details-page .guardian-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr));
        gap: 14px;
    }

    .child-details-page .guardian-card {
        padding: 17px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fbfdfc;
    }

    .child-details-page .guardian-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .child-details-page .guardian-name {
        margin: 0;
        color: var(--ink);
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .child-details-page .guardian-relationship {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .child-details-page .primary-badge {
        flex-shrink: 0;
        padding: 5px 8px;
        border-radius: 999px;
        background: #e4f8ef;
        color: #08734e;
        font-size: 10px;
        font-weight: 800;
    }

    .child-details-page .guardian-contact {
        display: grid;
        gap: 9px;
        margin-top: 15px;
        color: #526273;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .child-details-page .guardian-contact strong {
        color: #34495a;
    }

    .child-details-page .guardian-link {
        display: inline-flex;
        margin-top: 15px;
        color: var(--green);
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
    }

    .child-details-page .guardian-link:hover {
        color: var(--forest);
        text-decoration: underline;
    }

    .child-details-page .empty-state {
        padding: 25px 18px;
        border: 1px dashed #cfe3d8;
        border-radius: 12px;
        background: #f8fcfa;
        color: var(--muted);
        text-align: center;
        font-size: 13px;
        line-height: 1.6;
    }

    @media (max-width: 700px) {
        .child-details-page .details-toolbar {
            justify-content: stretch;
        }

        .child-details-page .details-toolbar > a,
        .child-details-page .details-toolbar > form {
            flex: 1 1 calc(50% - 10px);
        }

        .child-details-page .details-toolbar .btn {
            width: 100%;
        }

        .child-details-page .details-card {
            padding: 18px;
        }

        .child-details-page .profile-header {
            align-items: flex-start;
            gap: 13px;
        }

        .child-details-page .profile-avatar,
        .child-details-page .profile-placeholder {
            width: 66px;
            height: 66px;
            flex-basis: 66px;
            font-size: 23px;
        }

        .child-details-page .profile-name h2 {
            font-size: 18px;
        }

        .child-details-page .info-grid {
            grid-template-columns: 1fr;
        }

        .child-details-page .info-item.full-width {
            grid-column: auto;
        }
    }
</style>
@endsection

@section('content')
<div class="child-details-page">
    <div class="details-toolbar">
        <a href="{{ route('children.index') }}" class="btn back-btn">← Back to Children</a>
        <a href="{{ route('children.edit', $child) }}" class="btn edit-btn">Edit Child</a>

        @if($child->qrCode && $child->qrCode->status === 'active')
            <a href="{{ route('children.qr.show', $child) }}" class="btn qr-btn">
                ▣ View QR Code
            </a>
        @else
            <form method="POST" action="{{ route('children.qr.generate', $child) }}">
                @csrf
                <button type="submit" class="btn generate-btn">▣ Generate QR Code</button>
            </form>
        @endif
    </div>

    <section class="details-card">
        <div class="profile-header">
            @if($child->profile_photo)
                <img
                    class="profile-avatar"
                    src="{{ asset('storage/' . $child->profile_photo) }}"
                    alt="{{ $child->first_name }} profile photo"
                >
            @else
                <div class="profile-placeholder" aria-label="No profile photo">
                    {{ strtoupper(substr($child->first_name ?? '?', 0, 1)) }}
                </div>
            @endif

            <div class="profile-name">
                <h2>{{ trim(($child->first_name ?? '') . ' ' . ($child->middle_name ?? '') . ' ' . ($child->last_name ?? '')) }}</h2>
                <div class="child-code">Child Code: {{ $child->child_code }}</div>
                <span class="status {{ $child->status === 'active' ? 'status-active' : 'status-inactive' }}">
                    {{ ucfirst($child->status ?? 'inactive') }}
                </span>
            </div>
        </div>

        <h3 class="section-title">Personal Information</h3>

        <div class="info-grid">
            <div class="info-item">
                <span class="label">First Name</span>
                <span class="value">{{ $child->first_name ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Middle Name</span>
                <span class="value">{{ $child->middle_name ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Last Name</span>
                <span class="value">{{ $child->last_name ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Date of Birth</span>
                <span class="value">{{ $child->date_of_birth?->format('d M Y') ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Gender</span>
                <span class="value">{{ ucfirst($child->gender ?? '-') }}</span>
            </div>

            <div class="info-item">
                <span class="label">Grade</span>
                <span class="value">{{ $child->grade ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">School</span>
                <span class="value">{{ $child->school_name ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">District</span>
                <span class="value">{{ $child->district ?: '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">GN Division</span>
                <span class="value">{{ $child->gn_division ?: '-' }}</span>
            </div>

            <div class="info-item full-width">
                <span class="label">Address</span>
                <span class="value">{{ $child->address ?: '-' }}</span>
            </div>

            <div class="info-item full-width">
                <span class="label">Notes</span>
                <div class="notes">{{ $child->notes ?: 'No additional notes available.' }}</div>
            </div>
        </div>
    </section>

    @php
        $visibleCustomFieldValues = $child->customFieldValues
            ->filter(fn ($customFieldValue) => $customFieldValue->customField?->is_active);
    @endphp

    @if($visibleCustomFieldValues->isNotEmpty())
        <section class="details-card">
            <h3 class="section-title">Extra Child Information</h3>
            <div class="info-grid">
                @foreach($visibleCustomFieldValues as $customFieldValue)
                    <div class="info-item">
                        <span class="label">{{ $customFieldValue->customField->label }}</span>
                        <span class="value">{{ $customFieldValue->value ?: '-' }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="details-card">
        <div class="subcard-heading">
            <div>
                <h2>Guardians</h2>
                <p>Guardians registered for this child.</p>
            </div>

            <a href="{{ route('guardians.create') }}" class="btn edit-btn">+ Add Guardian</a>
        </div>

        @if($child->guardians->count() > 0)
            <div class="guardian-grid">
                @foreach($child->guardians as $guardian)
                    <article class="guardian-card">
                        <div class="guardian-top">
                            <div>
                                <h3 class="guardian-name">{{ $guardian->full_name }}</h3>
                                <p class="guardian-relationship">{{ $guardian->relationship ?: 'Relationship not specified' }}</p>
                            </div>

                            @if($guardian->is_primary)
                                <span class="primary-badge">Primary</span>
                            @endif
                        </div>

                        <div class="guardian-contact">
                            <div><strong>Phone:</strong> {{ $guardian->phone ?: 'Not provided' }}</div>
                            <div><strong>Alternate:</strong> {{ $guardian->alternate_phone ?: 'Not provided' }}</div>
                            <div><strong>Occupation:</strong> {{ $guardian->occupation ?: 'Not provided' }}</div>
                        </div>

                        <a href="{{ route('guardians.show', $guardian) }}" class="guardian-link">
                            View Guardian →
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                No guardians have been registered for this child yet.
            </div>
        @endif
    </section>
</div>
@endsection
