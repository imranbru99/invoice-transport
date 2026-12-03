<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportRecord extends Model
{
    protected $table = 'b0461_record';

    protected $fillable = ['invoice_no', 'bill_to', 'due_on', 'reference_code', 'money_amount', 'handler_name'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2'];
}
