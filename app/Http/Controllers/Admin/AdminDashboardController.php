<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalChildren = Child::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalGames = Game::count();
        $totalQuestions = Question::count();
        $totalSessionsPlayed = GameSession::where('status', 'completed')->count();

        $topChildren = Child::with('schoolClass')
            ->where('status', 'active')
            ->orderByDesc('total_points')
            ->limit(5)
            ->get();

        $recentActivities = GameSession::with(['child', 'game'])
            ->where('status', 'completed')
            ->latest('completed_at')
            ->limit(8)
            ->get();

        // Data grafik aktivitas 7 hari terakhir dari database
        $startDate = now()->subDays(6)->startOfDay();
        $dailyCounts = GameSession::select(DB::raw('DATE(completed_at) as play_date'), DB::raw('COUNT(*) as total'))
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->groupBy('play_date')
            ->pluck('total', 'play_date');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d M');
            $chartValues[] = (int) ($dailyCounts[$key] ?? 0);
        }

        return view('admin.dashboard', compact(
            'totalChildren',
            'totalTeachers',
            'totalGames',
            'totalQuestions',
            'totalSessionsPlayed',
            'topChildren',
            'recentActivities',
            'chartLabels',
            'chartValues'
        ));
    }
}
