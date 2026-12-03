<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationRecord extends Model
{
    protected $table = 'b0386_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'reference_code', 'due_on', 'sequence_no'];

    protected $casts = ['session_on' => 'date', 'due_on' => 'date'];
}
