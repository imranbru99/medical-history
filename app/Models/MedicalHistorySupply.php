<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistorySupply extends Model
{
    protected $table = 'b0290_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'contact_name', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['quality_ok' => 'boolean'];
}
