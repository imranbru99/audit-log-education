<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationCrew extends Model
{
    protected $table = 'b0386_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'emergency_name', 'language_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
