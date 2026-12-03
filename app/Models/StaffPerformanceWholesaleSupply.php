<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleSupply extends Model
{
    protected $table = 'b0801_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'contact_name', 'contract_until', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
