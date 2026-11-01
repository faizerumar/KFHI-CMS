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
        .muted{color:#68776e;font-size:14px}
        label.q{display:block;font-weight:700;font-size:14px;margin-bottom:8px;color:#31583a}
        .req{color:#c62828}
        .group{margin-bottom:22px}
        input[type=text],input[type=tel],input[type=number],input[type=date],select,textarea{width:100%;padding:12px;border:1px solid #cbd8ce;border-radius:9px;font:inherit;background:#fbfdfb}
        textarea{min-height:100px;resize:vertical}
        .choice{display:flex;align-items:center;gap:8px;margin:7px 0;font-size:14px}
        .choice input{width:auto}
        .rating{display:flex;gap:14px;flex-wrap:wrap}
        .errors{background:#fff0f0;color:#b71c1c;border-radius:10px;padding:14px;margin-bottom:18px;font-size:14px}
        .err{color:#b71c1c;font-size:12px;margin-top:5px}
        .btn{width:100%;padding:14px;border:0;border-radius:10px;background:#287843;color:#fff;font:inherit;font-weight:700;cursor:pointer}
        .btn:hover{background:#206538}
        hr{border:0;border-top:1px solid #e5eee8;margin:20px 0}
    </style>
</head>
<body>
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

    <form method="POST" action="{{ route('enumerator.invite.submit', $token) }}">
        @csrf

        <div class="card">
            <div class="group">
                <label class="q" for="enumerator_name">Your name <span class="req">*</span></label>
                <input type="text" id="enumerator_name" name="enumerator_name"
                       value="{{ old('enumerator_name', session('enumerator_name')) }}" required maxlength="255">
                @error('enumerator_name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="group" style="margin-bottom:0">
                <label class="q" for="enumerator_phone">Your phone (optional)</label>
                <input type="tel" id="enumerator_phone" name="enumerator_phone"
                       value="{{ old('enumerator_phone', session('enumerator_phone')) }}" maxlength="30">
            </div>
        </div>

        <div class="card">
            @foreach($questionnaire->questions->sortBy('sort_order') as $question)
                @php
                    $name = 'question_' . $question->id;
                    $type = strtolower((string) $question->question_type);
                    $options = $question->options->sortBy('sort_order');
                @endphp

                <div class="group">
                    <label class="q" for="{{ $name }}">
                        {{ $loop->iteration }}. {{ $question->question_text }}
                        @if($question->is_required)<span class="req">*</span>@endif
                    </label>

                    @if(in_array($type, ['textarea', 'paragraph', 'long_text', 'long text']))
                        <textarea id="{{ $name }}" name="{{ $name }}">{{ old($name) }}</textarea>

                    @elseif(in_array($type, ['number', 'numeric']))
                        <input type="number" step="any" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}">

                    @elseif($type === 'date')
                        <input type="date" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}">

                    @elseif(in_array($type, ['dropdown', 'select']))
                        <select id="{{ $name }}" name="{{ $name }}">
                            <option value="">Select an option</option>
                            @foreach($options as $option)
                                <option value="{{ $option->option_value }}" @selected(old($name) == $option->option_value)>{{ $option->option_label }}</option>
                            @endforeach
                        </select>

                    @elseif(in_array($type, ['checkbox', 'checkboxes', 'multiple_choice', 'multi_select']))
                        @foreach($options as $option)
                            <label class="choice">
                                <input type="checkbox" name="{{ $name }}[]" value="{{ $option->option_value }}"
                                       @checked(in_array($option->option_value, (array) old($name, [])))>
                                {{ $option->option_label }}
                            </label>
                        @endforeach

                    @elseif(in_array($type, ['radio', 'poll', 'single_choice']))
                        @foreach($options as $option)
                            <label class="choice">
                                <input type="radio" name="{{ $name }}" value="{{ $option->option_value }}" @checked(old($name) == $option->option_value)>
                                {{ $option->option_label }}
                            </label>
                        @endforeach

                    @elseif(in_array($type, ['yes_no', 'yesno', 'yes/no', 'boolean']))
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
                @if(! $loop->last)<hr>@endif
            @endforeach
        </div>

        <button class="btn" type="submit">Submit response</button>
    </form>
</div>
</body>
</html>