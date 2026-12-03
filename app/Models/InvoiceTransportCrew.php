<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTransportCrew extends Model
{
    protected $table = 'b0461_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'active_crew', 'station_name', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean'];
}
