<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'labour_hours',
        'hourly_rate',
        'parts_cost',
    ];

    public function repairJob(): BelongsTo
    {
        return $this->belongsTo(RepairJob::class);
    }

    public function lineTotalInCents(): int
    {
        $hourlyRateInCents = (int) round($this->hourly_rate * 100);
        $partsCostInCents = (int) round($this->parts_cost * 100);
        $labourCostInCents = (int) round($this->labour_hours * $hourlyRateInCents);

        return $labourCostInCents + $partsCostInCents;
    }
}
