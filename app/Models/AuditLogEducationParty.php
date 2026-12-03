<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationParty extends Model
{
    protected $table = 'b0386_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'location_name', 'tax_amount'];

    protected $casts = ['active_student' => 'boolean', 'tax_amount' => 'decimal:2'];
}
