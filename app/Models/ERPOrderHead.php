<?php

namespace App\Models;

use App\Models\Enums\OrderStatus;
use App\Models\ERP\ERPModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ERPOrderHead extends ERPModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'pichead';

    protected $primaryKey = 'ORDERNUM';

    protected $fillable = [
        'ORDERNUM',
        'CUSTOMER',
        'NAME1',
        'ADDRESS',
        'LANGU',
        'COUNTRY',
        'ORDERDATE',
        'COMMENT',
        'STATUS',
    ];

    protected $casts = [
        'ORDERDATE' => 'datetime',
        'STATUS' => OrderStatus::class,
    ];
}
