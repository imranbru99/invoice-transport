<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportParty extends Model
{
    protected $table = 'b0461_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'reference_code', 'window_start', 'window_end'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
