@extends('layouts.admin')

@section('title', 'User Details')
@section('page_title', 'User Details')
@section('page_description', 'Review this account’s information and access status.')

@section('styles')
<style>
    .user-detail-card { max-width: 760px; padding: 28px; background: #fff; border: 1px solid #e1eee4; border-radius: 16px; }
    .user-detail-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .user-detail { margin: 0; }
    .user-detail dt { color: #63776b; font-size: 12px; font-weight: 700; text-transform: uppercase; }
    .user-detail dd { margin: 6px 0 0; color: #1f5d34; font-size: 16px; overflow-wrap: anywhere; }
    .user-detail-actions { display: flex; gap: 10px; margin-top: 26px; }
    .user-detail-actions a { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 700; }
    .user-detail-edit { color: #fff; background: #16734a; }
    .user-detail-back { color: #315e43; background: #eaf4ed; }
</style>
@endsection

@section('content')
<section class="user-detail-card">
    <dl class="user-detail-list">
        <div class="user-detail"><dt>Name</dt><dd>{{ $user->name }}</dd></div>
        <div class="user-detail"><dt>Username</dt><dd>{{ $user->username }}</dd></div>
        <div class="user-detail"><dt>Email</dt><dd>{{ $user->email }}</dd></div>
        <div class="user-detail"><dt>Phone</dt><dd>{{ $user->phone ?: 'Not provided' }}</dd></div>
        <div class="user-detail"><dt>Role</dt><dd>{{ ucwords(str_replace('_', ' ', $user->role)) }}</dd></div>
        <div class="user-detail"><dt>Status</dt><dd>{{ ucfirst($user->status) }}</dd></div>
        <div class="user-detail"><dt>Last login</dt><dd>{{ $user->last_login_at?->format('M j, Y g:i A') ?? 'Never' }}</dd></div>
        <div class="user-detail"><dt>Account created</dt><dd>{{ $user->created_at?->format('M j, Y g:i A') ?? 'Unknown' }}</dd></div>
    </dl>
    <div class="user-detail-actions">
        <a class="user-detail-edit" href="{{ route('users.edit', $user) }}">Edit user</a>
        <a class="user-detail-back" href="{{ route('users.index') }}">Back to users</a>
    </div>
</section>
@endsection
