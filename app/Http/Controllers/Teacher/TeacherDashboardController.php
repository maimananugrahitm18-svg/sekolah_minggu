<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\SchoolClass;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherDashboardController extends Controller
{
    public function __construct(private LeaderboardService $leaderboardService)
    {
    }

    public function dashboard(): View
    {
        $totalChildren = Child::where('status', 'active')->count();
        $totalGames = Game::where('status', 'active')->count();
        $totalSessions = GameSession::where('status', 'completed')->count();
        $classes = SchoolClass::withCount('children')->where('status', 'active')->get();

        $recentSessions = GameSession::with(['child.schoolClass', 'game'])
            ->where('status', 'completed')
            ->latest('completed_at')
            ->limit(10)
            ->get();

        return view('teacher.dashboard', compact('totalChildren', 'totalGames', 'totalSessions', 'classes', 'recentSessions'));
    }

    public function children(Request $request): View
    {
        $classes = SchoolClass::where('status', 'active')->get();

        $children = Child::with(['schoolClass', 'user'])
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->search, function ($q, $s) {
                $q->where(function ($sub) use ($s) {
                    $sub->where('nickname', 'like', "%{$s}%")
                        ->orWhere('participant_code', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('total_points')
            ->paginate(20);

        return view('teacher.children', compact('children', 'classes'));
    }

    public function childProgress(Child $child): View
    {
        $child->load(['schoolClass', 'user']);

        $sessions = $child->gameSessions()
            ->with('game')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->paginate(15);

        return view('teacher.child-progress', compact('child', 'sessions'));
    }

    public function results(Request $request): View
    {
        $games = Game::orderBy('title')->get();

        $sessions = GameSession::with(['child.schoolClass', 'game'])
            ->where('status', 'completed')
            ->when($request->game_id, fn ($q, $id) => $q->where('game_id', $id))
            ->latest('completed_at')
            ->paginate(20);

        return view('teacher.results', compact('sessions', 'games'));
    }

    public function leaderboard(Request $request): View
    {
        $classes = SchoolClass::where('status', 'active')->get();
        $classId = $request->integer('class_id') ?: null;
        $period = in_array($request->period, ['all', 'weekly', 'monthly'], true)
            ? $request->period
            : 'weekly';

        $leaderboard = $this->leaderboardService->getLeaderboard($period, $classId, 30);

        return view('teacher.leaderboard', compact('leaderboard', 'classes', 'classId', 'period'));
    }
}
