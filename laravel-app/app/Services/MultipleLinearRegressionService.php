<?php

namespace App\Services;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use RuntimeException;

class MultipleLinearRegressionService
{
    public function fit(Collection $rows, string $targetKey): array
    {
        if ($rows->count() < 3) {
            throw new InvalidArgumentException('Minimal dibutuhkan 3 data training untuk membentuk model regresi linier berganda.');
        }

        $n = $rows->count();
        $sumX1 = $rows->sum('vessel_count');
        $sumX2 = $rows->sum('weather_index');
        $sumY = $rows->sum($targetKey);
        $sumX1Square = $rows->sum(fn ($row) => $row['vessel_count'] ** 2);
        $sumX2Square = $rows->sum(fn ($row) => $row['weather_index'] ** 2);
        $sumX1X2 = $rows->sum(fn ($row) => $row['vessel_count'] * $row['weather_index']);
        $sumX1Y = $rows->sum(fn ($row) => $row['vessel_count'] * $row[$targetKey]);
        $sumX2Y = $rows->sum(fn ($row) => $row['weather_index'] * $row[$targetKey]);

        $matrix = [
            [(float) $n, (float) $sumX1, (float) $sumX2],
            [(float) $sumX1, (float) $sumX1Square, (float) $sumX1X2],
            [(float) $sumX2, (float) $sumX1X2, (float) $sumX2Square],
        ];

        $vector = [(float) $sumY, (float) $sumX1Y, (float) $sumX2Y];

        $coefficients = $this->solveLinearSystem($matrix, $vector);

        $predictions = $rows->map(function ($row) use ($coefficients, $targetKey) {
            $predicted = $this->predict(
                (float) $coefficients[0],
                (float) $coefficients[1],
                (float) $coefficients[2],
                (float) $row['vessel_count'],
                (float) $row['weather_index'],
            );

            return [
                'period_label' => $row['period_label'] ?? '-',
                'x1' => (float) $row['vessel_count'],
                'x2' => (float) $row['weather_index'],
                'actual' => (float) $row[$targetKey],
                'predicted' => $predicted,
                'x1_square' => (float) $row['vessel_count'] ** 2,
                'x2_square' => (float) $row['weather_index'] ** 2,
                'x1_x2' => (float) $row['vessel_count'] * (float) $row['weather_index'],
                'x1_y' => (float) $row['vessel_count'] * (float) $row[$targetKey],
                'x2_y' => (float) $row['weather_index'] * (float) $row[$targetKey],
            ];
        })->map(function (array $row) {
            $row['absolute_percentage_error'] = $row['actual'] != 0.0
                ? round(abs(($row['actual'] - $row['predicted']) / $row['actual']) * 100, 2)
                : null;

            return $row;
        });

        $coefficientSummary = [
            'intercept' => round($coefficients[0], 6),
            'beta_vessel_count' => round($coefficients[1], 6),
            'beta_weather_index' => round($coefficients[2], 6),
        ];

        $targetLabel = $targetKey === 'loading_total' ? 'Muat' : 'Bongkar';

        return [
            ...$coefficientSummary,
            'target_key' => $targetKey,
            'target_label' => $targetLabel,
            'training_mape' => round($this->calculateMapeFromPairs($predictions), 2),
            'equation_text' => sprintf(
                'Y = %s + (%s × X1) + (%s × X2)',
                $coefficientSummary['intercept'],
                $coefficientSummary['beta_vessel_count'],
                $coefficientSummary['beta_weather_index'],
            ),
            'sums' => [
                'n' => $n,
                'sum_x1' => round($sumX1, 6),
                'sum_x2' => round($sumX2, 6),
                'sum_y' => round($sumY, 6),
                'sum_x1_square' => round($sumX1Square, 6),
                'sum_x2_square' => round($sumX2Square, 6),
                'sum_x1_x2' => round($sumX1X2, 6),
                'sum_x1_y' => round($sumX1Y, 6),
                'sum_x2_y' => round($sumX2Y, 6),
            ],
            'averages' => [
                'avg_x1' => round($sumX1 / $n, 6),
                'avg_x2' => round($sumX2 / $n, 6),
                'avg_y' => round($sumY / $n, 6),
            ],
            'normal_matrix' => $this->roundNested($matrix),
            'normal_vector' => $this->roundNested($vector),
            'normal_equations' => [
                sprintf('%s = %s(a) + %s(b1) + %s(b2)', round($sumY, 6), $n, round($sumX1, 6), round($sumX2, 6)),
                sprintf('%s = %s(a) + %s(b1) + %s(b2)', round($sumX1Y, 6), round($sumX1, 6), round($sumX1Square, 6), round($sumX1X2, 6)),
                sprintf('%s = %s(a) + %s(b1) + %s(b2)', round($sumX2Y, 6), round($sumX2, 6), round($sumX1X2, 6), round($sumX2Square, 6)),
            ],
            'training_rows' => $predictions->map(fn (array $row) => [
                'period_label' => $row['period_label'],
                'x1' => round($row['x1'], 6),
                'x2' => round($row['x2'], 6),
                'y' => round($row['actual'], 6),
                'x1_square' => round($row['x1_square'], 6),
                'x2_square' => round($row['x2_square'], 6),
                'x1_x2' => round($row['x1_x2'], 6),
                'x1_y' => round($row['x1_y'], 6),
                'x2_y' => round($row['x2_y'], 6),
                'predicted' => round($row['predicted'], 6),
                'absolute_percentage_error' => $row['absolute_percentage_error'],
            ])->all(),
        ];
    }

    public function predict(float $intercept, float $betaVesselCount, float $betaWeatherIndex, float $vesselCount, float $weatherIndex): float
    {
        return $intercept + ($betaVesselCount * $vesselCount) + ($betaWeatherIndex * $weatherIndex);
    }

    public function buildPredictionDetail(array $model, float $vesselCount, float $weatherIndex, ?float $actual = null): array
    {
        $componentIntercept = (float) $model['intercept'];
        $componentX1 = (float) $model['beta_vessel_count'] * $vesselCount;
        $componentX2 = (float) $model['beta_weather_index'] * $weatherIndex;
        $predicted = $this->predict(
            (float) $model['intercept'],
            (float) $model['beta_vessel_count'],
            (float) $model['beta_weather_index'],
            $vesselCount,
            $weatherIndex,
        );

        return [
            'input' => [
                'x1' => $vesselCount,
                'x2' => $weatherIndex,
            ],
            'substitution_text' => sprintf(
                'Y = %s + (%s × %s) + (%s × %s)',
                $model['intercept'],
                $model['beta_vessel_count'],
                $vesselCount,
                $model['beta_weather_index'],
                $weatherIndex,
            ),
            'component_intercept' => round($componentIntercept, 6),
            'component_x1' => round($componentX1, 6),
            'component_x2' => round($componentX2, 6),
            'predicted' => round($predicted, 6),
            'actual' => $actual,
            'mape' => $this->calculateMape($actual, $predicted),
            'mape_text' => $actual !== null && $actual != 0.0
                ? sprintf('|%s - %s| / %s × 100 = %s%%', round($actual, 6), round($predicted, 6), round($actual, 6), $this->calculateMape($actual, $predicted))
                : null,
        ];
    }

    public function calculateMape(?float $actual, float $predicted): ?float
    {
        if ($actual === null || $actual == 0.0) {
            return null;
        }

        return round(abs(($actual - $predicted) / $actual) * 100, 2);
    }

    private function calculateMapeFromPairs(Collection $pairs): float
    {
        $validPairs = $pairs->filter(fn (array $pair) => $pair['actual'] != 0.0);

        if ($validPairs->isEmpty()) {
            return 0.0;
        }

        return $validPairs
            ->avg(fn (array $pair) => abs(($pair['actual'] - $pair['predicted']) / $pair['actual']) * 100);
    }

    private function solveLinearSystem(array $matrix, array $vector): array
    {
        $size = count($vector);

        for ($pivot = 0; $pivot < $size; $pivot++) {
            $maxRow = $pivot;

            for ($row = $pivot + 1; $row < $size; $row++) {
                if (abs($matrix[$row][$pivot]) > abs($matrix[$maxRow][$pivot])) {
                    $maxRow = $row;
                }
            }

            if (abs($matrix[$maxRow][$pivot]) < 1e-12) {
                throw new RuntimeException('Model regresi tidak dapat dibentuk karena matriks data training singular. Variasikan data training yang dipilih.');
            }

            if ($maxRow !== $pivot) {
                [$matrix[$pivot], $matrix[$maxRow]] = [$matrix[$maxRow], $matrix[$pivot]];
                [$vector[$pivot], $vector[$maxRow]] = [$vector[$maxRow], $vector[$pivot]];
            }

            $pivotValue = $matrix[$pivot][$pivot];

            for ($column = $pivot; $column < $size; $column++) {
                $matrix[$pivot][$column] /= $pivotValue;
            }

            $vector[$pivot] /= $pivotValue;

            for ($row = 0; $row < $size; $row++) {
                if ($row === $pivot) {
                    continue;
                }

                $factor = $matrix[$row][$pivot];

                for ($column = $pivot; $column < $size; $column++) {
                    $matrix[$row][$column] -= $factor * $matrix[$pivot][$column];
                }

                $vector[$row] -= $factor * $vector[$pivot];
            }
        }

        return $vector;
    }

    private function roundNested(array $values): array
    {
        return array_map(function ($value) {
            if (is_array($value)) {
                return $this->roundNested($value);
            }

            return round((float) $value, 6);
        }, $values);
    }
}
