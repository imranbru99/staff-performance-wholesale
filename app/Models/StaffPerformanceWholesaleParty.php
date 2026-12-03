<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceWholesaleParty extends Model
{
    protected $table = 'b0801_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'money_amount', 'handler_name', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
