<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('work_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('repair_job_id')
            ->constrained('repair_jobs')
            ->cascadeOnDelete();
        $table->string('description', 150);
        $table->decimal('labour_hours', 6, 2)->default(0);
        $table->decimal('hourly_rate', 8, 2)->default(0);
        $table->decimal('parts_cost', 8, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_items');
    }
};
