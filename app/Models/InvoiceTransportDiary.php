<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportDiary extends Model
{
    protected $table = 'b0461_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'severity', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
