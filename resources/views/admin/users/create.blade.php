@extends('layouts.admin')

@section('title', 'Add New User')
@section('page_title', 'Add New User')
@section('page_description', 'Create a new KFHI CMS user account and assign appropriate permissions.')

@section('styles')
<style>
    :root {
        --user-form-forest: #063c30;
        --user-form-green: #07835e;
        --user-form-ink: #142336;
        --user-form-muted: #718096;
        --user-form-line: #e3e9ee;
    }

    .form-card {
        max-width: 900px;
        margin: 0 auto;
        padding: 26px;
        border: 1px solid var(--user-form-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(20, 35, 54, .04);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .info-box {
        padding: 14px 16px;
        border: 1px solid #c9eddd;
        border-left: 4px solid var(--user-form-green);
        border-radius: 10px;
        background: #e9f8f1;
        color: #176b4d;
        font-size: 12px;
        line-height: 1.5;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        color: #34465b;
        font-size: 12px;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #d7e1e8;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--user-form-ink);
        font-size: 13px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-group input[type="file"] {
        min-height: 43px;
        padding: 7px 9px;
        background: #fbfcfd;
        color: var(--user-form-muted);
        font-size: 12px;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #168568;
        box-shadow: 0 0 0 3px rgba(8, 121, 87, .12);
    }

    .form-group input::placeholder {
        color: #9aa6b4;
    }

    .error-msg {
        margin-top: 5px;
        color: #a43a35;
        font-size: 12px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--user-form-line);
    }

    .form-actions .btn-primary {
        background: var(--user-form-green);
        box-shadow: 0 4px 12px rgba(8, 121, 87, .18);
    }

    .form-actions .btn-primary:hover {
        background: var(--user-form-forest);
    }

    .form-actions .btn-secondary {
        background: #eaf1ed;
        color: #315a49;
    }

    .form-actions .btn-secondary:hover {
        background: #dce9e2;
    }

    .form-actions .btn:focus-visible,
    .back-link:focus-visible {
        outline: 3px solid rgba(54, 201, 154, .7);
        outline-offset: 2px;
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .form-card {
            padding: 16px;
            border-radius: 13px;
        }

        .form-actions {
            flex-direction: column-reverse;
            gap: 9px;
        }

        .form-actions .btn {
            justify-content: center;
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('users.index') }}" class="btn btn-secondary back-link">
        &larr; Back to User Management
    </a>
</div>

<div class="form-card">
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="info-box full-width">
                <strong>Staff Account Information</strong><br>
                Create an individual account for each KFHI staff member. The assigned role determines system permissions.
            </div>

            <div class="form-group full-width">
                <label for="profile_photo">Profile Picture</label>
                <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/jpg,image/webp">
                @error('profile_photo')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
                <small style="color: #798b7e; font-size: 12px;">JPG, JPEG, PNG or WEBP. Max size: 2MB.</small>
            </div>

            <div class="form-group">
                <label>Full Name <span style="color: #b33a3a;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
                @error('name')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Username <span style="color: #b33a3a;">*</span></label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Enter username" required>
                @error('username')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email Address <span style="color: #b33a3a;">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required>
                @error('email')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter phone number">
                @error('phone')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Role <span style="color: #b33a3a;">*</span></label>
                <select name="role" required>
                    <option value="">Select role</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="child_officer" {{ old('role') === 'child_officer' ? 'selected' : '' }}>Child Officer</option>
                    <option value="field_officer" {{ old('role') === 'field_officer' ? 'selected' : '' }}>Field Officer</option>
                    <option value="enumerator" {{ old('role') === 'enumerator' ? 'selected' : '' }}>Enumerator</option>
                </select>
                @error('role')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Status <span style="color: #b33a3a;">*</span></label>
                <select name="status" required>
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password <span style="color: #b33a3a;">*</span></label>
                <input type="password" name="password" placeholder="Enter password" required>
                @error('password')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password <span style="color: #b33a3a;">*</span></label>
                <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save User</button>
        </div>
    </form>
</div>
@endsection