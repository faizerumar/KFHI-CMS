<?php

namespace App\Http\Controllers\ChildOfficer;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\FollowUp;

class DashboardController extends Controller
{
    public function index()
    {
        $totalChildren = Child::count();
        $activeChildren = Child::where('status', 'active')->count();
        $inactiveChildren = Child::where('status', 'inactive')->count();
        $childFollowUps = FollowUp::query()->where(function ($query) {
            $query->where('target_type', Child::class)
                ->orWhere(function ($query) {
                    $query->whereNull('target_type')->whereNotNull('child_id');
                });
        });
        $followUps = (clone $childFollowUps)->count();
        $overdueFollowUps = (clone $childFollowUps)->where('status', '!=', 'completed')
            ->whereNotNull('next_follow_up_date')->whereDate('next_follow_up_date', '<', today())->count();
        $upcomingFollowUps = (clone $childFollowUps)->where('status', '!=', 'completed')
            ->whereDate('next_follow_up_date', '>=', today())->count();
        $recentChildren = Child::latest()
            ->take(5)
            ->get();
        $greeting = match (true) {
            now()->hour < 12 => 'Good morning',
            now()->hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        return view('child_officer.dashboard', compact(
            'totalChildren',
            'activeChildren',
            'inactiveChildren',
            'followUps',
            'overdueFollowUps',
            'upcomingFollowUps',
            'recentChildren',
            'greeting'
        ));
    }
}
