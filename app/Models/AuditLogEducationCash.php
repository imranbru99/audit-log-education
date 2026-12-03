<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationCash extends Model
{
    protected $table = 'b0386_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'late_fee', 'due_on', 'tax_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
