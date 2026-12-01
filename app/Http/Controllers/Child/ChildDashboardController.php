<?php

namespace App\Http\Controllers\Child;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameCategory;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChildDashboardController extends Controller
{
    public function __construct(private LeaderboardService $leaderboardService)
    {
    }

    public function home(): View
    {
        $child = Auth::user()->child()->with('schoolClass')->firstOrFail();

        $latestGames = Game::with('category')
            ->where('status', 'active')
            ->has('activeQuestions')
            ->withCount('activeQuestions')
            ->latest()
            ->limit(6)
            ->get();

        $topLeaderboard = $this->leaderboardService->getLeaderboard('weekly', null, 5);

        $recentSessions = $child->gameSessions()
            ->with('game')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->limit(5)
            ->get();

        return view('child.home', compact('child', 'latestGames', 'topLeaderboard', 'recentSessions'));
    }

    public function games(Request $request): View
    {
        $child = Auth::user()->child;
        $categories = GameCategory::where('status', 'active')->get();

        $games = Game::with('category')
            ->where('status', 'active')
            ->has('activeQuestions')
            ->withCount('activeQuestions')
            ->when($request->category, fn ($q, $cat) => $q->where('category_id', $cat))
            ->when($request->type, fn ($q, $type) => $q->where('game_type', $type))
            ->orderBy('id')
            ->get();

        return view('child.games', compact('child', 'categories', 'games'));
    }

    public function leaderboard(Request $request): View
    {
        $child = Auth::user()->child;
        $period = in_array($request->period, ['all', 'weekly', 'monthly'], true)
            ? $request->period
            : 'weekly';

        $leaderboard = $this->leaderboardService->getLeaderboard($period, null, 20);

        return view('child.leaderboard', compact('child', 'period', 'leaderboard'));
    }

    public function progress(): View
    {
        $child = Auth::user()->child()->with('schoolClass')->firstOrFail();

        $sessions = $child->gameSessions()
            ->with('game')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->paginate(12);

        $transactions = $child->pointTransactions()
            ->latest()
            ->limit(15)
            ->get();

        return view('child.progress', compact('child', 'sessions', 'transactions'));
    }
}
