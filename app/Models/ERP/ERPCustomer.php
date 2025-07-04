<?php

namespace App\Models\ERP;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ERPCustomer extends Model
{
    use HasFactory;

    protected $table = 'erp_customers';

    protected $fillable = [
        'customer_id',
        'name',
        'additional_info',
        'zip_code',
        'city',
        'street',
        'phone',
        'email',
        'price_list_type',
        'sales_department',
    ];

    public function organization(): HasOne
    {
        return $this->hasOne(Organization::class, 'erp_id', 'customer_id');
    }
}
