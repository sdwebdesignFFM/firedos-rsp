<?php

namespace App\Models;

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
        'tools',
        'shipping_method',
        'banners',
        'rollups',
        'brochures',
        'flyers',
        'giveaways',
        'documentation_stands',
        'brochure_stand_needed',
        'additional_equipment',
        'exhibitor_pass_names',
        'parking_tickets_quantity'
    ];

    protected $casts = [
        'shipping_method' => ShippingMethod::class,
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'exhibitor_pass_names' => 'array',
        'exhibits_details' => AsArrayObject::class,
        'tools' => AsArrayObject::class,
        'banners' => AsArrayObject::class,
        'rollups' => AsArrayObject::class,
        'brochures' => AsArrayObject::class,
        'brochure_stand_needed' => 'boolean',
        'flyers' => AsArrayObject::class,
        'giveaways' => AsArrayObject::class,
        'documentation_stands' => AsArrayObject::class,
    ];
}
