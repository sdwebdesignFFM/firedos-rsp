<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ERPCustomer extends ERPModel
{
    use HasFactory;

    protected $table = 'paulyitcust011';

    protected $primaryKey = 'CUSTOMER';

    protected $casts = [
        'CUSTOMER' => 'string',
    ];
}
