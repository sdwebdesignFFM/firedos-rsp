<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ERPCustomer extends ERPModel
{
    use HasFactory;

    protected $table = 'paulyitcust011';

    protected $primaryKey = 'CUSTOMER';

    protected $fillable = [
        'CUSTOMER',
        'NAME1',
        'NAME2',
        'ZIPSTREET',
        'CITY',
        'COUNTRY',
        'ADDRESSLINE1',
        'TELNUM',
        'TLXNUM',
        'PRICELIST'
    ];

    protected $casts = [
        'CUSTOMER' => 'string',
    ];
}
