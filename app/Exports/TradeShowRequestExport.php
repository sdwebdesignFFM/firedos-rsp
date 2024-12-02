<?php

namespace App\Exports;

use App\Models\Enums\ShippingMethod;
use App\DTO\TradeShowRequestDTO;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TradeShowRequestExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    public function __construct(public TradeShowRequestDTO $data)
    {
        //
    }

    public function collection(): Collection
    {
        return collect([$this->data]);
    }

    public function map($tradeShowRequest): array
    {
        return [
            $tradeShowRequest->firstName,
            $tradeShowRequest->lastName,
            $tradeShowRequest->email,
            $tradeShowRequest->tradeShowName,
            $tradeShowRequest->location,
            $tradeShowRequest->startsAt->format('Y-m-d'),
            $tradeShowRequest->endsAt->format('Y-m-d'),
            $tradeShowRequest->exhibits->map(function ($exhibit) {
                return sprintf(
                    '%s (Mat#: %s)',
                    $exhibit->name,
                    $exhibit->material_number
                );
            })->implode("\n"),
            ShippingMethod::getLabel($tradeShowRequest->shippingMethod),
            collect($tradeShowRequest->tools)->implode(', '),
            // banners with type and quantity
            $tradeShowRequest->banners->map(function ($banner) {
                return sprintf(
                    '%s (Qty: %d, Mat#: %s)',
                    $banner->name,
                    $banner->quantity,
                    $banner->material_number
                );
            })->implode("\n"),
            $tradeShowRequest->brochureStandNeeded ? 'Yes' : 'No',
            // Rollups with type and quantity
            $tradeShowRequest->rollups->map(function ($rollup) {
                return sprintf(
                    '%s (Qty: %d, Mat#: %s)',
                    $rollup->name,
                    $rollup->quantity,
                    $rollup->material_number
                );
            })->implode("\n"),
            // brochures with type and quantity
            $tradeShowRequest->brochures->map(function ($brochure) {
                return sprintf(
                    '%s (Qty: %d, Mat#: %s)',
                    $brochure->name,
                    $brochure->quantity,
                    $brochure->material_number
                );
            })->implode("\n"),
            // flyers with type and quantity
            $tradeShowRequest->flyers->map(function ($flyer) {
                return sprintf(
                    '%s (Qty: %d, Mat#: %s)',
                    $flyer->name,
                    $flyer->quantity,
                    $flyer->material_number
                );
            })->implode("\n"),
            // giveaways with type and quantity
            $tradeShowRequest->giveaways->map(function ($giveaway) {
                return sprintf(
                    '%s (Qty: %d, Mat#: %s)',
                    $giveaway->name,
                    $giveaway->quantity,
                    $giveaway->material_number
                );
            })->implode("\n"),
            // data sheet stands quantity
            $tradeShowRequest->dataSheetStandsQuantity,
            $tradeShowRequest->additionalEquipment,
            collect($tradeShowRequest->exhibitorPassNames)->map(function ($exhibitorPassName) {
                return "{$exhibitorPassName['name']} ({$exhibitorPassName['email']})";
            })->implode(', '),
            $tradeShowRequest->parkingTicketsQuantity,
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
            2 => [
                'alignment' => [
                    'wrapText' => true,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Get worksheet
                $worksheet = $event->sheet->getDelegate();

                // Set wrap text for all cells
                $worksheet->getStyle('A1:T' . ($worksheet->getHighestRow()))
                    ->getAlignment()
                    ->setWrapText(true)
                    ->setVertical(Alignment::VERTICAL_TOP);

                // Auto set row height for all rows
                foreach ($worksheet->getRowDimensions() as $rd) {
                    $rd->setRowHeight(-1);
                }
            },
        ];
    }
}
