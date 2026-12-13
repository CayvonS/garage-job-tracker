<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'registration',
        'make',
        'model',
    ];

    public function repairJobs(): HasMany
    {
        return $this->hasMany(RepairJob::class);
    }
}
