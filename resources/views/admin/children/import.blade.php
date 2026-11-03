@extends('layouts.admin')

@section('title', 'Import Children')
@section('page_title', 'Import Children')
@section('page_description', 'Add many children at once from a CSV file.')

@section('styles')
<style>
    .imp-card{max-width:820px;background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:26px;margin-bottom:18px}
    .imp-card h2{margin:0 0 12px;font-size:16px;color:#063c30}
    .imp-card p,.imp-card li{color:#52665f;font-size:13px;line-height:1.7}
    .imp-card ul{padding-left:20px;margin:8px 0 0}
    .imp-field{margin-bottom:18px}
    .imp-field label{display:block;margin-bottom:7px;font-size:13px;font-weight:700;color:#35465b}
    .imp-field input[type=text],.imp-field input[type=file]{width:100%;padding:11px 13px;border:1px solid #d7e1e8;border-radius:9px;font-size:13px;background:#fff}
    .imp-check{display:flex;align-items:flex-start;gap:9px;font-size:13px;color:#35465b}
    .imp-check input{margin-top:3px}
    .imp-muted{display:block;margin-top:5px;color:#8290a0;font-size:12px}
    .imp-err{color:#b42318;font-size:12px;margin-top:5px}
    code{background:#f0f6f4;padding:2px 6px;border-radius:5px;font-size:12px}
</style>
@endsection

@section('content')
<div style="margin-bottom:18px">
    <a href="{{ route('children.index') }}" class="btn btn-secondary">← Back to Children</a>
</div>

<div class="imp-card">
    <p>Use this feature to add many children at once from a CSV file. The file must be in the correct format, with the first row containing column headers. You can download a template to see the required columns.</p>
    <p>When you upload a file, the system will check for errors and show you a preview of the changes. You can then confirm to save the changes to the database.</p>
    <p style="margin-top:12px"><a href="{{ route('children.import.template') }}" class="btn btn-secondary">⬇ Download CSV template</a></p>
</div>

<form class="imp-card" method="POST" action="{{ route('children.import.upload') }}" enctype="multipart/form-data">
    @csrf

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="imp-field">
        <label for="file">CSV file</label>
        <input id="file" type="file" name="file" accept=".csv,text/csv" required>
        @error('file')<div class="imp-err">{{ $message }}</div>@enderror
    </div>

    <div class="imp-field">
        <label for="default_district">District for all rows (optional)</label>
        <input id="default_district" type="text" name="default_district" value="{{ old('default_district') }}" maxlength="100" placeholder="Example: Badulla">
        <span class="imp-muted">Used only when the file has no District column or the cell is empty.</span>
    </div>

    <div class="imp-field">
        <label class="imp-check">
            <input type="checkbox" name="update_existing" value="1" @checked(old('update_existing'))>
            <span>Update children whose Child ID already exists<span class="imp-muted">Fills in details like GN division, school and phone numbers. Names and IDs are never changed. If unticked, existing children are skipped.</span></span>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Upload and preview</button>
</form>
@endsection