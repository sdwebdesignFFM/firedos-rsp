<?php

namespace App\Actions;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Address;
use App\Models\Enums\AddressType;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrderAddress
{
    use AsAction;

    public function handle(StoreOrderRequest $request, Order $activeOrder)
    {
        DB::transaction(function () use ($request, $activeOrder) {
            $billingAddress = $this->createBillingAddress(
                user: $request->user(),
                activeOrder: $activeOrder
            );

            $this->createShippingAddress(
                request: $request,
                activeOrder: $activeOrder,
                billingAddress: $billingAddress
            );
        });
    }

    public function createBillingAddress(User $user, Order $activeOrder): Address
    {
        $billingAddress = $user->organization->billingAddress
            ->replicate()
            ->fill([
                'type' => AddressType::BILLING,
                'addressable_id' => $activeOrder->id,
                'addressable_type' => $activeOrder->getMorphClass(),
            ]);

        $billingAddress->save();

        return $billingAddress;
    }

    public function createShippingAddress(
        StoreOrderRequest $request,
        Order $activeOrder,
        Address $billingAddress
    ) {
        if ($request->safe()->hasDifferentShippingAddress) {
            $activeOrder->addresses()->create([
                'street' => $request->safe()->street,
                'zip_code' => $request->safe()->zipCode,
                'city' => $request->safe()->city,
                'state' => $request->safe()?->state,
                'country' => $request->safe()?->country,
                'phone' => $request->safe()?->phone,
                'email' => $request->safe()?->email,
                'type' => AddressType::SHIPPING,
            ]);
        } else {
            $shippingAddress = $billingAddress->replicate()->fill([
                'type' => AddressType::SHIPPING,
                'addressable_id' => $activeOrder->id,
                'addressable_type' => $activeOrder->getMorphClass(),
            ]);
            $shippingAddress->save();
        }
    }
}
