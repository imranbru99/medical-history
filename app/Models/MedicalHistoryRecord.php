<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistoryRecord extends Model
{
    protected $table = 'b0290_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'clinical_note', 'window_start', 'approved_flag'];

    protected $casts = ['fee_amount' => 'decimal:2', 'window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
