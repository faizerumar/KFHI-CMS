<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $questionnaire->title }} | KFHI CMS</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#eef7f1;color:#1f3d2b;font-family:Arial,sans-serif}
        .wrap{width:min(760px,94%);margin:0 auto;padding:28px 0 50px}
        .card{background:#fff;border:1px solid #dce8df;border-radius:16px;padding:26px;margin-bottom:18px}
        h1{margin:0 0 6px;color:#2e7d32;font-size:24px}
        h2.section{margin:0 0 18px;padding-bottom:10px;border-bottom:1px solid #e5eee8;color:#2e7d32;font-size:17px}
        .muted{color:#68776e;font-size:14px}
        label.q{display:block;font-weight:700;font-size:14px;margin-bottom:8px;color:#31583a}
        .req{color:#c62828}
        .group{margin-bottom:22px}
        .group:last-child{margin-bottom:0}
        input[type=text],input[type=tel],input[type=number],input[type=date],input[type=time],select,textarea{width:100%;padding:12px;border:1px solid #cbd8ce;border-radius:9px;font:inherit;background:#fbfdfb}
        textarea{min-height:100px;resize:vertical}
        .choice{display:flex;align-items:center;gap:8px;margin:7px 0;font-size:14px}
        .choice input{width:auto}
        .rating{display:flex;gap:14px;flex-wrap:wrap}
        .errors{background:#fff0f0;color:#b71c1c;border-radius:10px;padding:14px;margin-bottom:18px;font-size:14px}
        .err{color:#b71c1c;font-size:12px;margin-top:5px}
        .btn{width:100%;padding:14px;border:0;border-radius:10px;background:#287843;color:#fff;font:inherit;font-weight:700;cursor:pointer}
        .btn:hover{background:#206538}
        input[readonly]{background:#eaf6ee}
        .rep-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;align-items:end;padding:12px;margin-bottom:10px;border:1px solid #dce8df;border-radius:10px;background:#f8fcf9}
        .rep-cell label{display:block;font-size:12px;font-weight:700;margin-bottom:5px;color:#52665f}
        .rep-add,.rep-remove{border:0;border-radius:8px;padding:9px 14px;font:inherit;font-size:13px;font-weight:700;cursor:pointer}
        .rep-add{background:#e8f3eb;color:#2e7d32}
        .rep-remove{background:#fdeaea;color:#c62828}
        .photo-preview{display:none;width:130px;height:160px;object-fit:cover;border-radius:10px;margin-top:10px;border:1px solid #dce8df}
    </style>
</head>
<body>
@php
    // Options created in the admin panel may have no stored value, so fall back to the label.
    $optValue = fn ($option) => $option->option_value ?? $option->option_label;
    $groups = $questionnaire->questions->sortBy('sort_order')->groupBy(fn ($q) => $q->settings['section'] ?? '');
    $number = 0;
@endphp
<div class="wrap">
    <div class="card">
        <h1>{{ $questionnaire->title }}</h1>
        <div class="muted">{{ $questionnaire->event->title }} · {{ $questionnaire->event->event_date?->format('M j, Y') }}</div>
        @if($questionnaire->description)
            <p class="muted">{{ $questionnaire->description }}</p>
        @endif
    </div>

    @if($errors->any())
        <div class="errors">Please check the highlighted fields and try again.</div>
    @endif

    <form method="POST" action="{{ route('enumerator.invite.submit', $token) }}" enctype="multipart/form-data">
        @csrf

        <div class="card">
            <div class="group">
                <label class="q" for="enumerator_name">Your name <span class="req">*</span></label>
                <input type="text" id="enumerator_name" name="enumerator_name"
                       value="{{ old('enumerator_name', session('enumerator_name')) }}" required maxlength="255">
                @error('enumerator_name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="group">
                <label class="q" for="enumerator_phone">Your phone (optional)</label>
                <input type="tel" id="enumerator_phone" name="enumerator_phone"
                       value="{{ old('enumerator_phone', session('enumerator_phone')) }}" maxlength="30">
            </div>
        </div>

        @foreach($groups as $sectionName => $questions)
            <div class="card">
                @if($sectionName !== '')
                    <h2 class="section">{{ $sectionName }}</h2>
                @endif

                @foreach($questions as $question)
                    @php
                        $number++;
                        $name = 'question_' . $question->id;
                        $type = strtolower((string) $question->question_type);
                        $options = $question->options->sortBy('sort_order');
                        $kind = $question->settings['kind'] ?? null;
                        $dkey = $question->settings['key'] ?? '';
                    @endphp

                    <div class="group">
                        <label class="q" for="{{ $name }}">
                            {{ $number }}. {{ $question->question_text }}
                            @if($question->is_required)<span class="req">*</span>@endif
                        </label>

                        @if($kind === 'photo')
                            <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" onchange="previewPhoto(this)">
                            <img class="photo-preview" alt="Photo preview">

                        @elseif($kind === 'auto')
                            <input type="text" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" readonly data-auto="{{ $question->settings['auto'] ?? '' }}" placeholder="Calculated automatically">

                        @elseif($kind === 'repeater')
                            @php $oldRows = old($name, []); @endphp
                            <div class="repeater" data-name="{{ $name }}"
                                 data-fields="{{ json_encode($question->settings['fields'] ?? []) }}"
                                 data-rows="{{ json_encode(array_values(is_array($oldRows) ? $oldRows : [])) }}">
                                <div class="rep-rows"></div>
                                <button type="button" class="rep-add">+ {{ $question->settings['add_label'] ?? 'Add row' }}</button>
                            </div>
                            @foreach($errors->getMessages() as $errKey => $errMessages)
                                @if(str_starts_with($errKey, $name . '.'))
                                    <div class="err">{{ $errMessages[0] }}</div>
                                    @break
                                @endif
                            @endforeach

                        @elseif($type === 'textarea')
                            <textarea id="{{ $name }}" name="{{ $name }}">{{ old($name) }}</textarea>

                        @elseif($type === 'number')
                            <input type="number" step="any" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" data-key="{{ $dkey }}">

                        @elseif($type === 'date')
                            <input type="date" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" data-key="{{ $dkey }}">

                        @elseif($type === 'time')
                            <input type="time" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}">

                        @elseif($type === 'select')
                            <select id="{{ $name }}" name="{{ $name }}">
                                <option value="">Select an option</option>
                                @foreach($options as $option)
                                    <option value="{{ $optValue($option) }}" @selected(old($name) == $optValue($option))>{{ $option->option_label }}</option>
                                @endforeach
                            </select>

                        @elseif($type === 'checkbox')
                            @foreach($options as $option)
                                <label class="choice">
                                    <input type="checkbox" name="{{ $name }}[]" value="{{ $optValue($option) }}"
                                           @checked(in_array($optValue($option), (array) old($name, [])))>
                                    {{ $option->option_label }}
                                </label>
                            @endforeach

                        @elseif(in_array($type, ['radio', 'poll']))
                            @foreach($options as $option)
                                <label class="choice">
                                    <input type="radio" name="{{ $name }}" value="{{ $optValue($option) }}" @checked(old($name) == $optValue($option))>
                                    {{ $option->option_label }}
                                </label>
                            @endforeach

                        @elseif($type === 'yes_no')
                            <label class="choice"><input type="radio" name="{{ $name }}" value="yes" @checked(old($name) === 'yes')> Yes</label>
                            <label class="choice"><input type="radio" name="{{ $name }}" value="no" @checked(old($name) === 'no')> No</label>

                        @elseif($type === 'rating')
                            @php $max = (int) ($question->settings['max'] ?? 5); @endphp
                            <div class="rating">
                                @for($i = 1; $i <= $max; $i++)
                                    <label class="choice"><input type="radio" name="{{ $name }}" value="{{ $i }}" @checked(old($name) == $i)> {{ $i }}</label>
                                @endfor
                            </div>

                        @else
                            <input type="text" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}">
                        @endif

                        @error($name)<div class="err">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
        @endforeach

        <button class="btn" type="submit">Submit response</button>
    </form>
</div>
<script>
function previewPhoto(input) {
    const img = input.parentElement.querySelector('.photo-preview');
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
}

function calculateAuto() {
    const val = key => document.querySelector('[data-key="' + key + '"]')?.value;
    document.querySelectorAll('[data-auto]').forEach(el => {
        if (el.dataset.auto === 'age') {
            const dob = val('dob');
            if (!dob) { el.value = ''; return; }
            const b = new Date(dob), t = new Date();
            let age = t.getFullYear() - b.getFullYear();
            const m = t.getMonth() - b.getMonth();
            if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;
            el.value = age >= 0 ? age : '';
        }
        if (el.dataset.auto === 'bmi') {
            const h = parseFloat(val('height_cm')), w = parseFloat(val('weight_kg'));
            el.value = (h > 0 && w > 0) ? (w / Math.pow(h / 100, 2)).toFixed(1) : '';
        }
    });
}
document.addEventListener('input', calculateAuto);
calculateAuto();

document.querySelectorAll('.repeater').forEach(box => {
    const name = box.dataset.name;
    const fields = JSON.parse(box.dataset.fields || '[]');
    const oldRows = JSON.parse(box.dataset.rows || '[]');
    const wrap = box.querySelector('.rep-rows');
    let index = 0;

    function addRow(values) {
        values = values || {};
        const i = index++;
        const row = document.createElement('div');
        row.className = 'rep-row';

        fields.forEach(f => {
            const cell = document.createElement('div');
            cell.className = 'rep-cell';
            const label = document.createElement('label');
            label.textContent = f.label;
            cell.append(label);

            let input;
            if (f.type === 'select') {
                input = document.createElement('select');
                input.add(new Option('Select', ''));
                (f.options || []).forEach(o => input.add(new Option(o, o)));
            } else {
                input = document.createElement('input');
                input.type = f.type === 'file' ? 'file' : (f.type || 'text');
                if (f.type === 'number') input.step = 'any';
                if (f.type === 'file') input.accept = '.pdf,.jpg,.jpeg,.png';
            }
            input.name = name + '[' + i + '][' + f.key + ']';
            if (f.type !== 'file' && values[f.key] !== undefined && values[f.key] !== null) {
                input.value = values[f.key];
            }
            cell.append(input);
            row.append(cell);
        });

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'rep-remove';
        remove.textContent = 'Remove';
        remove.addEventListener('click', () => row.remove());
        row.append(remove);
        wrap.append(row);
    }

    box.querySelector('.rep-add').addEventListener('click', () => addRow());
    oldRows.forEach(r => addRow(r));
});
</script>
</body>
</html>