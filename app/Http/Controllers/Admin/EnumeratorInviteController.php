<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EnumeratorInvite;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnumeratorInviteController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $invites = EnumeratorInvite::with(['event', 'creator'])->withCount('responses')->latest()->get();
        $invites->each(fn (EnumeratorInvite $invite) => $invite->setAttribute('share_url', route('enumerator.invite.show', ['token' => $invite->token_encrypted])));
        $events = Event::latest('event_date')->get();

        return view('admin.enumerator-invites.index', compact('invites', 'events'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $token = Str::random(64);
        EnumeratorInvite::create([
            'event_id' => $validated['event_id'],
            'created_by' => $request->user()->id,
            'token_hash' => hash('sha256', $token),
            'token_encrypted' => $token,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('admin.enumerator-invites.index')
            ->with('generated_link', route('enumerator.invite.show', $token));
    }

    public function destroy(EnumeratorInvite $invite): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $invite->update(['revoked_at' => now()]);

        return redirect()->route('admin.enumerator-invites.index')->with('success', 'Enumerator link revoked.');
    }
}
