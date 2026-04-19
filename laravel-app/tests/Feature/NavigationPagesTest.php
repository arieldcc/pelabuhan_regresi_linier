<?php

namespace Tests\Feature;

use App\Models\PredictionResult;
use App\Models\PortDataset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_auth_pages_are_accessible(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('profil'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();
    }

    public function test_admin_navigation_pages_are_accessible(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.users'))->assertOk();
        $this->get(route('admin.dataset'))->assertOk();
        $this->get(route('admin.training'))->assertOk();
        $this->get(route('admin.prediction'))->assertOk();
        $this->get(route('admin.prediction-results'))->assertOk();
        $this->get(route('admin.reports'))->assertOk();
        $this->get(route('admin.reports.print', ['type' => 'annual-operations']))->assertOk();
        $this->get(route('admin.reports.print', ['type' => 'prediction-results']))->assertOk();
        $this->get(route('admin.reports.pdf', ['type' => 'annual-operations']))->assertOk();
        $this->get(route('admin.reports.pdf', ['type' => 'prediction-results']))->assertOk();
    }

    public function test_pimpinan_navigation_pages_are_accessible(): void
    {
        $pimpinan = User::factory()->create([
            'role' => User::ROLE_PIMPINAN,
        ]);

        PortDataset::create([
            'period_year' => 2024,
            'period_month' => 1,
            'vessel_count' => 8,
            'weather_index' => 3,
            'loading_total' => 1200,
            'unloading_total' => 900,
            'dataset_role' => PortDataset::ROLE_TRAINING,
            'created_by' => $pimpinan->id,
        ]);

        PredictionResult::create([
            'prediction_year' => 2026,
            'prediction_month' => 1,
            'vessel_count' => 9,
            'weather_index' => 3,
            'predicted_loading_total' => 1500,
            'predicted_unloading_total' => 1100,
            'training_sample_size' => 1,
            'loading_model' => ['equation_text' => 'Y = 1 + (1 × X1) + (1 × X2)', 'prediction_detail' => ['substitution_text' => 'Y = 1 + (1 × 9) + (1 × 3)', 'component_intercept' => 1, 'component_x1' => 9, 'component_x2' => 3, 'predicted' => 13]],
            'unloading_model' => ['equation_text' => 'Y = 1 + (1 × X1) + (1 × X2)', 'prediction_detail' => ['substitution_text' => 'Y = 1 + (1 × 9) + (1 × 3)', 'component_intercept' => 1, 'component_x1' => 9, 'component_x2' => 3, 'predicted' => 13]],
            'created_by' => $pimpinan->id,
        ]);

        $this->actingAs($pimpinan);

        $this->get(route('pimpinan.dashboard'))->assertOk();
        $this->get(route('pimpinan.summary-report'))->assertOk();
        $this->get(route('pimpinan.prediction-report'))->assertOk();
        $this->get(route('pimpinan.summary-report.print'))->assertOk();
        $this->get(route('pimpinan.summary-report.pdf'))->assertOk();
        $this->get(route('pimpinan.prediction-report.print'))->assertOk();
        $this->get(route('pimpinan.prediction-report.pdf'))->assertOk();
    }
}
