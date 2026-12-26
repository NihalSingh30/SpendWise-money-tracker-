<?php

namespace App\Http\Controllers;

use App\Services\SpendingReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    private const PERIODS = ['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan'];

    public function index(Request $request)
    {
        $month = $this->month($request->query('month'));
        $report = new SpendingReport($request->user(), $month);

        $periods = self::PERIODS;
        $period = is_string($request->query('period')) && isset($periods[$request->query('period')]) ? $request->query('period') : 'day';
        $points = match ($period) {
            'day' => $report->days(),
            'week' => $report->weeks(),
            'month' => $report->months(),
        };

        return view('analytics', compact('month', 'report', 'periods', 'period', 'points'));
    }

    // Isi alamat seperti ?month=2026-12. Yang tidak valid atau belum terjadi diganti bulan ini.
    private function month(mixed $value): CarbonImmutable
    {
        $current = CarbonImmutable::today()->startOfMonth();

        if (! is_string($value) || ! preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $value)) {
            return $current;
        }

        return CarbonImmutable::parse("{$value}-01")->min($current);
    }
}
