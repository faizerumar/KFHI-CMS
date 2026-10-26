
@extends('layouts.admin')

@section('title', 'Add Child')
@section('page_title', 'Add New Child')
@section('page_description', 'Register a new child in the KFHI Child Management System.')

@section('styles')
<style>
    /* Forest + Mint dashboard theme */
    .add-child-page {
        --forest: #063c30;
        --forest-2: #075b46;
        --green: #07835e;
        --mint: #36c99a;
        --ink: #142336;
        --muted: #718096;
        --line: #e3e9ee;
        --canvas: #f7f9fc;

        color: var(--ink);
        font-family: Arial, Helvetica, sans-serif;
        padding-bottom: 22px;
    }

    .add-child-page *,
    .add-child-page *::before,
    .add-child-page *::after {
        box-sizing: border-box;
    }

    /* Back navigation */
    .ac-page-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .ac-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        color: #43536a;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }

    .ac-back-link:hover {
        color: var(--green);
        border-color: #b8dfcf;
        background: #f3fbf7;
    }

    /* Main card */
    .add-child-page .ac-card {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 26px;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(20, 35, 54, .04);
    }

    .ac-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 22px;
        padding-bottom: 20px;
        border-bottom: 1px solid #edf0f3;
    }

    .ac-header-icon {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border-radius: 12px;
        background: #e9fbf3;
        color: var(--green);
        font-size: 22px;
    }

    .ac-card-header h2 {
        margin: 2px 0 6px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 700;
    }

    .ac-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    /* Form sections */
    .add-child-page .section-title {
        margin: 0 0 19px;
        color: #33445a;
        font-size: 13px;
        font-weight: 700;
    }

    .ac-section-label {
        margin: 4px 0 -3px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf0f3;
        color: #526276;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .add-child-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 20px;
    }

    .add-child-page .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .add-child-page .full-width {
        grid-column: 1 / -1;
    }

    /* Form labels */
    .add-child-page .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #35465b;
        font-size: 12px;
        font-weight: 700;
    }

    .add-child-page .required {
        color: #dc5555;
    }

    /* Text inputs, dropdowns and textareas */
    .add-child-page .form-group input:not([type="file"]),
    .add-child-page .form-group select,
    .add-child-page .form-group textarea {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 11px 13px;
        border: 1px solid #dce3ea;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .add-child-page .form-group input::placeholder,
    .add-child-page .form-group textarea::placeholder {
        color: #a0aaba;
    }

    .add-child-page .form-group input:focus,
    .add-child-page .form-group select:focus,
    .add-child-page .form-group textarea:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(7, 131, 94, .10);
    }

    .add-child-page .form-group textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.6;
    }

    /* Child photo upload */
    .add-child-page .form-group input[type="file"] {
        display: block;
        width: 100%;
        max-width: 100%;
        padding: 10px;
        border: 1px dashed #cbd8d2;
        border-radius: 9px;
        background: #fafcfb;
        color: #526276;
        font-size: 12px;
    }

    .add-child-page .form-group input[type="file"]:focus {
        outline: 2px solid rgba(7, 131, 94, .15);
        border-color: var(--green);
    }

    .ac-help-text {
        display: block;
        margin-top: 7px;
        color: #8290a0;
        font-size: 11px;
        line-height: 1.6;
    }

    /* Validation errors */
    .add-child-page .error {
        margin-top: 6px;
        color: #c33d49;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    /* Additional custom fields partial */
    .add-child-page .custom-fields-wrapper {
        margin-top: 24px;
    }

    /* Form buttons */
    .add-child-page .buttons {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #edf0f3;
    }

    .add-child-page .btn {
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

    .add-child-page .cancel-btn {
        border-color: var(--line);
        background: #fff;
        color: #536276;
    }

    .add-child-page .cancel-btn:hover {
        border-color: #cbd5df;
        background: #f7f9fc;
    }

    .add-child-page .save-btn {
        background: var(--green);
        color: #fff;
        box-shadow: 0 3px 8px rgba(7, 131, 94, .15);
    }

    .add-child-page .save-btn:hover {
        background: var(--forest);
        box-shadow: 0 5px 12px rgba(6, 60, 48, .17);
        transform: translateY(-1px);
    }

    .add-child-page .btn:focus-visible,
    .add-child-page .ac-back-link:focus-visible {
        outline: 3px solid rgba(54, 201, 154, .4);
        outline-offset: 3px;
    }

    /* Responsive design */
    @media (max-width: 700px) {
        .add-child-page .ac-card {
            padding: 19px;
        }

        .add-child-page .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .add-child-page .full-width {
            grid-column: auto;
        }

        .add-child-page .buttons {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .add-child-page .btn {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .add-child-page .ac-card {
            padding: 15px;
            border-radius: 12px;
        }

        .ac-card-header {
            gap: 10px;
        }

        .ac-header-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }
    }
</style>
@endsection

@section('content')
<div class="add-child-page">

    <div class="ac-page-actions">
        <a href="{{ route('children.index') }}" class="ac-back-link">
            <span aria-hidden="true">&larr;</span>
            Back to Child Management
        </a>
    </div>

    <div class="ac-card">

        <div class="ac-card-header">
            <div class="ac-header-icon" aria-hidden="true">＋</div>
            <div>
                <h2>Add New Child</h2>
                <p>Register a child and enter their personal, educational, and location details.</p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('children.store') }}"
            enctype="multipart/form-data"
        >
            @csrf

            <h3 class="section-title">Child Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label for="child_code">
                        Child Code <span class="required">*</span>
                    </label>

                    <input
                        id="child_code"
                        type="text"
                        name="child_code"
                        value="{{ old('child_code') }}"
                        placeholder="Example: KFHI-CH-0001"
                    >

                    @error('child_code')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="profile_photo">Child Photo</label>

                    <input
                        id="profile_photo"
                        type="file"
                        name="profile_photo"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="ac-help-text">
                        JPG, PNG or WebP. Maximum size: 2 MB.
                    </small>

                    @error('profile_photo')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="ac-section-label full-width">
                    Personal Details
                </div>

                <div class="form-group">
                    <label for="first_name">
                        First Name <span class="required">*</span>
                    </label>

                    <input
                        id="first_name"
                        type="text"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        placeholder="Enter first name"
                    >

                    @error('first_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="middle_name">Middle Name</label>

                    <input
                        id="middle_name"
                        type="text"
                        name="middle_name"
                        value="{{ old('middle_name') }}"
                        placeholder="Enter middle name"
                    >
                </div>

                <div class="form-group">
                    <label for="last_name">
                        Last Name <span class="required">*</span>
                    </label>

                    <input
                        id="last_name"
                        type="text"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        placeholder="Enter last name"
                    >

                    @error('last_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth">
                        Date of Birth <span class="required">*</span>
                    </label>

                    <input
                        id="date_of_birth"
                        type="date"
                        name="date_of_birth"
                        value="{{ old('date_of_birth') }}"
                    >

                    @error('date_of_birth')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="gender">
                        Gender <span class="required">*</span>
                    </label>

                    <select id="gender" name="gender">
                        <option value="">Select gender</option>

                        <option value="male"
                            {{ old('gender') === 'male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="female"
                            {{ old('gender') === 'female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="other"
                            {{ old('gender') === 'other' ? 'selected' : '' }}>
                            Other
                        </option>
                    </select>

                    @error('gender')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="ac-section-label full-width">
                    Education Information
                </div>

                <div class="form-group">
                    <label for="school_name">School Name</label>

                    <input
                        id="school_name"
                        type="text"
                        name="school_name"
                        value="{{ old('school_name') }}"
                        placeholder="Enter school name"
                    >
                </div>

                <div class="form-group">
                    <label for="grade">Grade</label>

                    <input
                        id="grade"
                        type="text"
                        name="grade"
                        value="{{ old('grade') }}"
                        placeholder="Example: Grade 8"
                    >
                </div>

                <div class="ac-section-label full-width">
                    Location Information
                </div>

                <div class="form-group">
                    <label for="district">District</label>

                    <input
                        id="district"
                        type="text"
                        name="district"
                        value="{{ old('district') }}"
                        placeholder="Enter district"
                    >
                </div>

                <div class="form-group">
                    <label for="gn_division">GN Division</label>

                    <input
                        id="gn_division"
                        type="text"
                        name="gn_division"
                        value="{{ old('gn_division') }}"
                        placeholder="Enter GN Division"
                    >

                    @error('gn_division')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="address">Address</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter child's address"
                    >{{ old('address') }}</textarea>
                </div>

                <div class="ac-section-label full-width">
                    Additional Information
                </div>

                <div class="form-group full-width">
                    <label for="notes">Notes</label>

                    <textarea
                        id="notes"
                        name="notes"
                        placeholder="Additional information about the child"
                    >{{ old('notes') }}</textarea>
                </div>

            </div>

            <div class="custom-fields-wrapper">
                @include('admin.children._custom_fields')
            </div>

            <div class="buttons">
                <a
                    href="{{ route('children.index') }}"
                    class="btn cancel-btn"
                >
                    Cancel
                </a>

                <button type="submit" class="btn save-btn">
                    <span aria-hidden="true">✓</span>
                    Save Child
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
