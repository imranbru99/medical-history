<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistoryParty extends Model
{
    protected $table = 'b0290_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'account_name', 'contact_name'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
