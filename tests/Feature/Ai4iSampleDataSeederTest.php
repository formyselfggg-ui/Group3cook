<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Material;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderMaterialUsage;
use App\Services\DiagnosticMetrics;
use App\Services\PredictiveMetrics;
use App\Services\PrescriptiveMetrics;
use App\Services\WorkOrderMetrics;
use Database\Seeders\Ai4iSampleDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Ai4iSampleDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_loads_all_failures_and_healthy_sample_idempotently(): void
    {
        $this->seed(Ai4iSampleDataSeeder::class);

        $expectedTotal = 339 + Ai4iSampleDataSeeder::HEALTHY_SAMPLE_SIZE;

        $this->assertSame($expectedTotal, Asset::count());
        $this->assertSame($expectedTotal, WorkOrder::count());
        $this->assertSame(11, User::count());
        $this->assertSame(6, User::where('role', User::ROLE_FIELD_PERSONNEL)->count());
        $this->assertSame(2, User::where('role', User::ROLE_SUPERVISOR)->count());
        $this->assertSame(2, User::where('role', User::ROLE_OPERATIONS)->count());
        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(7, Material::count());
        $this->assertGreaterThan(0, WorkOrderMaterialUsage::count());
        $this->assertSame(80, ActivityLog::where('action', 'like', 'ai4i_%')->count());

        $materialUsageCount = WorkOrderMaterialUsage::count();

        // Re-running should not duplicate any seeded records.
        $this->seed(Ai4iSampleDataSeeder::class);

        $this->assertSame($expectedTotal, Asset::count());
        $this->assertSame($expectedTotal, WorkOrder::count());
        $this->assertSame(11, User::count());
        $this->assertSame(7, Material::count());
        $this->assertSame($materialUsageCount, WorkOrderMaterialUsage::count());
        $this->assertSame(80, ActivityLog::where('action', 'like', 'ai4i_%')->count());
    }

    public function test_seeded_data_preserves_csv_telemetry_and_populates_analytics(): void
    {
        $this->seed(Ai4iSampleDataSeeder::class);

        $sampleFailure = WorkOrder::where('work_order_number', 'WO-AI4I-00051')->firstOrFail();

        $this->assertSame('Power Failure', $sampleFailure->category);
        $this->assertSame(WorkOrder::PRIORITY_URGENT, $sampleFailure->priority);
        $this->assertStringContainsString('L47230', (string) $sampleFailure->description);
        $this->assertStringContainsString('2861 rpm', (string) $sampleFailure->description);
        $this->assertStringContainsString('4.6 Nm', (string) $sampleFailure->description);
        $this->assertStringContainsString('143 min', (string) $sampleFailure->description);
        $this->assertStringContainsString('PWF', (string) $sampleFailure->description);

        $metrics = WorkOrderMetrics::for(WorkOrder::query());
        $this->assertSame(489, $metrics->total());
        $this->assertGreaterThan(0, $metrics->completed());
        $this->assertGreaterThan(0, $metrics->overdue());
        $this->assertGreaterThan(0, $metrics->awaitingReview());
        $this->assertGreaterThan(0, $metrics->approvedPendingClosure());
        $this->assertNotNull($metrics->onTimeRate());
        $this->assertNotNull($metrics->averageCycleDays());

        $diagnostic = DiagnosticMetrics::for(WorkOrder::query());
        $this->assertNotEmpty($diagnostic->overdueByCategory());

        $predictive = PredictiveMetrics::for(WorkOrder::query());
        $this->assertNotEmpty($predictive->overdueRisk());

        $prescriptive = PrescriptiveMetrics::for(WorkOrder::query());
        $this->assertNotEmpty($prescriptive->recommendations());
    }
}
