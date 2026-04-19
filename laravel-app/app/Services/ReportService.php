<?php

namespace App\Services;

use App\Models\PortDataset;
use App\Models\PredictionResult;
use Illuminate\Support\Collection;

class ReportService
{
    public function availableYears(): Collection
    {
        $years = PortDataset::query()
            ->pluck('period_year')
            ->merge(PredictionResult::query()->pluck('prediction_year'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        if ($years->isEmpty()) {
            return collect([(int) now()->year]);
        }

        return $years;
    }

    public function defaultYear(): int
    {
        return (int) $this->availableYears()->first();
    }

    public function annualOperationsReport(int $year): array
    {
        $datasets = PortDataset::query()
            ->where('period_year', $year)
            ->orderBy('period_month')
            ->get()
            ->keyBy('period_month');

        $rows = collect(range(1, 12))->map(function (int $month) use ($datasets) {
            /** @var PortDataset|null $dataset */
            $dataset = $datasets->get($month);

            return [
                'month_number' => $month,
                'month_name' => $this->monthName($month),
                'vessel_count' => $dataset?->vessel_count ?? 0,
                'weather_index' => $dataset?->weather_index,
                'weather_label' => $dataset ? (PortDataset::weatherOptions()[$dataset->weather_index] ?? $dataset->weather_index) : '-',
                'loading_total' => (float) ($dataset?->loading_total ?? 0),
                'unloading_total' => (float) ($dataset?->unloading_total ?? 0),
                'dataset_role' => $dataset?->datasetRoleLabel() ?? '-',
                'notes' => $dataset?->notes,
                'available' => $dataset !== null,
            ];
        });

        return [
            'type' => 'annual-operations',
            'title' => 'Laporan Tahunan Proses Bongkar dan Muat',
            'subtitle' => 'Rekap data aktual operasional pelabuhan per bulan',
            'year' => $year,
            'rows' => $rows,
            'totals' => [
                'filled_months' => $rows->where('available', true)->count(),
                'vessel_count' => (int) $rows->sum('vessel_count'),
                'loading_total' => round((float) $rows->sum('loading_total'), 2),
                'unloading_total' => round((float) $rows->sum('unloading_total'), 2),
            ],
            'generated_at' => now(),
        ];
    }

    public function predictionReport(int $year): array
    {
        $forecasts = PredictionResult::query()
            ->with('creator')
            ->where('prediction_year', $year)
            ->orderBy('prediction_month')
            ->get();

        $rows = $forecasts->map(function (PredictionResult $forecast) {
            return [
                'period_label' => $forecast->periodLabel(),
                'month_name' => $this->monthName($forecast->prediction_month),
                'vessel_count' => $forecast->vessel_count,
                'weather_index' => $forecast->weather_index,
                'weather_label' => PortDataset::weatherOptions()[$forecast->weather_index] ?? $forecast->weather_index,
                'predicted_loading_total' => (float) $forecast->predicted_loading_total,
                'predicted_unloading_total' => (float) $forecast->predicted_unloading_total,
                'training_sample_size' => $forecast->training_sample_size,
                'notes' => $forecast->notes,
                'created_by' => $forecast->creator?->name ?? $forecast->creator?->username ?? '-',
                'created_at' => $forecast->created_at?->format('d/m/Y H:i'),
            ];
        });

        return [
            'type' => 'prediction-results',
            'title' => 'Laporan Hasil Prediksi',
            'subtitle' => 'Rekap hasil prediksi bongkar dan muat yang telah dihasilkan sistem',
            'year' => $year,
            'rows' => $rows,
            'totals' => [
                'prediction_count' => $rows->count(),
                'predicted_loading_total' => round((float) $rows->sum('predicted_loading_total'), 2),
                'predicted_unloading_total' => round((float) $rows->sum('predicted_unloading_total'), 2),
            ],
            'generated_at' => now(),
        ];
    }

    public function getReport(string $type, int $year): array
    {
        return match ($type) {
            'annual-operations' => $this->annualOperationsReport($year),
            'prediction-results' => $this->predictionReport($year),
            default => throw new \InvalidArgumentException('Jenis laporan tidak dikenal.'),
        };
    }

    private function monthName(int $month): string
    {
        return match ($month) {
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
            default => 'Tidak diketahui',
        };
    }
}
