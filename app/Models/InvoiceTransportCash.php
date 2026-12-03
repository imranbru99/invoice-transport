<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportCash extends Model
{
    protected $table = 'b0461_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'net_amount', 'tax_amount', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
