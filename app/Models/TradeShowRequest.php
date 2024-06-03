<?php

namespace App\Models;

use App\Models\Enums\ExhibitsDetailType;
use App\Models\Enums\ShippingMethod;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeShowRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'trade_show_name',
        'location',
        'starts_at',
        'ends_at',
        'exhibits_details',
        'tools_needed',
        'shipping_method',
        'banners',
        'rollups',
        'brochures',
        'flyers',
        'giveaways',
        'documentation_stands',
        'brochure_stand_needed',
        'table_cloth_quantity',
        'additional_equipment',
        'exhibitor_pass_names',
        'table_cloth_quantity',
        'parking_tickets_quantity'
    ];

    protected $casts = [
        'exhibits_details' => ExhibitsDetailType::class,
        'shipping_method' => ShippingMethod::class,
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'exhibitor_pass_names' => 'array',
        'banners' => AsArrayObject::class,
        'rollups' => AsArrayObject::class,
        'brochures' => AsArrayObject::class,
        'brochure_stand_needed' => 'boolean',
        'flyers' => AsArrayObject::class,
        'giveaways' => AsArrayObject::class,
        'documentation_stands' => AsArrayObject::class,
    ];
}
