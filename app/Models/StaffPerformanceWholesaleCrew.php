<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleCrew extends Model
{
    protected $table = 'b0801_crew';

    protected $fillable = ['station_name', 'review_on', 'overtime_ok', 'badge_code', 'shift_name', 'hired_on'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hired_on' => 'date'];
}
