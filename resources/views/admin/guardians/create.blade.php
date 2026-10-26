<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Guardian - KFHI CMS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--canvas);
            color: var(--ink);
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: var(--ink);
            font-size: 28px;
        }

        .header p {
            margin-top: 7px;
            color: var(--muted);
        }

        .form-card {
            background: #ffffff;
            border: 1px solid var(--line);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(20, 35, 54, 0.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--ink);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            background: #ffffff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #168568;
            box-shadow: 0 0 0 3px rgba(8, 121, 87, 0.12);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .required {
            color: #b33a3a;
        }

        .error {
            margin-top: 6px;
            color: #b33a3a;
            font-size: 13px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 5px;
        }

        .checkbox-group input {
            width: auto;
        }

        .checkbox-group label {
            margin: 0;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--green);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--green-hover);
        }

        .btn-secondary {
            background: #eaf1ed;
            color: #315a49;
        }

        @media (max-width: 700px) {
            .container {
                padding: 18px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Add New Guardian</h1>
        <p>Register a guardian and connect them to a child.</p>
    </div>

    <div class="form-card">

        <form
            method="POST"
            action="{{ route('guardians.store') }}"
        >
            @csrf

            <div class="form-grid">

            {{-- Child --}}
<div class="form-group full-width" style="position:relative;">

    <label>
        Search & Select Child <span class="required">*</span>
    </label>

    {{-- Search box --}}
    <input
        type="text"
        id="childSearch"
        placeholder="Search by child ID or name..."
        autocomplete="off"
    >

    {{-- Hidden field that stores the selected child ID --}}
    <input
        type="hidden"
        name="child_id"
        id="childId"
        value="{{ old('child_id') }}"
    >

    {{-- Suggestions --}}
    <div
        id="childSuggestions"
        style="
            display:none;
            position:absolute;
            left:0;
            right:0;
            top:78px;
            background:#ffffff;
            border:1px solid var(--line);
            border-radius:10px;
            box-shadow:0 8px 20px rgba(20,35,54,0.12);
            max-height:250px;
            overflow-y:auto;
            z-index:1000;
        "
    ></div>

    {{-- Selected child --}}
    <div
        id="selectedChild"
        style="
            display:none;
            margin-top:10px;
            padding:12px 14px;
            background:#e9fbf3;
            border:1px solid #c9eddd;
            border-radius:10px;
            color:#087a56;
            font-weight:600;
        "
    ></div>

    @error('child_id')
        <div class="error">{{ $message }}</div>
    @enderror

</div>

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
                <div style="
                    padding:14px;
                    color:var(--muted);
                    text-align:center;
                ">
                    No child found
                </div>
            `;

            childSuggestions.style.display = 'block';
            return;
        }

        results.forEach(child => {

const item = document.createElement('div');

item.style.cssText = `
    padding:12px 14px;
    cursor:pointer;
    border-bottom:1px solid var(--line);
    transition:background 0.2s;
    display:flex;
    align-items:center;
    gap:12px;
`;

const fullName = [
    child.first_name,
    child.middle_name,
    child.last_name
]
.filter(Boolean)
.join(' ');

let photoHtml = '';

if (child.profile_photo) {

    photoHtml = `
        <img
            src="/storage/${child.profile_photo}"
            alt="${fullName}"
            style="
                width:42px;
                height:42px;
                object-fit:cover;
                border-radius:50%;
                border:2px solid var(--line);
            "
        >
    `;

} else {

    photoHtml = `
        <div style="
            width:42px;
            height:42px;
            border-radius:50%;
            background:#e9fbf3;
            color:#087a56;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
            flex-shrink:0;
        ">
            ${child.first_name ? child.first_name.charAt(0).toUpperCase() : '?'}
        </div>
    `;
}

item.innerHTML = `
    ${photoHtml}

    <div>
        <div style="
            font-weight:600;
            color:var(--ink);
        ">
            ${child.child_code}
        </div>

        <div style="
            margin-top:3px;
            font-size:13px;
            color:var(--muted);
        ">
            ${fullName}
        </div>
    </div>
`;

item.addEventListener('mouseenter', function () {
    this.style.background = '#f7f9fc';
});

item.addEventListener('mouseleave', function () {
    this.style.background = '#ffffff';
});

item.addEventListener('click', function () {

    childId.value = child.id;

    childSearch.value =
        `${child.child_code} - ${fullName}`;

    selectedChild.innerHTML = `
        ✓ Selected Child:
        ${child.child_code} - ${fullName}
    `;

    selectedChild.style.display = 'block';

    childSuggestions.style.display = 'none';
});

childSuggestions.appendChild(item);
});

    // Close suggestions when clicking outside
    document.addEventListener('click', function (event) {

        if (
            !childSearch.contains(event.target) &&
            !childSuggestions.contains(event.target)
        ) {
            childSuggestions.style.display = 'none';
        }
    });
</script>

                {{-- Full Name --}}
                <div class="form-group">
                    <label>
                        Guardian Full Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        value="{{ old('full_name') }}"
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
                        value="{{ old('relationship') }}"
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
                        value="{{ old('phone') }}"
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
                        value="{{ old('alternate_phone') }}"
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
                        value="{{ old('occupation') }}"
                        placeholder="Enter occupation"
                    >

                    @error('occupation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Primary Guardian --}}
                <div class="form-group">
                    <label>Guardian Type</label>

                    <div class="checkbox-group">
                        <input
                            type="checkbox"
                            name="is_primary"
                            value="1"
                            id="is_primary"
                            {{ old('is_primary') ? 'checked' : '' }}
                        >

                        <label for="is_primary">
                            Set as Primary Guardian
                        </label>
                    </div>

                    @error('is_primary')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="form-group full-width">
                    <label>Address</label>

                    <textarea
                        name="address"
                        placeholder="Enter guardian address"
                    >{{ old('address') }}</textarea>

                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="actions">

                <a
                    href="{{ route('guardians.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Save Guardian
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
