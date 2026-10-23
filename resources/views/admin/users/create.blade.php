@extends('layouts.admin')

@section('title', 'Add New User')
@section('page_title', 'Add New User')
@section('page_description', 'Create a new KFHI CMS user account and assign appropriate permissions.')

@section('styles')
<style>
    .form-card {
        background: #f4faf5;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 5px 5px 16px rgba(0, 70, 30, 0.07);
        border: 1px solid #e1eee4;
        max-width: 900px;
        margin: 0 auto;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .info-box {
        background: #e8f4ec;
        border-left: 4px solid #2e7d4f;
        padding: 14px 18px;
        border-radius: 8px;
        color: #2e593c;
        font-size: 13px;
        line-height: 1.5;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #2b5638;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #c9decb;
        border-radius: 10px;
        background: #ffffff;
        font-size: 14px;
        color: #223c2a;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #2e7d4f;
        box-shadow: 0 0 0 3px rgba(46, 125, 79, 0.15);
    }

    .error-msg {
        color: #b33a3a;
        font-size: 12px;
        margin-top: 5px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #dce8de;
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('users.index') }}" class="btn btn-secondary">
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