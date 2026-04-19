<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PredictionResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_year',
        'prediction_month',
        'vessel_count',
        'weather_index',
        'predicted_loading_total',
        'predicted_unloading_total',
        'training_sample_size',
        'loading_model',
        'unloading_model',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'predicted_loading_total' => 'decimal:2',
            'predicted_unloading_total' => 'decimal:2',
            'loading_model' => 'array',
            'unloading_model' => 'array',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function periodLabel(): string
    {
        return sprintf('%s %s', match ($this->prediction_month) {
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
        }, $this->prediction_year);
    }
}
