<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistoryCrew extends Model
{
    protected $table = 'b0290_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hourly_rate', 'hours_week', 'active_crew', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
