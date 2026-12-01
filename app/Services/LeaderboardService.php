<?php

namespace App\Services;

use App\Models\Child;
use App\Models\PointTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeaderboardService
{
    /**
     * Mengambil papan peringkat berdasarkan periode ('all', 'weekly', 'monthly') dan opsional kelas.
     */
    public function getLeaderboard(string $period = 'all', ?int $classId = null, int $limit = 20): Collection
    {
        if ($period === 'all') {
            return Child::query()
                ->with('schoolClass')
                ->where('status', 'active')
                ->when($classId, fn ($q) => $q->where('class_id', $classId))
                ->orderByDesc('total_points')
                ->orderByDesc('total_stars')
                ->limit($limit)
                ->get()
                ->map(fn (Child $child, int $index) => [
                    'rank' => $index + 1,
                    'child_id' => $child->id,
                    'nickname' => $child->nickname,
                    'avatar' => $child->avatar,
                    'class_name' => $child->schoolClass?->name ?? '-',
                    'level' => $child->level,
                    'stars' => $child->total_stars,
                    'points' => $child->total_points,
                ]);
        }

        $startDate = $period === 'weekly'
            ? now()->startOfWeek()
            : now()->startOfMonth();

        return PointTransaction::query()
            ->select('child_id', DB::raw('SUM(points) as period_points'))
            ->where('created_at', '>=', $startDate)
            ->whereHas('child', function ($q) use ($classId) {
                $q->where('status', 'active')
                    ->when($classId, fn ($cq) => $cq->where('class_id', $classId));
            })
            ->with(['child.schoolClass'])
            ->groupBy('child_id')
            ->orderByDesc('period_points')
            ->limit($limit)
            ->get()
            ->map(fn ($row, int $index) => [
                'rank' => $index + 1,
                'child_id' => $row->child_id,
                'nickname' => $row->child->nickname,
                'avatar' => $row->child->avatar,
                'class_name' => $row->child->schoolClass?->name ?? '-',
                'level' => $row->child->level,
                'stars' => $row->child->total_stars,
                'points' => (int) $row->period_points,
            ]);
    }
}
