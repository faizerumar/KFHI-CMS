
@extends('layouts.admin')

@section('title', 'Edit User')
@section('page_title', 'Edit User')
@section('page_description', 'Update user credentials, profile picture, and access roles.')

@section('styles')
<style>
    /* Dashboard theme */
    .edit-user-page {
        --eu-forest: #063c30;
        --eu-green: #07835e;
        --eu-mint: #36c99a;
        --eu-ink: #142336;
        --eu-muted: #718096;
        --eu-line: #e3e9ee;
        --eu-canvas: #f7f9fc;

        color: var(--eu-ink);
        font-family: Arial, Helvetica, sans-serif;
        padding-bottom: 20px;
    }

    .edit-user-page *,
    .edit-user-page *::before,
    .edit-user-page *::after {
        box-sizing: border-box;
    }

    /* Page navigation */
    .eu-page-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .eu-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid var(--eu-line);
        border-radius: 10px;
        background: #fff;
        color: #43536a;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }

    .eu-back-link:hover {
        color: var(--eu-green);
        border-color: #b8dfcf;
        background: #f3fbf7;
    }

    /* Main form card */
    .edit-user-page .form-card {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding: 26px;
        border: 1px solid var(--eu-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(20, 35, 54, .04);
    }

    .eu-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 22px;
        padding-bottom: 20px;
        border-bottom: 1px solid #edf0f3;
    }

    .eu-header-icon {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border-radius: 12px;
        background: #e9fbf3;
        color: var(--eu-green);
        font-size: 21px;
    }

    .eu-card-header h2 {
        margin: 2px 0 6px;
        color: var(--eu-ink);
        font-size: 16px;
        font-weight: 700;
    }

    .eu-card-header p {
        margin: 0;
        color: var(--eu-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    /* Form layout */
    .edit-user-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 20px;
    }

    .edit-user-page .full-width {
        grid-column: 1 / -1;
    }

    .eu-section-label {
        margin: 3px 0 -5px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf0f3;
        color: #526276;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .eu-info-box {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        border: 1px solid #ccefe0;
        border-radius: 11px;
        background: #f0fbf6;
        color: #426b5a;
        font-size: 12px;
        line-height: 1.7;
    }

    .eu-info-icon {
        color: var(--eu-green);
        font-size: 17px;
    }

    /* Labels and controls */
    .edit-user-page .form-group {
        min-width: 0;
    }

    .edit-user-page .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #35465b;
        font-size: 12px;
        font-weight: 700;
    }

    .edit-user-page .required-mark {
        color: #dc5555;
    }

    .edit-user-page .form-group input:not([type="file"]),
    .edit-user-page .form-group select {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 11px 13px;
        border: 1px solid #dce3ea;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--eu-ink);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-user-page .form-group input::placeholder {
        color: #a0aaba;
    }

    .edit-user-page .form-group input:focus,
    .edit-user-page .form-group select:focus {
        border-color: var(--eu-green);
        box-shadow: 0 0 0 3px rgba(7, 131, 94, .10);
    }

    .edit-user-page .form-group input[type="file"] {
        display: block;
        width: 100%;
        max-width: 100%;
        padding: 9px;
        border: 1px dashed #cbd8d2;
        border-radius: 9px;
        background: #fafcfb;
        color: #526276;
        font-size: 12px;
    }

    .edit-user-page .form-group input[type="file"]:focus {
        outline: 2px solid rgba(7, 131, 94, .15);
        border-color: var(--eu-green);
    }

    .eu-help-text {
        display: block;
        margin-top: 7px;
        color: #8290a0;
        font-size: 11px;
        line-height: 1.6;
    }

    .edit-user-page .error-msg {
        margin-top: 6px;
        color: #c33d49;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    /* Profile picture */
    .eu-profile-box {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        padding: 17px;
        border: 1px solid #e7ecef;
        border-radius: 12px;
        background: #fafbfd;
    }

    .eu-profile-image {
        display: grid;
        width: 76px;
        height: 76px;
        flex: 0 0 76px;
        place-items: center;
        overflow: hidden;
        border: 3px solid #d7f5e9;
        border-radius: 50%;
        background: #e9fbf3;
        color: var(--eu-green);
        font-size: 25px;
        font-weight: 700;
    }

    .eu-profile-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .eu-profile-upload {
        flex: 1;
        min-width: 200px;
    }

    /* Bottom buttons */
    .edit-user-page .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #edf0f3;
    }

    .edit-user-page .eu-btn {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }

    .edit-user-page .eu-btn-secondary {
        border-color: var(--eu-line);
        background: #fff;
        color: #536276;
    }

    .edit-user-page .eu-btn-secondary:hover {
        border-color: #cbd5df;
        background: #f7f9fc;
    }

    .edit-user-page .eu-btn-primary {
        background: var(--eu-green);
        color: #fff;
        box-shadow: 0 3px 8px rgba(7, 131, 94, .15);
    }

    .edit-user-page .eu-btn-primary:hover {
        background: var(--eu-forest);
        box-shadow: 0 5px 12px rgba(6, 60, 48, .17);
        transform: translateY(-1px);
    }

    .edit-user-page .eu-btn:focus-visible,
    .edit-user-page .eu-back-link:focus-visible {
        outline: 3px solid rgba(54, 201, 154, .4);
        outline-offset: 3px;
    }

    /* Responsive layout */
    @media (max-width: 700px) {
        .edit-user-page .form-card {
            padding: 19px;
        }

        .edit-user-page .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .edit-user-page .full-width {
            grid-column: auto;
        }

        .eu-page-actions {
            margin-bottom: 14px;
        }

        .eu-profile-box {
            align-items: flex-start;
            gap: 13px;
        }
    }

    @media (max-width: 420px) {
        .edit-user-page .form-card {
            padding: 15px;
            border-radius: 12px;
        }

        .eu-card-header {
            gap: 10px;
        }

        .eu-header-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .edit-user-page .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .edit-user-page .eu-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="edit-user-page">

    <div class="eu-page-actions">
        <a href="{{ route('users.index') }}" class="eu-back-link">
            <span aria-hidden="true">&larr;</span>
            Back to User Management
        </a>
    </div>

    <div class="form-card">

        <div class="eu-card-header">
            <div class="eu-header-icon" aria-hidden="true">✎</div>
            <div>
                <h2>Edit User Details</h2>
                <p>Manage account information, profile picture, and access permissions.</p>
            </div>
        </div>

        <form action="{{ route('users.update', $user) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="eu-info-box full-width">
                    <span class="eu-info-icon" aria-hidden="true">ⓘ</span>
                    <div>
                        <strong>Account Information</strong><br>
                        Update the user details below. Leave both password fields empty to keep the existing password.
                    </div>
                </div>

                <div class="eu-section-label full-width">
                    Profile Information
                </div>

                <div class="form-group full-width">
                    <label>Profile Picture</label>

                    <div class="eu-profile-box">
                        <div class="eu-profile-image">
                            @if($user->profile_photo)
                                <img
                                    src="{{ asset('storage/' . $user->profile_photo) }}"
                                    alt="{{ $user->name }}"
                                >
                            @else
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            @endif
                        </div>

                        <div class="eu-profile-upload">
                            <input
                                type="file"
                                name="profile_photo"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                            >

                            <small class="eu-help-text">
                                Upload a new image to replace the current photo.
                                Maximum file size: 2MB.
                            </small>

                            @error('profile_photo')
                                <div class="error-msg">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">
                        Full Name <span class="required-mark">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username">
                        Username <span class="required-mark">*</span>
                    </label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username', $user->username) }}"
                        autocomplete="username"
                        required
                    >
                    @error('username')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        Email Address <span class="required-mark">*</span>
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input
                        id="phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="eu-section-label full-width">
                    Access & Permissions
                </div>

                <div class="form-group">
                    <label for="role">
                        Role <span class="required-mark">*</span>
                    </label>
                    <select id="role" name="role" required>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="child_officer" {{ old('role', $user->role) === 'child_officer' ? 'selected' : '' }}>
                            Child Officer
                        </option>
                        <option value="field_officer" {{ old('role', $user->role) === 'field_officer' ? 'selected' : '' }}>
                            Field Officer
                        </option>
                        <option value="enumerator" {{ old('role', $user->role) === 'enumerator' ? 'selected' : '' }}>
                            Enumerator
                        </option>
                    </select>
                    @error('role')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">
                        Status <span class="required-mark">*</span>
                    </label>
                    <select id="status" name="status" required>
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                    @error('status')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="eu-section-label full-width">
                    Change Password
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Leave blank to keep current"
                        autocomplete="new-password"
                    >
                    @error('password')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Re-enter new password"
                        autocomplete="new-password"
                    >
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('users.index') }}"
                   class="eu-btn eu-btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="eu-btn eu-btn-primary">
                    <span aria-hidden="true">✓</span>
                    Update User
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
