<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Services\LeaderboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private LeaderboardService $leaderboardService)
    {
    }

    public function results(Request $request): View
    {
        $games = Game::orderBy('title')->get();
        $classes = SchoolClass::orderBy('name')->get();

        $sessions = GameSession::with(['child.schoolClass', 'game'])
            ->where('status', 'completed')
            ->when($request->game_id, fn ($q, $id) => $q->where('game_id', $id))
            ->when($request->class_id, fn ($q, $id) => $q->whereHas('child', fn ($cq) => $cq->where('class_id', $id)))
            ->latest('completed_at')
            ->paginate(25);

        return view('admin.results.index', compact('sessions', 'games', 'classes'));
    }

    public function leaderboard(Request $request): View
    {
        $classes = SchoolClass::where('status', 'active')->get();
        $classId = $request->integer('class_id') ?: null;
        $period = in_array($request->period, ['all', 'weekly', 'monthly'], true)
            ? $request->period
            : 'all';

        $leaderboard = $this->leaderboardService->getLeaderboard($period, $classId, 50);

        return view('admin.leaderboard.index', compact('leaderboard', 'classes', 'classId', 'period'));
    }

    public function reports(): View
    {
        $byGame = Game::withCount(['sessions as completed_count' => fn ($q) => $q->where('status', 'completed')])
            ->withAvg(['sessions as avg_score' => fn ($q) => $q->where('status', 'completed')], 'score')
            ->get();

        $byClass = SchoolClass::withCount('children')
            ->withSum('children', 'total_points')
            ->get();

        return view('admin.reports.index', compact('byGame', 'byClass'));
    }

    public function exportCsv(): StreamedResponse
    {
        $sessions = GameSession::with(['child.schoolClass', 'game'])
            ->where('status', 'completed')
            ->latest('completed_at')
            ->get();

        return response()->streamDownload(function () use ($sessions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Kode Peserta', 'Nama Panggilan', 'Kelas', 'Permainan', 'Benar', 'Salah', 'Skor']);

            foreach ($sessions as $s) {
                fputcsv($handle, [
                    $s->completed_at?->format('Y-m-d H:i'),
                    $s->child?->participant_code,
                    $s->child?->nickname,
                    $s->child?->schoolClass?->name ?? '-',
                    $s->game?->title,
                    $s->correct_answers,
                    $s->wrong_answers,
                    $s->score,
                ]);
            }

            fclose($handle);
        }, 'laporan-hasil-permainan-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function settings(): View
    {
        $settings = Setting::pluck('setting_value', 'setting_key');

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:150'],
            'church_name' => ['required', 'string', 'max:150'],
            'welcome_message' => ['nullable', 'string', 'max:500'],
            'points_per_correct' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, (string) $value);
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
