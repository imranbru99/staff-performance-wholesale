<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleCash extends Model
{
    protected $table = 'b0801_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
