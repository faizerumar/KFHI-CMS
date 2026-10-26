@extends('layouts.admin')

@section('title', 'Edit Guardian')
@section('page_title', 'Edit Guardian')
@section('page_description', 'Update guardian information and child assignment.')

@section('styles')
<style>
    .form-card {
        background: var(--white, #fff);
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 2px 5px #14233605;
        border: 1px solid var(--line, #e3e9ee);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    label {
        margin-bottom: 6px;
        font-weight: 600;
        color: var(--ink, #142336);
        font-size: 12px;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--line, #e3e9ee);
        border-radius: 10px;
        outline: none;
        font-size: 13px;
        font-family: inherit;
        background: var(--white, #fff);
        color: var(--ink, #142336);
        transition: border-color 0.15s;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: var(--mint, #36c99a);
        box-shadow: 0 0 0 3px rgba(54, 201, 154, 0.12);
    }

    textarea {
        min-height: 90px;
        resize: vertical;
    }

    .required {
        color: #b33a3a;
    }

    .error {
        margin-top: 5px;
        color: #b33a3a;
        font-size: 12px;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 8px;
    }

    .checkbox-group input {
        width: auto;
    }

    .checkbox-group label {
        margin: 0;
        font-weight: 600;
        color: var(--ink, #142336);
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--line, #e3e9ee);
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
        .form-grid {
            grid-template-columns: 1fr;
        }
        .full-width {
            grid-column: auto;
        }
        .actions {
            flex-direction: column-reverse;
        }
        .actions .btn-theme-primary,
        .actions .btn-theme-secondary {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="form-card">
    <form method="POST" action="{{ route('guardians.update', $guardian) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- Child Search & Selection --}}
            <div class="form-group full-width" style="position: relative;">
                <label>
                    Search & Select Child <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="childSearch"
                    placeholder="Search by child ID or name..."
                    autocomplete="off"
                    value="{{ $guardian->child ? $guardian->child->child_code . ' - ' . $guardian->child->first_name . ' ' . $guardian->child->last_name : '' }}"
                >

                <input
                    type="hidden"
                    name="child_id"
                    id="childId"
                    value="{{ old('child_id', $guardian->child_id) }}"
                >

                <div
                    id="childSuggestions"
                    style="
                        display: none;
                        position: absolute;
                        left: 0;
                        right: 0;
                        top: 100%;
                        margin-top: 4px;
                        background: var(--white, #fff);
                        border: 1px solid var(--line, #e3e9ee);
                        border-radius: 10px;
                        box-shadow: 0 8px 20px rgba(20, 35, 54, 0.08);
                        max-height: 250px;
                        overflow-y: auto;
                        z-index: 1000;
                    "
                ></div>

                <div
                    id="selectedChild"
                    style="
                        margin-top: 8px;
                        padding: 10px 14px;
                        background: #e9fbf3;
                        border: 1px solid #d7f5e9;
                        border-radius: 8px;
                        color: #087a56;
                        font-weight: 600;
                        font-size: 12px;
                        display: {{ $guardian->child ? 'block' : 'none' }};
                    "
                >
                    @if($guardian->child)
                        ✓ Selected Child: {{ $guardian->child->child_code }} - {{ $guardian->child->first_name }} {{ $guardian->child->last_name }}
                    @endif
                </div>

                @error('child_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Full Name --}}
            <div class="form-group">
                <label>
                    Guardian Full Name <span class="required">*</span>
                </label>
                <input
                    type="text"
                    name="full_name"
                    value="{{ old('full_name', $guardian->full_name) }}"
                    placeholder="Enter guardian full name"
                >
                @error('full_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Relationship --}}
            <div class="form-group">
                <label>
                    Relationship <span class="required">*</span>
                </label>
                <input
                    type="text"
                    name="relationship"
                    value="{{ old('relationship', $guardian->relationship) }}"
                    placeholder="e.g. Father, Mother, Guardian"
                >
                @error('relationship')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="form-group">
                <label>
                    Phone Number <span class="required">*</span>
                </label>
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone', $guardian->phone) }}"
                    placeholder="Enter phone number"
                >
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Alternate Phone --}}
            <div class="form-group">
                <label>Alternate Phone</label>
                <input
                    type="text"
                    name="alternate_phone"
                    value="{{ old('alternate_phone', $guardian->alternate_phone) }}"
                    placeholder="Optional"
                >
                @error('alternate_phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Occupation --}}
            <div class="form-group">
                <label>Occupation</label>
                <input
                    type="text"
                    name="occupation"
                    value="{{ old('occupation', $guardian->occupation) }}"
                    placeholder="Enter occupation"
                >
                @error('occupation')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Primary Guardian Checkbox --}}
            <div class="form-group">
                <label>Guardian Type</label>
                <div class="checkbox-group">
                    <input
                        type="checkbox"
                        name="is_primary"
                        value="1"
                        id="is_primary"
                        {{ old('is_primary', $guardian->is_primary) ? 'checked' : '' }}
                    >
                    <label for="is_primary">Set as Primary Guardian</label>
                </div>
            </div>

            {{-- Address --}}
            <div class="form-group full-width">
                <label>Address</label>
                <textarea
                    name="address"
                    placeholder="Enter guardian address"
                >{{ old('address', $guardian->address) }}</textarea>
                @error('address')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="actions">
            <a href="{{ route('guardians.show', $guardian) }}" class="btn-theme-secondary">
                Cancel
            </a>
            <button type="submit" class="btn-theme-primary">
                Update Guardian
            </button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    const children = @json($children);

    const childSearch = document.getElementById('childSearch');
    const childId = document.getElementById('childId');
    const childSuggestions = document.getElementById('childSuggestions');
    const selectedChild = document.getElementById('selectedChild');

    childSearch.addEventListener('input', function () {
        const search = this.value.toLowerCase().trim();
        childSuggestions.innerHTML = '';

        if (search.length === 0) {
            childSuggestions.style.display = 'none';
            childId.value = '';
            selectedChild.style.display = 'none';
            return;
        }

        const results = children.filter(child => {
            const childCode = (child.child_code || '').toLowerCase();
            const firstName = (child.first_name || '').toLowerCase();
            const middleName = (child.middle_name || '').toLowerCase();
            const lastName = (child.last_name || '').toLowerCase();

            return (
                childCode.includes(search) ||
                firstName.includes(search) ||
                middleName.includes(search) ||
                lastName.includes(search)
            );
        });

        if (results.length === 0) {
            childSuggestions.innerHTML = `
                <div style="padding: 12px 14px; color: var(--muted, #718096); text-align: center; font-size: 13px;">
                    No child found
                </div>
            `;
            childSuggestions.style.display = 'block';
            return;
        }

        results.forEach(child => {
            const item = document.createElement('div');
            item.style.cssText = `
                padding: 10px 14px;
                cursor: pointer;
                border-bottom: 1px solid var(--line, #e3e9ee);
                display: flex;
                align-items: center;
                gap: 12px;
                transition: background 0.15s;
            `;

            const fullName = [child.first_name, child.middle_name, child.last_name].filter(Boolean).join(' ');

            let photoHtml = '';
            if (child.profile_photo) {
                photoHtml = `
                    <img src="/storage/${child.profile_photo}" alt="${fullName}" style="width: 36px; height: 36px; object-fit: cover; border-radius: 50%; border: 1px solid var(--line);">
                `;
            } else {
                photoHtml = `
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #e9fbf3; color: #087a56; display: grid; place-items: center; font-weight: 700; font-size: 12px; flex-shrink: 0;">
                        ${child.first_name ? child.first_name.charAt(0).toUpperCase() : '?'}
                    </div>
                `;
            }

            item.innerHTML = `
                ${photoHtml}
                <div>
                    <div style="font-weight: 600; color: var(--ink, #142336); font-size: 12px;">${child.child_code}</div>
                    <div style="margin-top: 2px; font-size: 11px; color: var(--muted, #718096);">${fullName}</div>
                </div>
            `;

            item.addEventListener('mouseenter', function () {
                this.style.background = 'var(--canvas, #f7f9fc)';
            });

            item.addEventListener('mouseleave', function () {
                this.style.background = 'var(--white, #fff)';
            });

            item.addEventListener('click', function () {
                childId.value = child.id;
                childSearch.value = `${child.child_code} - ${fullName}`;
                selectedChild.innerHTML = `✓ Selected Child: ${child.child_code} - ${fullName}`;
                selectedChild.style.display = 'block';
                childSuggestions.style.display = 'none';
            });

            childSuggestions.appendChild(item);
        });

        childSuggestions.style.display = 'block';
    });

    document.addEventListener('click', function (event) {
        if (!childSearch.contains(event.target) && !childSuggestions.contains(event.target)) {
            childSuggestions.style.display = 'none';
        }
    });
</script>
@endsection