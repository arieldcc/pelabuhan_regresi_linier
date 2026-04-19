<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\PredictionResult;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PimpinanPanelController extends Controller
{
    public function dashboard(ReportService $reportService)
    {
        $year = $reportService->defaultYear();
        $annualReport = $reportService->annualOperationsReport($year);
        $predictionReport = $reportService->predictionReport($year);

        return view('panel.dashboard', [
            'pageTitle' => 'Dashboard Pimpinan',
            'pageDescription' => 'Ringkasan informasi utama yang mendukung pembacaan laporan operasional dan hasil prediksi pelabuhan.',
            'stats' => [
                ['label' => 'Tahun Laporan', 'value' => $year, 'icon' => 'calendar3'],
                ['label' => 'Total Muat', 'value' => number_format($annualReport['totals']['loading_total'], 0, ',', '.'), 'icon' => 'box-seam'],
                ['label' => 'Total Bongkar', 'value' => number_format($annualReport['totals']['unloading_total'], 0, ',', '.'), 'icon' => 'boxes'],
                ['label' => 'Jumlah Prediksi', 'value' => $predictionReport['totals']['prediction_count'], 'icon' => 'graph-up-arrow'],
            ],
            'latestPredictions' => PredictionResult::latest()->take(5)->get(),
        ]);
    }

    public function summaryReport(Request $request, ReportService $reportService)
    {
        $years = $reportService->availableYears();
        $selectedYear = $request->integer('year', (int) $years->first());

        return view('panel.pimpinan.summary-report', [
            'pageTitle' => 'Laporan Tahunan Operasional',
            'pageDescription' => 'Laporan tahunan proses bongkar dan muat dalam bentuk tabel terstruktur untuk kebutuhan pembacaan, pencetakan, dan arsip digital.',
            'selectedYear' => $selectedYear,
            'availableYears' => $years,
            'annualReport' => $reportService->annualOperationsReport($selectedYear),
        ]);
    }

    public function predictionReport(Request $request, ReportService $reportService)
    {
        $years = $reportService->availableYears();
        $selectedYear = $request->integer('year', (int) $years->first());

        return view('panel.pimpinan.prediction-report', [
            'pageTitle' => 'Laporan Hasil Prediksi',
            'pageDescription' => 'Laporan hasil prediksi bongkar dan muat yang disajikan secara ringkas dan terdokumentasi.',
            'selectedYear' => $selectedYear,
            'availableYears' => $years,
            'predictionReport' => $reportService->predictionReport($selectedYear),
        ]);
    }

    public function printSummaryReport(Request $request, ReportService $reportService)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->annualOperationsReport($year);

        return view('reports.document', [
            'report' => $report,
            'mode' => 'print',
            'backUrl' => route('pimpinan.summary-report', ['year' => $year]),
        ]);
    }

    public function exportSummaryReportPdf(Request $request, ReportService $reportService)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->annualOperationsReport($year);

        $pdf = Pdf::loadView('reports.document', [
            'report' => $report,
            'mode' => 'pdf',
            'backUrl' => null,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(Str::slug($report['title'].'-'.$year).'.pdf');
    }

    public function printPredictionReport(Request $request, ReportService $reportService)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->predictionReport($year);

        return view('reports.document', [
            'report' => $report,
            'mode' => 'print',
            'backUrl' => route('pimpinan.prediction-report', ['year' => $year]),
        ]);
    }

    public function exportPredictionReportPdf(Request $request, ReportService $reportService)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->predictionReport($year);

        $pdf = Pdf::loadView('reports.document', [
            'report' => $report,
            'mode' => 'pdf',
            'backUrl' => null,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(Str::slug($report['title'].'-'.$year).'.pdf');
    }
}
