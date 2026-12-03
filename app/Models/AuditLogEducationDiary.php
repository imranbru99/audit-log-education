<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationDiary extends Model
{
    protected $table = 'b0386_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'witness_name', 'cost_impact', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
