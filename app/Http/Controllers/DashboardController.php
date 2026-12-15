<?php

namespace App\Http\Controllers;

use App\Exports\DashboardSummaryExport;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->query('year', now()->year);

        if ($year < 2000 || $year > now()->year + 1) {
            $year = now()->year;
        }

        return view('dashboard.index', (new DashboardService($request->user()))->data($year));
    }

    /**
     * Export rekap dashboard — Excel (Unduh) atau halaman cetak/PDF.
     * Filter rentang tanggal dari modal export.
     */
    public function export(Request $request)
    {
        $this->validateRange($request, true);

        $summary = $this->summaryFor($request);

        if (($request->input('export_format') ?? 'pdf') === 'pdf') {
            return response()->view('dashboard.print', $this->printContext($request, $summary));
        }

        return Excel::download(new DashboardSummaryExport($summary), 'rekap-dashboard-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak rekap dashboard (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $this->validateRange($request);

        return response()->view('dashboard.print', $this->printContext($request, $this->summaryFor($request)));
    }

    /**
     * @return Collection<int, array{label: string, total: int}>
     */
    private function summaryFor(Request $request)
    {
        return (new DashboardService($request->user()))->summary(
            $request->input('tanggal_awal') ?: null,
            $request->input('tanggal_akhir') ?: null,
        );
    }

    private function validateRange(Request $request, bool $withFormat = false): void
    {
        $rules = [
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ];

        if ($withFormat) {
            $rules['export_format'] = ['nullable', 'in:pdf,excel'];
        }

        $request->validate($rules);
    }

    /**
     * @param  Collection<int, array{label: string, total: int}>  $summary
     * @return array<string, mixed>
     */
    private function printContext(Request $request, $summary): array
    {
        $from = $request->input('tanggal_awal') ?: null;
        $to = $request->input('tanggal_akhir') ?: null;

        $period = match (true) {
            $from && $to => Carbon::parse($from)->translatedFormat('d F Y').' s/d '.Carbon::parse($to)->translatedFormat('d F Y'),
            (bool) $from => 'Sejak '.Carbon::parse($from)->translatedFormat('d F Y'),
            (bool) $to => 'Sampai '.Carbon::parse($to)->translatedFormat('d F Y'),
            default => 'Semua Data',
        };

        return [
            'summary' => $summary,
            'periodLabel' => $period,
            'printedBy' => $request->user()?->name,
            'printedAt' => now(),
        ];
    }
}
