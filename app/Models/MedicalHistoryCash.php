<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistoryCash extends Model
{
    protected $table = 'b0290_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'issued_on', 'due_on', 'tax_amount', 'paid_amount'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
