<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportMachineData extends Command
{
    protected $signature = 'machine-data:import';

    protected $description = 'Import AI4I 2020 predictive maintenance dataset';

    public function handle(): int
    {
        $path = base_path(
            'ai4i+2020+predictive+maintenance+dataset/ai4i2020.csv'
        );

        if (!file_exists($path)) {
            $this->error('CSV file not found: ' . $path);
            return self::FAILURE;
        }

        $file = fopen($path, 'r');

        if (!$file) {
            $this->error('Unable to open CSV file.');
            return self::FAILURE;
        }

       $headers = fgetcsv($file);

if (!$headers) {
    fclose($file);
    $this->error('CSV file is empty.');
    return self::FAILURE;
}

// Remove UTF-8 BOM and extra whitespace from CSV headers
$headers = array_map(function ($header) {
    return trim(preg_replace('/^\xEF\xBB\xBF/', '', $header));
}, $headers);

$indexes = array_flip($headers);

        $required = [
            'UDI', 'Product ID', 'Type',
            'Air temperature [K]', 'Process temperature [K]',
            'Rotational speed [rpm]', 'Torque [Nm]',
            'Tool wear [min]', 'Machine failure',
            'TWF', 'HDF', 'PWF', 'OSF', 'RNF'
        ];

        foreach ($required as $column) {
            if (!isset($indexes[$column])) {
                fclose($file);
                $this->error("Missing CSV column: {$column}");
                return self::FAILURE;
            }
        }

        $batch = [];
        $processed = 0;
        $now = now();

        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < count($headers)) {
                continue;
            }

            $batch[] = [
                'udi' => (int) $row[$indexes['UDI']],
                'product_id' => $row[$indexes['Product ID']],
                'type' => $row[$indexes['Type']],

                'air_temperature' =>
                    $row[$indexes['Air temperature [K]']],

                'process_temperature' =>
                    $row[$indexes['Process temperature [K]']],

                'rotational_speed' =>
                    (int) $row[$indexes['Rotational speed [rpm]']],

                'torque' => $row[$indexes['Torque [Nm]']],
                'tool_wear' => (int) $row[$indexes['Tool wear [min]']],

                'machine_failure' =>
                    (bool) $row[$indexes['Machine failure']],

                'twf' => (bool) $row[$indexes['TWF']],
                'hdf' => (bool) $row[$indexes['HDF']],
                'pwf' => (bool) $row[$indexes['PWF']],
                'osf' => (bool) $row[$indexes['OSF']],
                'rnf' => (bool) $row[$indexes['RNF']],

                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 500) {
                DB::table('machine_data')->upsert(
                    $batch,
                    ['udi'],
                    [
                        'product_id', 'type',
                        'air_temperature', 'process_temperature',
                        'rotational_speed', 'torque', 'tool_wear',
                        'machine_failure', 'twf', 'hdf',
                        'pwf', 'osf', 'rnf', 'updated_at'
                    ]
                );

                $processed += count($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            DB::table('machine_data')->upsert(
                $batch,
                ['udi'],
                [
                    'product_id', 'type',
                    'air_temperature', 'process_temperature',
                    'rotational_speed', 'torque', 'tool_wear',
                    'machine_failure', 'twf', 'hdf',
                    'pwf', 'osf', 'rnf', 'updated_at'
                ]
            );

            $processed += count($batch);
        }

        fclose($file);

        $this->info("Successfully processed {$processed} CSV records.");

        $total = DB::table('machine_data')->count();

        $this->info("Total records currently in machine_data: {$total}");

        return self::SUCCESS;
    }
}
