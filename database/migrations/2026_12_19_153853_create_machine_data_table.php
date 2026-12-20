
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_data', function (Blueprint $table) {
            $table->id();

            $table->integer('udi')->unique();
            $table->string('product_id')->unique();
            $table->string('type', 1);

            $table->decimal('air_temperature', 8, 2);
            $table->decimal('process_temperature', 8, 2);
            $table->integer('rotational_speed');
            $table->decimal('torque', 8, 2);
            $table->integer('tool_wear');

            $table->boolean('machine_failure');
            $table->boolean('twf');
            $table->boolean('hdf');
            $table->boolean('pwf');
            $table->boolean('osf');
            $table->boolean('rnf');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_data');
    }
};
