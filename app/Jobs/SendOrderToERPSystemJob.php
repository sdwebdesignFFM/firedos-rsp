<?php

namespace App\Jobs;

use App\Models\ERPOrderHead;
use App\Models\ERPOrderItem;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Throwable;

class SendOrderToERPSystemJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->order->isSentToERP()) {
            return;
        }

        try {
            $this->createERPOrderHead();
            $this->createERPOrderItem();

            $this->order->markAsSentToERP();
        } catch (Throwable $exception) {
            $this->fail($exception);
        }
    }

    // public function failed(?Throwable $exception)
    // {
    //     ray($exception);
    //     $admins = User::role(RoleType::ADMIN->value)->get();
    // }

    private function createERPOrderHead()
    {
        $shippingAddress = $this->order->shippingAddress()->first();

        ERPOrderHead::create([
            'ORDERNUM' => $this->order->id,
            'CUSTOMER' => $this->order->user->organization->erp_id,
            'NAME1' => $this->order->user->organization->name,
            'ADDRESS' => implode(', ', Arr::only($shippingAddress->toArray(), [
                'street', 'zip_code', 'city', 'state', 'phone', 'email'
            ])),
            'LANGU' => $this->order->user->locale,
            'COUNTRY' => $shippingAddress->country,
            'ORDERDATE' => $this->order->ordered_at,
            'STATUS' => $this->order->status,
        ]);
    }

    private function createERPOrderItem()
    {
        // ERPOrderItem::create([
        //     'order_id' => $this->order->id,
        //     'product_id' => $this->order->orderItems->first()->product_id,
        //     'quantity' => $this->order->orderItems->first()->quantity,
        // ]);
    }
}
