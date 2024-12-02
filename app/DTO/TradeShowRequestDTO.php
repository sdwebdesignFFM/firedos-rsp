<?php

namespace App\DTO;

use App\Models\Enums\ShippingMethod;
use App\Models\Enums\TradeShowRequestMaterialType;
use App\Models\TradeShowRequestMaterial;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TradeShowRequestDTO
{
    public static Collection $materials;

    public function __construct(
        // Show Information
        public string $tradeShowName,
        public string $location,
        public Carbon $startsAt,
        public Carbon $endsAt,
        public Collection $exhibits,
        public ?array $tools,
        public ShippingMethod $shippingMethod,

        // Marketing Materials
        public ?Collection $banners,
        public ?Collection $rollups,
        public ?Collection $brochures,
        public ?Collection $flyers,
        public ?Collection $giveaways,
        public ?int $dataSheetStandsQuantity,
        public ?bool $brochureStandNeeded,
        public ?string $additionalEquipment,
        public ?array $exhibitorPassNames,
        public ?int $parkingTicketsQuantity,

        // Contact Information
        public string $firstName,
        public string $lastName,
        public string $email,
    ) {
        //
    }

    public static function fromArray(array $data): self
    {
        // Quantity Fehlt
        self::$materials = TradeShowRequestMaterial::all();

        return new self(
            tradeShowName: $data['trade_show_name'],
            location: $data['location'],
            startsAt: Carbon::parse($data['starts_at']),
            endsAt: Carbon::parse($data['ends_at']),
            exhibits: self::filterMaterials(collect($data['exhibits']), TradeShowRequestMaterialType::EXHIBIT),
            tools: $data['tools'],
            shippingMethod: ShippingMethod::from($data['shipping_method']),

            banners: self::filterMaterials(
                collect($data['banners']),
                TradeShowRequestMaterialType::BANNER
            ),
            rollups: self::filterMaterials(
                collect($data['rollups']),
                TradeShowRequestMaterialType::ROLL_UP
            ),
            brochures: self::filterMaterials(
                collect($data['brochures']),
                TradeShowRequestMaterialType::BROCHURE
            ),
            flyers: self::filterMaterials(
                collect($data['flyers']),
                TradeShowRequestMaterialType::FLYER
            ),
            giveaways: self::filterMaterials(
                collect($data['giveaways']),
                TradeShowRequestMaterialType::GIVEAWAY
            ),

            dataSheetStandsQuantity: $data['data_sheet_stands_quantity'],
            brochureStandNeeded: $data['brochure_stand_needed'],
            additionalEquipment: $data['additional_equipment'],
            exhibitorPassNames: $data['exhibitor_pass_names'] ?? [],
            parkingTicketsQuantity: $data['parking_tickets_quantity'],
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            email: $data['email'],
        );
    }

    public static function filterMaterials(Collection $selectedMaterials, TradeShowRequestMaterialType $type): Collection
    {
        if ($selectedMaterials->isEmpty()) {
            return collect();
        }

        $ids = is_array($selectedMaterials->first()) ?
            $selectedMaterials->pluck('id') : $selectedMaterials;

        return self::$materials
            ->whereIn('id', $ids)
            ->where('type', $type)
            ->each(function ($material) use ($selectedMaterials) {
                $material->quantity = $selectedMaterials
                    ->firstWhere('id', $material->id)['quantity'] ?? 0;
            });
    }
}
