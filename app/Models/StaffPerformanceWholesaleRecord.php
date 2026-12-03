<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleRecord extends Model
{
    protected $table = 'b0801_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'location_name', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
