<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Material;
use App\Models\Permission;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderMaterialUsage;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class Ai4iSampleDataSeeder extends Seeder
{
    public const DATASET_RELATIVE_PATH = 'ai4i+2020+predictive+maintenance+dataset/ai4i2020.csv';

    public const HEALTHY_SAMPLE_SIZE = 150;

    /**
     * @var array<string, string>
     */
    private const ASSET_TYPE_LABELS = [
        'L' => 'Low-duty Machine (L)',
        'M' => 'Medium-duty Machine (M)',
        'H' => 'Heavy-duty Machine (H)',
    ];

    /**
     * @var array<string, string>
     */
    private const FAILURE_MODE_LABELS = [
        'HDF' => 'Heat Dissipation',
        'OSF' => 'Overstrain',
        'PWF' => 'Power Failure',
        'TWF' => 'Tool Wear',
        'RNF' => 'Random Failure',
    ];

    /**
     * @var array<string, string>
     */
    private const FAILURE_RECOMMENDED_MATERIAL_SKU = [
        'HDF' => 'AI4I-MAT-FAN',
        'OSF' => 'AI4I-MAT-BRG',
        'PWF' => 'AI4I-MAT-RLY',
        'TWF' => 'AI4I-MAT-INS',
        'RNF' => 'AI4I-MAT-CBL',
    ];

    /**
     * Seed sample users, materials, assets, work orders, material usages, and activity logs
     * using the AI4I 2020 predictive maintenance dataset (all 339 failure rows + 150 healthy rows).
     */
    public function run(): void
    {
        if (Permission::query()->count() === 0) {
            $this->call(PermissionSeeder::class);
        }

        $csvPath = base_path(self::DATASET_RELATIVE_PATH);

        if (! is_file($csvPath)) {
            throw new RuntimeException('AI4I 2020 dataset CSV not found at '.$csvPath);
        }

        $selectedRows = $this->loadSelectedRows($csvPath);
        $now = CarbonImmutable::now();

        DB::transaction(function () use ($selectedRows, $now): void {
            $accounts = $this->seedUsers();
            $materials = $this->seedMaterials();

            /** @var Collection<int, User> $engineers */
            $engineers = $accounts['operations'];
            /** @var Collection<int, User> $supervisors */
            $supervisors = $accounts['supervisors'];
            /** @var Collection<int, User> $fieldCrew */
            $fieldCrew = $accounts['field_personnel'];

            // Weighted crew pool so capacity forecasts reflect realistic uneven workloads.
            $weightedCrewPool = [
                $fieldCrew[0], $fieldCrew[0], $fieldCrew[0],
                $fieldCrew[1], $fieldCrew[1], $fieldCrew[1],
                $fieldCrew[2], $fieldCrew[2],
                $fieldCrew[3], $fieldCrew[3],
                $fieldCrew[4],
                $fieldCrew[5],
            ];

            $existingActivityWorkOrderIds = ActivityLog::query()
                ->where('record_type', WorkOrder::class)
                ->where('action', 'like', 'ai4i_%')
                ->pluck('record_id')
                ->flip();

            foreach ($selectedRows as $index => $row) {
                $udi = (int) $row['UDI'];
                $productId = trim($row['Product ID']);
                $typeCode = trim($row['Type']);
                $isFailure = $row['Machine failure'] === '1';
                $activeModes = $this->extractFailureModes($row);
                $toolWear = (int) $row['Tool wear [min]'];

                $classification = $this->classifyRow($isFailure, $activeModes, $toolWear);
                $status = $this->determineStatus($index, $isFailure);
                $assetStatus = $this->determineAssetStatus($isFailure, $status);
                $condition = $this->determineAssetCondition($isFailure, $activeModes, $toolWear);
                $installedOn = $now->subDays(365 + (($udi * 17) % 1460))->toDateString();

                $asset = Asset::updateOrCreate(
                    ['asset_number' => 'AI4I-'.$productId],
                    [
                        'asset_type' => self::ASSET_TYPE_LABELS[$typeCode] ?? 'Machine ('.$typeCode.')',
                        'name' => 'Milling Unit '.$productId,
                        'serial_number' => $productId,
                        'current_status' => $assetStatus,
                        'condition' => $condition,
                        'installed_on' => $installedOn,
                    ],
                );

                $creator = $engineers[$index % $engineers->count()];
                $supervisor = $supervisors[$index % $supervisors->count()];
                $assignee = $status === WorkOrder::STATUS_PENDING
                    ? null
                    : $weightedCrewPool[($index * 7 + $udi) % count($weightedCrewPool)];

                $dates = $this->buildLifecycleDates($now, $index, $status, $classification['priority']);
                $workOrderNumber = sprintf('WO-AI4I-%05d', $udi);

                $workOrder = WorkOrder::firstOrNew(['work_order_number' => $workOrderNumber]);
                $workOrder->timestamps = false;
                $workOrder->forceFill([
                    'work_order_number' => $workOrderNumber,
                    'title' => $this->buildTitle($productId, $isFailure, $activeModes, $toolWear),
                    'description' => $this->buildDescription($row, $activeModes),
                    'category' => $classification['category'],
                    'priority' => $classification['priority'],
                    'assigned_personnel_id' => $assignee?->id,
                    'asset_id' => $asset->id,
                    'created_by_user_id' => $creator->id,
                    'date_assigned' => $dates['date_assigned'],
                    'scheduled_at' => $dates['scheduled_at'],
                    'status' => $status,
                    'work_performed' => $this->buildWorkPerformed($status, $activeModes, $productId),
                    'field_notes' => $this->buildFieldNotes($status, $row, $activeModes),
                    'return_notes' => null,
                    'submitted_at' => $dates['submitted_at'],
                    'completion_at' => $dates['completion_at'],
                    'supervisor_approved_by_id' => $dates['supervisor_approved_at'] !== null ? $supervisor->id : null,
                    'supervisor_approved_at' => $dates['supervisor_approved_at'],
                    'created_at' => $dates['created_at'],
                    'updated_at' => $dates['updated_at'],
                ]);
                $workOrder->save();

                if ($assignee !== null && in_array($status, [WorkOrder::STATUS_FOR_REVIEW, WorkOrder::STATUS_COMPLETED], true)) {
                    $this->seedMaterialUsage($workOrder, $assignee, $materials, $activeModes, $index, $dates['submitted_at'] ?? $dates['updated_at']);
                }

                if ($index < 80 && ! $existingActivityWorkOrderIds->has($workOrder->id)) {
                    ActivityLog::create([
                        'user_id' => $status === WorkOrder::STATUS_COMPLETED ? $supervisor->id : ($assignee?->id ?? $creator->id),
                        'action' => 'ai4i_'.$status,
                        'record_type' => WorkOrder::class,
                        'record_id' => $workOrder->id,
                        'details' => sprintf(
                            'AI4I 2020 record %s (%s) — %s [%s].',
                            $workOrderNumber,
                            $productId,
                            $classification['category'],
                            str_replace('_', ' ', $status),
                        ),
                        'created_at' => $dates['updated_at'],
                    ]);
                }
            }
        });
    }

    /**
     * Load all failure rows and an evenly stratified sample of healthy rows from the CSV.
     *
     * @return list<array<string, string>>
     */
    private function loadSelectedRows(string $csvPath): array
    {
        $handle = fopen($csvPath, 'r');

        if ($handle === false) {
            throw new RuntimeException('Unable to open AI4I 2020 dataset CSV at '.$csvPath);
        }

        try {
            $header = fgetcsv($handle, 0, ',', '"', '');

            if ($header === false) {
                throw new RuntimeException('AI4I 2020 dataset CSV is empty.');
            }

            $header = array_map(
                fn (?string $column): string => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $column)),
                $header,
            );

            $failureRows = [];
            $healthyRows = [];

            while (($columns = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                if (count($columns) !== count($header)) {
                    continue;
                }

                /** @var array<string, string> $row */
                $row = array_combine($header, $columns);

                if ($row['Machine failure'] === '1') {
                    $failureRows[] = $row;
                } else {
                    $healthyRows[] = $row;
                }
            }
        } finally {
            fclose($handle);
        }

        $selectedHealthy = [];
        $healthyCount = count($healthyRows);

        if ($healthyCount > 0) {
            $step = $healthyCount / self::HEALTHY_SAMPLE_SIZE;

            for ($i = 0; $i < min(self::HEALTHY_SAMPLE_SIZE, $healthyCount); $i++) {
                $selectedHealthy[] = $healthyRows[(int) floor($i * $step)];
            }
        }

        return array_merge($failureRows, $selectedHealthy);
    }

    /**
     * @return array{
     *     admin: User,
     *     operations: Collection<int, User>,
     *     supervisors: Collection<int, User>,
     *     field_personnel: Collection<int, User>,
     * }
     */
    private function seedUsers(): array
    {
        $admin = $this->upsertUser('admin@example.com', 'Alex Rivera', User::ROLE_ADMIN);

        $operations = collect([
            $this->upsertUser('engineer1@example.com', 'Maria Santos', User::ROLE_OPERATIONS),
            $this->upsertUser('engineer2@example.com', 'Daniel Reyes', User::ROLE_OPERATIONS),
        ]);

        $supervisors = collect([
            $this->upsertUser('supervisor1@example.com', 'Elena Cruz', User::ROLE_SUPERVISOR),
            $this->upsertUser('supervisor2@example.com', 'Marco Villanueva', User::ROLE_SUPERVISOR),
        ]);

        $fieldPersonnel = collect([
            $this->upsertUser('field1@example.com', 'Ramon Mendoza', User::ROLE_FIELD_PERSONNEL),
            $this->upsertUser('field2@example.com', 'Carlo Navarro', User::ROLE_FIELD_PERSONNEL),
            $this->upsertUser('field3@example.com', 'Jessa Bautista', User::ROLE_FIELD_PERSONNEL),
            $this->upsertUser('field4@example.com', 'Paolo Garcia', User::ROLE_FIELD_PERSONNEL),
            $this->upsertUser('field5@example.com', 'Nina Torres', User::ROLE_FIELD_PERSONNEL),
            $this->upsertUser('field6@example.com', 'Kevin Flores', User::ROLE_FIELD_PERSONNEL),
        ]);

        return [
            'admin' => $admin,
            'operations' => $operations,
            'supervisors' => $supervisors,
            'field_personnel' => $fieldPersonnel,
        ];
    }

    private function upsertUser(string $email, string $name, string $role): User
    {
        return User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => 'password',
                'role' => $role,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }

    /**
     * @return Collection<string, Material>
     */
    private function seedMaterials(): Collection
    {
        $definitions = [
            ['sku' => 'AI4I-MAT-FAN', 'name' => 'Cooling Fan Assembly', 'unit' => 'pcs', 'quantity_on_hand' => 14, 'reorder_level' => 10],
            ['sku' => 'AI4I-MAT-TP', 'name' => 'Thermal Interface Compound', 'unit' => 'tube', 'quantity_on_hand' => 6, 'reorder_level' => 8],
            ['sku' => 'AI4I-MAT-BRG', 'name' => 'Spindle Bearing Set', 'unit' => 'set', 'quantity_on_hand' => 12, 'reorder_level' => 5],
            ['sku' => 'AI4I-MAT-RLY', 'name' => 'Power Relay Module', 'unit' => 'pcs', 'quantity_on_hand' => 4, 'reorder_level' => 6],
            ['sku' => 'AI4I-MAT-INS', 'name' => 'Carbide Cutting Insert', 'unit' => 'pcs', 'quantity_on_hand' => 85, 'reorder_level' => 25],
            ['sku' => 'AI4I-MAT-CBL', 'name' => 'Shielded Sensor Cable', 'unit' => 'm', 'quantity_on_hand' => 120, 'reorder_level' => 30],
            ['sku' => 'AI4I-MAT-LUB', 'name' => 'Synthetic Spindle Lubricant', 'unit' => 'L', 'quantity_on_hand' => 38, 'reorder_level' => 15],
        ];

        $materials = collect();

        foreach ($definitions as $definition) {
            $material = Material::firstOrCreate(
                ['sku' => $definition['sku']],
                $definition,
            );

            $materials->put($definition['sku'], $material);
        }

        return $materials;
    }

    /**
     * @param  array<string, string>  $row
     * @return list<string>
     */
    private function extractFailureModes(array $row): array
    {
        $modes = [];

        foreach (array_keys(self::FAILURE_MODE_LABELS) as $code) {
            if (($row[$code] ?? '0') === '1') {
                $modes[] = $code;
            }
        }

        return $modes;
    }

    /**
     * @param  list<string>  $activeModes
     * @return array{category: string, priority: string}
     */
    private function classifyRow(bool $isFailure, array $activeModes, int $toolWear): array
    {
        if (! $isFailure) {
            if ($toolWear >= 150) {
                return [
                    'category' => 'Routine Maintenance',
                    'priority' => WorkOrder::PRIORITY_NORMAL,
                ];
            }

            return [
                'category' => 'Preventive Inspection',
                'priority' => WorkOrder::PRIORITY_LOW,
            ];
        }

        if (count($activeModes) >= 2) {
            $primaryMode = $activeModes[0];

            return [
                'category' => self::FAILURE_MODE_LABELS[$primaryMode] ?? 'General Failure',
                'priority' => WorkOrder::PRIORITY_URGENT,
            ];
        }

        $primaryMode = $activeModes[0] ?? null;

        return match ($primaryMode) {
            'PWF' => ['category' => 'Power Failure', 'priority' => WorkOrder::PRIORITY_URGENT],
            'HDF' => ['category' => 'Heat Dissipation', 'priority' => WorkOrder::PRIORITY_HIGH],
            'OSF' => ['category' => 'Overstrain', 'priority' => WorkOrder::PRIORITY_HIGH],
            'TWF' => ['category' => 'Tool Wear', 'priority' => WorkOrder::PRIORITY_NORMAL],
            'RNF' => ['category' => 'Random Failure', 'priority' => WorkOrder::PRIORITY_NORMAL],
            default => ['category' => 'General Failure', 'priority' => WorkOrder::PRIORITY_HIGH],
        };
    }

    private function determineStatus(int $index, bool $isFailure): string
    {
        $bucket = $index % 100;

        if ($isFailure) {
            return match (true) {
                $bucket < 48 => WorkOrder::STATUS_COMPLETED,
                $bucket < 62 => WorkOrder::STATUS_FOR_REVIEW,
                $bucket < 78 => WorkOrder::STATUS_IN_PROGRESS,
                $bucket < 90 => WorkOrder::STATUS_ASSIGNED,
                default => WorkOrder::STATUS_PENDING,
            };
        }

        return match (true) {
            $bucket < 70 => WorkOrder::STATUS_COMPLETED,
            $bucket < 80 => WorkOrder::STATUS_FOR_REVIEW,
            $bucket < 88 => WorkOrder::STATUS_IN_PROGRESS,
            $bucket < 95 => WorkOrder::STATUS_ASSIGNED,
            default => WorkOrder::STATUS_PENDING,
        };
    }

    private function determineAssetStatus(bool $isFailure, string $workOrderStatus): string
    {
        if (! $isFailure || $workOrderStatus === WorkOrder::STATUS_COMPLETED) {
            return 'active';
        }

        if ($workOrderStatus === WorkOrder::STATUS_PENDING) {
            return 'damaged';
        }

        return 'under_maintenance';
    }

    /**
     * @param  list<string>  $activeModes
     */
    private function determineAssetCondition(bool $isFailure, array $activeModes, int $toolWear): string
    {
        if ($isFailure && count($activeModes) >= 2) {
            return 'critical';
        }

        if ($isFailure || $toolWear >= 180) {
            return 'needs_attention';
        }

        if ($toolWear >= 100) {
            return 'fair';
        }

        return 'good';
    }

    /**
     * @param  list<string>  $activeModes
     */
    private function buildTitle(string $productId, bool $isFailure, array $activeModes, int $toolWear): string
    {
        if (! $isFailure) {
            return $toolWear >= 150
                ? 'Tool wear service for '.$productId
                : 'Routine inspection for '.$productId;
        }

        if (empty($activeModes)) {
            return 'Machine failure investigation for '.$productId;
        }

        $labels = array_map(
            fn (string $code): string => self::FAILURE_MODE_LABELS[$code] ?? $code,
            $activeModes,
        );

        return implode(' + ', $labels).' fault on '.$productId;
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<string>  $activeModes
     */
    private function buildDescription(array $row, array $activeModes): string
    {
        $flags = empty($activeModes) ? 'None' : implode(', ', $activeModes);
        $failureLabel = $row['Machine failure'] === '1' ? 'Yes' : 'No';

        return implode("\n", [
            'Source: AI4I 2020 Predictive Maintenance Dataset (UDI '.$row['UDI'].')',
            'Product ID: '.$row['Product ID'].' | Quality Type: '.$row['Type'],
            'Air temperature: '.$row['Air temperature [K]'].' K | Process temperature: '.$row['Process temperature [K]'].' K',
            'Rotational speed: '.$row['Rotational speed [rpm]'].' rpm | Torque: '.$row['Torque [Nm]'].' Nm | Tool wear: '.$row['Tool wear [min]'].' min',
            'Machine failure: '.$failureLabel.' | Failure flags: '.$flags,
        ]);
    }

    /**
     * @param  list<string>  $activeModes
     */
    private function buildWorkPerformed(string $status, array $activeModes, string $productId): ?string
    {
        if (! in_array($status, [WorkOrder::STATUS_FOR_REVIEW, WorkOrder::STATUS_COMPLETED], true)) {
            return null;
        }

        if (empty($activeModes)) {
            return 'Completed visual inspection, lubrication check, and baseline telemetry verification on '.$productId.'.';
        }

        $labels = array_map(
            fn (string $code): string => self::FAILURE_MODE_LABELS[$code] ?? $code,
            $activeModes,
        );

        return 'Diagnosed and remediated '.implode(' and ', $labels).' condition on '.$productId.'; verified operating temperature, torque, and speed returned within limits.';
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<string>  $activeModes
     */
    private function buildFieldNotes(string $status, array $row, array $activeModes): ?string
    {
        if (! in_array($status, [WorkOrder::STATUS_IN_PROGRESS, WorkOrder::STATUS_FOR_REVIEW, WorkOrder::STATUS_COMPLETED], true)) {
            return null;
        }

        $tempDelta = round((float) $row['Process temperature [K]'] - (float) $row['Air temperature [K]'], 1);
        $modeSummary = empty($activeModes) ? 'normal baseline' : implode('/', $activeModes);

        return sprintf(
            'Observed ΔT=%.1f K, %s rpm, %s Nm torque, %s min tool wear (%s).',
            $tempDelta,
            $row['Rotational speed [rpm]'],
            $row['Torque [Nm]'],
            $row['Tool wear [min]'],
            $modeSummary,
        );
    }

    /**
     * @return array{
     *     created_at: CarbonImmutable,
     *     date_assigned: CarbonImmutable|null,
     *     scheduled_at: CarbonImmutable,
     *     submitted_at: CarbonImmutable|null,
     *     supervisor_approved_at: CarbonImmutable|null,
     *     completion_at: CarbonImmutable|null,
     *     updated_at: CarbonImmutable,
     * }
     */
    private function buildLifecycleDates(CarbonImmutable $now, int $index, string $status, string $priority): array
    {
        $slaDays = match ($priority) {
            WorkOrder::PRIORITY_URGENT => 2,
            WorkOrder::PRIORITY_HIGH => 4,
            WorkOrder::PRIORITY_NORMAL => 6,
            default => 8,
        };

        if ($status === WorkOrder::STATUS_COMPLETED) {
            $daysAgoCompleted = $index % 40;
            $cycleDays = 1 + ($index % ($slaDays + 4));
            $completionAt = $now->subDays($daysAgoCompleted)->setHour(9 + ($index % 8))->setMinute(0)->setSecond(0);
            $createdAt = $completionAt->subDays($cycleDays);
            $dateAssigned = $createdAt->addHours(4 + ($index % 12));
            $scheduledAt = $createdAt->addDays($slaDays);
            $submittedAt = $completionAt->subHours(6);
            $approvedAt = $completionAt->subHours(2);

            return [
                'created_at' => $createdAt,
                'date_assigned' => $dateAssigned,
                'scheduled_at' => $scheduledAt,
                'submitted_at' => $submittedAt,
                'supervisor_approved_at' => $approvedAt,
                'completion_at' => $completionAt,
                'updated_at' => $completionAt,
            ];
        }

        if ($status === WorkOrder::STATUS_FOR_REVIEW) {
            $ageDays = 2 + ($index % 12);
            $createdAt = $now->subDays($ageDays)->setHour(8 + ($index % 6))->setMinute(0)->setSecond(0);
            $dateAssigned = $createdAt->addHours(4);
            $isOverdue = ($index % 3) === 0;
            $scheduledAt = $isOverdue
                ? $now->subDays(1 + ($index % 5))
                : $now->addDays(1 + ($index % 4));
            $submittedAt = $now->subHours(12 + (($index % 5) * 18));
            $approvedAt = ($index % 3) === 1 ? $submittedAt->addHours(6) : null;

            return [
                'created_at' => $createdAt,
                'date_assigned' => $dateAssigned,
                'scheduled_at' => $scheduledAt,
                'submitted_at' => $submittedAt,
                'supervisor_approved_at' => $approvedAt,
                'completion_at' => null,
                'updated_at' => $approvedAt ?? $submittedAt,
            ];
        }

        if ($status === WorkOrder::STATUS_IN_PROGRESS) {
            $ageDays = 1 + ($index % 18);
            $createdAt = $now->subDays($ageDays)->setHour(8)->setMinute(0)->setSecond(0);
            $dateAssigned = $createdAt->addHours(3);
            $isOverdue = ($index % 2) === 0;
            $scheduledAt = $isOverdue
                ? $now->subDays(1 + ($index % 7))
                : $now->addDays(1 + ($index % 6));

            return [
                'created_at' => $createdAt,
                'date_assigned' => $dateAssigned,
                'scheduled_at' => $scheduledAt,
                'submitted_at' => null,
                'supervisor_approved_at' => null,
                'completion_at' => null,
                'updated_at' => $dateAssigned->addHours(4),
            ];
        }

        if ($status === WorkOrder::STATUS_ASSIGNED) {
            $ageDays = $index % 14;
            $createdAt = $now->subDays($ageDays)->setHour(9)->setMinute(0)->setSecond(0);
            $dateAssigned = $createdAt->addHours(2);
            $isOverdue = ($index % 3) === 0;
            $scheduledAt = $isOverdue
                ? $now->subDays(1 + ($index % 6))
                : $now->addDays(1 + ($index % 7));

            return [
                'created_at' => $createdAt,
                'date_assigned' => $dateAssigned,
                'scheduled_at' => $scheduledAt,
                'submitted_at' => null,
                'supervisor_approved_at' => null,
                'completion_at' => null,
                'updated_at' => $dateAssigned,
            ];
        }

        // Pending (unassigned)
        $ageDays = 1 + ($index % 16);
        $createdAt = $now->subDays($ageDays)->setHour(10)->setMinute(0)->setSecond(0);
        $isOverdue = ($index % 2) === 0;
        $scheduledAt = $isOverdue
            ? $now->subDays(1 + ($index % 6))
            : $now->addDays(2 + ($index % 5));

        return [
            'created_at' => $createdAt,
            'date_assigned' => null,
            'scheduled_at' => $scheduledAt,
            'submitted_at' => null,
            'supervisor_approved_at' => null,
            'completion_at' => null,
            'updated_at' => $createdAt,
        ];
    }

    /**
     * @param  Collection<string, Material>  $materials
     * @param  list<string>  $activeModes
     */
    private function seedMaterialUsage(
        WorkOrder $workOrder,
        User $assignee,
        Collection $materials,
        array $activeModes,
        int $index,
        CarbonImmutable $usedAt,
    ): void {
        if ($workOrder->materialUsages()->exists()) {
            return;
        }

        $sku = ! empty($activeModes)
            ? (self::FAILURE_RECOMMENDED_MATERIAL_SKU[$activeModes[0]] ?? 'AI4I-MAT-LUB')
            : 'AI4I-MAT-LUB';

        $material = $materials->get($sku);

        if ($material === null) {
            return;
        }

        $quantity = match ($sku) {
            'AI4I-MAT-CBL' => 2 + ($index % 6),
            'AI4I-MAT-LUB' => 1 + ($index % 3),
            default => 1 + ($index % 2),
        };

        WorkOrderMaterialUsage::create([
            'work_order_id' => $workOrder->id,
            'material_id' => $material->id,
            'user_id' => $assignee->id,
            'quantity' => $quantity,
            'used_at' => $usedAt,
        ]);
    }
}
