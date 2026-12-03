<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportSupply extends Model
{
    protected $table = 'b0461_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'last_cost', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
