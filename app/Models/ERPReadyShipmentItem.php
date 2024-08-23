<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPReadyShipmentItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $connection = 'erp';
    protected $table = 'paulysalt013';
    protected $primaryKey = null;

    protected $fillable = [
        'CUSTOMER',
        'DOCTYPE',
        'DOCNUM',
        'ITEMNUM',
        'ITEMTYPE',
        'MATERIAL',
        'MTEXT',
        'QUANTITY',
        'OPENQUANTITY',
        'QUNIT',
        'DESDLVDATE',
    ];

    protected $casts = [
        'QUANTITY' => 'decimal:2',
        'OPENQUANTITY' => 'decimal:2',
        'DESDLVDATE' => 'date',
    ];
}
