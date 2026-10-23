<?php

namespace App\Http\Controllers\Enumerator;

use App\Http\Controllers\Controller;
use App\Models\EnumeratorInvite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InviteController extends Controller
{
    public function show(Request $request, string $token): View|RedirectResponse
    {
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        if (auth()->check()) {
            if (auth()->user()->role === 'enumerator') {
                $invite->event->enumerators()->syncWithoutDetaching([auth()->id() => ['invited_by' => $invite->created_by]]);

                return redirect()->route('enumerator.dashboard');
            }

            return view('enumerator.invite', compact('invite', 'token'));
        }

        if ($request->boolean('existing')) {
            return redirect()->route('login')->with('enumerator_invite', route('enumerator.invite.show', $token));
        }

        return view('enumerator.invite', compact('invite', 'token'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        if ($request->user()) {
            if ($request->user()->role !== 'enumerator') {
                return back()->with('invite_account_notice', 'Log out of your current account before creating or joining an enumerator account.');
            }
            $invite->event->enumerators()->syncWithoutDetaching([$request->user()->id => ['invited_by' => $invite->created_by]]);

            return redirect()->route('enumerator.dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated, $invite) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'enumerator',
                'status' => 'active',
            ]);

            $invite->event->enumerators()->attach($user->id, ['invited_by' => $invite->created_by]);

            return $user;
        });

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()->route('enumerator.dashboard');
    }

    private function findInvite(string $token): ?EnumeratorInvite
    {
        return EnumeratorInvite::with(['event', 'creator'])
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('revoked_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();
    }
}
