<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistoryDiary extends Model
{
    protected $table = 'b0290_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'severity', 'witness_name', 'next_step', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_at' => 'datetime'];
}
