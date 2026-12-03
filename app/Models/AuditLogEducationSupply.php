<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogEducationSupply extends Model
{
    protected $table = 'b0386_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'pack_qty', 'min_order', 'contract_until'];

    protected $casts = ['contract_until' => 'date'];
}
