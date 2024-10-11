<?php

namespace App\Exports;

use App\Models\Enums\ShippingMethod;
use App\Models\TradeShowRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class TradeShowRequestExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    public function __construct(public TradeShowRequest $tradeShowRequest)
    {
        //
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([$this->tradeShowRequest]);
    }

    public function map($tradeShowRequest): array
    {
        return [
            $tradeShowRequest->first_name,
            $tradeShowRequest->last_name,
            $tradeShowRequest->email,
            $tradeShowRequest->trade_show_name,
            $tradeShowRequest->location,
            $tradeShowRequest->starts_at->format('Y-m-d'),
            $tradeShowRequest->ends_at->format('Y-m-d'),
            collect($tradeShowRequest->exhibits_details)->implode(', '),
            ShippingMethod::getLabel($tradeShowRequest->shipping_method),
            collect($tradeShowRequest->tools)->implode(', '),
            // banners with type and quantity
            collect($tradeShowRequest->banners)->map(function ($banner) {
                return "{$banner['type']} ({$banner['quantity']})";
            })->implode(', '),
            $tradeShowRequest->brochure_stand_needed ? 'Yes' : 'No',
            // Rollups with type and quantity
            collect($tradeShowRequest->rollups)->map(function ($rollup) {
                return "{$rollup['type']} ({$rollup['quantity']})";
            })->implode(', '),
            // brochures with type and quantity
            collect($tradeShowRequest->brochures)->map(function ($brochure) {
                return "{$brochure['type']} ({$brochure['quantity']})";
            })->implode(', '),
            // flyers with type and quantity
            collect($tradeShowRequest->flyers)->map(function ($flyer) {
                return "{$flyer['type']} ({$flyer['quantity']})";
            })->implode(', '),
            // giveaways with type and quantity
            collect($tradeShowRequest->giveaways)->map(function ($giveaway) {
                return "{$giveaway['type']} ({$giveaway['quantity']})";
            })->implode(', '),
            // documentation stands with type and quantity
            collect($tradeShowRequest->documentation_stands)->map(function ($documentationStand) {
                return "{$documentationStand['type']} ({$documentationStand['quantity']})";
            })->implode(', '),
            $tradeShowRequest->additional_equipment,
            collect($tradeShowRequest->exhibitor_pass_names)->map(function ($exhibitorPassName) {
                return "{$exhibitorPassName['name']} ({$exhibitorPassName['email']})";
            })->implode(', '),
            $tradeShowRequest->parking_tickets_quantity,
        ];
    }

    public function headings(): array
    {
        return [
            'First Name',
            'Last Name',
            'Email',
            'Trade Show Name',
            'Location',
            'Start Date',
            'End Date',
            'Present Exhibits',
            'Shipping Method',
            'Tools Needed',
            'Banners',
            'Brochure Stand Needed',
            'Rollups',
            'Brochures',
            'Flyers',
            'Giveaways',
            'Documentation Stands',
            'Additional Equipment',
            'Exhibitor Pass Names',
            'Parking Tickets Quantity',
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
