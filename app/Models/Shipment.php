<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    // 一括登録（Mass Assignment）を許可するカラムを指定
    protected $fillable = [
        'customer_code',
        'customer_name',
        'delivery_date',
        'delivery_time',
        'part_number',
        'part_name',
        'quantity',
        'snp',
        'status',
    ];
}
