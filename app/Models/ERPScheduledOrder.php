<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPScheduledOrder extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $connection = 'erp';
    protected $table = 'paulysalt011';
    protected $primaryKey = 'DOCNUM';

    protected $fillable = [
        'DOCNUM',
        'DOCTYPE',
        'VALIDFROM',
        'CUSTOMER',
        'GRANDTOTAL',
    ];

    protected $casts = [
        'VALIDFROM' => 'date',
        'GRANDTOTAL' => 'decimal:2',
    ];
}
