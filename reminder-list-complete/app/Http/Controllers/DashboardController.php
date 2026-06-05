<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reminder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers     = User::count();
        $totalReminders = Reminder::count();
        $myReminders    = Reminder::where('user_id', Auth::id())->count();
        $pendingCount   = Reminder::where('user_id', Auth::id())->where('status', 'Pending')->count();
        $doneCount      = Reminder::where('user_id', Auth::id())->where('status', 'Done')->count();
        $overdueCount   = Reminder::where('user_id', Auth::id())->where('status', 'Overdue')->count();

        // Reminders by priority for current user
        $highPriority   = Reminder::where('user_id', Auth::id())->where('priority', 'High')->count();
        $mediumPriority = Reminder::where('user_id', Auth::id())->where('priority', 'Medium')->count();
        $lowPriority    = Reminder::where('user_id', Auth::id())->where('priority', 'Low')->count();

        // Monthly reminders (last 6 months)
        $monthlyData = [];
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabels[] = $date->format('M Y');
            $monthlyData[] = Reminder::where('user_id', Auth::id())
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        // Upcoming reminders
        $upcomingReminders = Reminder::where('user_id', Auth::id())
            ->where('status', 'Pending')
            ->where('remind_at', '>=', now())
            ->orderBy('remind_at')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalUsers', 'totalReminders', 'myReminders',
            'pendingCount', 'doneCount', 'overdueCount',
            'highPriority', 'mediumPriority', 'lowPriority',
            'monthlyData', 'monthLabels', 'upcomingReminders'
        ));
    }
}
