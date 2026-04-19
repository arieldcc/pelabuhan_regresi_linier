<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortDataset extends Model
{
    use HasFactory;

    public const ROLE_TRAINING = 'training';

    public const ROLE_EVALUATION = 'evaluation';

    protected $fillable = [
        'period_year',
        'period_month',
        'vessel_count',
        'weather_index',
        'loading_total',
        'unloading_total',
        'dataset_role',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'loading_total' => 'decimal:2',
            'unloading_total' => 'decimal:2',
        ];
    }

    public function scopeTraining(Builder $query): Builder
    {
        return $query->where('dataset_role', self::ROLE_TRAINING);
    }

    public function scopeEvaluation(Builder $query): Builder
    {
        return $query->where('dataset_role', self::ROLE_EVALUATION);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function periodLabel(): string
    {
        return sprintf('%s %s', $this->monthName(), $this->period_year);
    }

    public function monthName(): string
    {
        return match ($this->period_month) {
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

    public static function weatherOptions(): array
    {
        return [
            1 => '1 - Sangat Buruk',
            2 => '2 - Buruk',
            3 => '3 - Sedang',
            4 => '4 - Baik',
            5 => '5 - Sangat Baik',
        ];
    }

    public static function datasetRoleOptions(): array
    {
        return [
            self::ROLE_TRAINING => 'Training',
            self::ROLE_EVALUATION => 'Evaluasi',
        ];
    }

    public function datasetRoleLabel(): string
    {
        return self::datasetRoleOptions()[$this->dataset_role] ?? ucfirst($this->dataset_role);
    }
}
