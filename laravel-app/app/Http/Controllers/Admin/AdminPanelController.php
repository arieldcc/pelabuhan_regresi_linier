<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortDataset;
use App\Models\PredictionResult;
use App\Models\User;
use App\Services\MultipleLinearRegressionService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPanelController extends Controller
{
    public function __construct(private readonly MultipleLinearRegressionService $regressionService)
    {
    }

    public function dashboard()
    {
        $datasetCount = PortDataset::count();
        $trainingCount = PortDataset::training()->count();
        $evaluationCount = PortDataset::evaluation()->count();
        $forecastCount = PredictionResult::count();

        return view('panel.dashboard', [
            'pageTitle' => 'Dashboard Admin',
            'pageDescription' => 'Ringkasan pengelolaan data aktual, pembentukan model, evaluasi akurasi, dan hasil prediksi dalam satu antarmuka administratif.',
            'stats' => [
                ['label' => 'Total Pengguna', 'value' => User::count(), 'icon' => 'people'],
                ['label' => 'Dataset Aktual', 'value' => $datasetCount, 'icon' => 'database-fill'],
                ['label' => 'Data Training', 'value' => $trainingCount, 'icon' => 'diagram-3-fill'],
                ['label' => 'Data Evaluasi', 'value' => $evaluationCount, 'icon' => 'clipboard2-data-fill'],
                ['label' => 'Hasil Prediksi', 'value' => $forecastCount, 'icon' => 'graph-up-arrow'],
            ],
            'latestPredictions' => PredictionResult::latest()->take(5)->get(),
        ]);
    }

    public function users()
    {
        return view('panel.admin.users', [
            'pageTitle' => 'Manajemen Pengguna',
            'users' => User::latest()->get(),
        ]);
    }

    public function dataset(Request $request)
    {
        $editingDataset = null;

        if ($request->filled('edit')) {
            $editingDataset = PortDataset::findOrFail($request->integer('edit'));
        }

        return view('panel.admin.dataset', [
            'pageTitle' => 'Data Dataset Pelabuhan',
            'pageDescription' => 'Kumpulan data aktual historis yang menjadi dasar pembentukan model dan pengujian akurasi prediksi.',
            'datasets' => PortDataset::orderByDesc('period_year')->orderByDesc('period_month')->get(),
            'editingDataset' => $editingDataset,
            'weatherOptions' => PortDataset::weatherOptions(),
            'datasetRoleOptions' => PortDataset::datasetRoleOptions(),
        ]);
    }

    public function storeDataset(Request $request)
    {
        $validated = $this->validateDataset($request);

        PortDataset::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.dataset')->with('success', 'Dataset aktual pelabuhan berhasil ditambahkan.');
    }

    public function updateDataset(Request $request, PortDataset $dataset)
    {
        $validated = $this->validateDataset($request, $dataset->id);

        $dataset->update($validated);

        return redirect()->route('admin.dataset')->with('success', 'Dataset aktual pelabuhan berhasil diperbarui.');
    }

    public function destroyDataset(PortDataset $dataset)
    {
        $dataset->delete();

        return redirect()->route('admin.dataset')->with('success', 'Dataset aktual pelabuhan berhasil dihapus.');
    }

    public function training()
    {
        $datasets = PortDataset::orderBy('period_year')->orderBy('period_month')->get();

        return view('panel.admin.training', [
            'pageTitle' => 'Pembagian Data Model',
            'pageDescription' => 'Pengelompokan data historis ke dalam data training dan data evaluasi untuk pembentukan model serta pengujian akurasi.',
            'datasets' => $datasets,
            'trainingCount' => $datasets->where('dataset_role', PortDataset::ROLE_TRAINING)->count(),
            'evaluationCount' => $datasets->where('dataset_role', PortDataset::ROLE_EVALUATION)->count(),
            'datasetRoleOptions' => PortDataset::datasetRoleOptions(),
        ]);
    }

    public function updateTraining(Request $request)
    {
        $roles = collect($request->input('dataset_roles', []))
            ->map(fn ($role) => in_array($role, array_keys(PortDataset::datasetRoleOptions()), true) ? $role : null);

        $trainingCount = $roles->filter(fn ($role) => $role === PortDataset::ROLE_TRAINING)->count();
        $evaluationCount = $roles->filter(fn ($role) => $role === PortDataset::ROLE_EVALUATION)->count();

        if ($trainingCount < 3) {
            return back()->withErrors([
                'dataset_roles' => 'Minimal 3 dataset harus ditetapkan sebagai data training.',
            ]);
        }

        if ($evaluationCount < 1) {
            return back()->withErrors([
                'dataset_roles' => 'Minimal 1 dataset harus ditetapkan sebagai data evaluasi untuk perhitungan MAPE.',
            ]);
        }

        foreach ($roles as $datasetId => $role) {
            if ($role === null) {
                continue;
            }

            PortDataset::whereKey((int) $datasetId)->update(['dataset_role' => $role]);
        }

        return redirect()->route('admin.training')->with('success', 'Pembagian data training dan evaluasi berhasil diperbarui.');
    }

    public function prediction()
    {
        [$loadingModel, $unloadingModel, $trainingDatasets, $evaluationDatasets, $evaluationReport, $modelError] = $this->buildAnalysisBundle();

        return view('panel.admin.prediction', [
            'pageTitle' => 'Prediksi Masa Depan',
            'pageDescription' => 'Penyajian model regresi, evaluasi MAPE, dan perhitungan prediksi untuk periode yang belum terealisasi.',
            'weatherOptions' => PortDataset::weatherOptions(),
            'trainingDatasets' => $trainingDatasets,
            'evaluationDatasets' => $evaluationDatasets,
            'loadingModel' => $loadingModel,
            'unloadingModel' => $unloadingModel,
            'evaluationReport' => $evaluationReport,
            'modelError' => $modelError,
            'datasetCount' => PortDataset::count(),
        ]);
    }

    public function storePrediction(Request $request)
    {
        [$loadingModel, $unloadingModel, $trainingDatasets, $evaluationDatasets, $evaluationReport, $modelError] = $this->buildAnalysisBundle();

        if ($modelError) {
            return back()->withErrors(['prediction' => $modelError])->withInput();
        }

        $validated = $request->validate([
            'prediction_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'prediction_month' => ['required', 'integer', 'between:1,12'],
            'vessel_count' => ['required', 'integer', 'min:0'],
            'weather_index' => ['required', 'integer', Rule::in(array_keys(PortDataset::weatherOptions()))],
            'notes' => ['nullable', 'string'],
        ]);

        $loadingDetail = $this->regressionService->buildPredictionDetail(
            $loadingModel,
            (float) $validated['vessel_count'],
            (float) $validated['weather_index'],
            null,
        );

        $unloadingDetail = $this->regressionService->buildPredictionDetail(
            $unloadingModel,
            (float) $validated['vessel_count'],
            (float) $validated['weather_index'],
            null,
        );

        PredictionResult::create([
            ...$validated,
            'predicted_loading_total' => round(max(0, (float) $loadingDetail['predicted']), 2),
            'predicted_unloading_total' => round(max(0, (float) $unloadingDetail['predicted']), 2),
            'training_sample_size' => $trainingDatasets->count(),
            'loading_model' => array_merge($loadingModel, ['prediction_detail' => $loadingDetail]),
            'unloading_model' => array_merge($unloadingModel, ['prediction_detail' => $unloadingDetail]),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.prediction-results')->with('success', 'Hasil prediksi telah diproses dan disimpan ke dalam basis data.');
    }

    public function predictionResults()
    {
        [$loadingModel, $unloadingModel, $trainingDatasets, $evaluationDatasets, $evaluationReport, $modelError] = $this->buildAnalysisBundle();
        $forecasts = PredictionResult::latest()->get();

        return view('panel.admin.prediction-results', [
            'pageTitle' => 'Hasil Prediksi dan Evaluasi',
            'pageDescription' => 'Pemisahan hasil evaluasi model berbasis data historis dan hasil prediksi untuk periode mendatang.',
            'forecasts' => $forecasts,
            'evaluationReport' => $evaluationReport,
            'modelError' => $modelError,
        ]);
    }

    public function reports(Request $request, ReportService $reportService)
    {
        $years = $reportService->availableYears();
        $selectedYear = $request->integer('year', (int) $years->first());
        $annualReport = $reportService->annualOperationsReport($selectedYear);
        $predictionReport = $reportService->predictionReport($selectedYear);

        return view('panel.admin.reports', [
            'pageTitle' => 'Laporan Sistem',
            'pageDescription' => 'Penyusunan laporan tahunan operasional dan laporan hasil prediksi dalam format yang terstruktur untuk kebutuhan dokumentasi.',
            'selectedYear' => $selectedYear,
            'availableYears' => $years,
            'annualReport' => $annualReport,
            'predictionReport' => $predictionReport,
        ]);
    }

    public function printReport(Request $request, ReportService $reportService, string $type)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->getReport($type, $year);

        return view('reports.document', [
            'report' => $report,
            'mode' => 'print',
            'backUrl' => route('admin.reports', ['year' => $year]),
        ]);
    }

    public function exportReportPdf(Request $request, ReportService $reportService, string $type)
    {
        $year = $request->integer('year', $reportService->defaultYear());
        $report = $reportService->getReport($type, $year);

        $pdf = Pdf::loadView('reports.document', [
            'report' => $report,
            'mode' => 'pdf',
            'backUrl' => null,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(Str::slug($report['title'].'-'.$year).'.pdf');
    }

    private function validateDataset(Request $request, ?int $datasetId = null): array
    {
        return $request->validate([
            'period_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'period_month' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('port_datasets')
                    ->where(fn ($query) => $query->where('period_year', $request->period_year))
                    ->ignore($datasetId),
            ],
            'vessel_count' => ['required', 'integer', 'min:0'],
            'weather_index' => ['required', 'integer', Rule::in(array_keys(PortDataset::weatherOptions()))],
            'loading_total' => ['required', 'numeric', 'min:0'],
            'unloading_total' => ['required', 'numeric', 'min:0'],
            'dataset_role' => ['required', Rule::in(array_keys(PortDataset::datasetRoleOptions()))],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function buildAnalysisBundle(): array
    {
        $trainingDatasets = PortDataset::training()
            ->orderBy('period_year')
            ->orderBy('period_month')
            ->get();

        $evaluationDatasets = PortDataset::evaluation()
            ->orderBy('period_year')
            ->orderBy('period_month')
            ->get();

        if ($trainingDatasets->count() < 3) {
            return [null, null, $trainingDatasets, $evaluationDatasets, null, 'Data training belum cukup. Minimal dibutuhkan 3 dataset training.'];
        }

        if ($evaluationDatasets->isEmpty()) {
            return [null, null, $trainingDatasets, $evaluationDatasets, null, 'Data evaluasi belum tersedia. Minimal pilih 1 dataset evaluasi untuk menghitung MAPE.'];
        }

        $rows = $trainingDatasets->map(fn (PortDataset $dataset) => [
            'period_label' => $dataset->periodLabel(),
            'vessel_count' => (float) $dataset->vessel_count,
            'weather_index' => (float) $dataset->weather_index,
            'loading_total' => (float) $dataset->loading_total,
            'unloading_total' => (float) $dataset->unloading_total,
        ]);

        try {
            $loadingModel = $this->regressionService->fit($rows, 'loading_total');
            $unloadingModel = $this->regressionService->fit($rows, 'unloading_total');
        } catch (\Throwable $exception) {
            return [null, null, $trainingDatasets, $evaluationDatasets, null, $exception->getMessage()];
        }

        $evaluationRows = $evaluationDatasets->map(function (PortDataset $dataset) use ($loadingModel, $unloadingModel) {
            $loadingDetail = $this->regressionService->buildPredictionDetail(
                $loadingModel,
                (float) $dataset->vessel_count,
                (float) $dataset->weather_index,
                (float) $dataset->loading_total,
            );

            $unloadingDetail = $this->regressionService->buildPredictionDetail(
                $unloadingModel,
                (float) $dataset->vessel_count,
                (float) $dataset->weather_index,
                (float) $dataset->unloading_total,
            );

            return [
                'period_label' => $dataset->periodLabel(),
                'vessel_count' => $dataset->vessel_count,
                'weather_index' => $dataset->weather_index,
                'actual_loading_total' => (float) $dataset->loading_total,
                'actual_unloading_total' => (float) $dataset->unloading_total,
                'loading_detail' => $loadingDetail,
                'unloading_detail' => $unloadingDetail,
            ];
        });

        $evaluationReport = [
            'row_count' => $evaluationRows->count(),
            'rows' => $evaluationRows->all(),
            'average_loading_mape' => round((float) $evaluationRows->avg(fn (array $row) => $row['loading_detail']['mape']), 2),
            'average_unloading_mape' => round((float) $evaluationRows->avg(fn (array $row) => $row['unloading_detail']['mape']), 2),
        ];

        return [$loadingModel, $unloadingModel, $trainingDatasets, $evaluationDatasets, $evaluationReport, null];
    }
}
