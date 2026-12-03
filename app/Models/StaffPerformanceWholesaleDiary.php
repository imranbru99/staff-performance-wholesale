<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleDiary extends Model
{
    protected $table = 'b0801_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'next_step', 'happened_at', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
