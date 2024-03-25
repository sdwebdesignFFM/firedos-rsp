<?php

namespace App\Jobs;

use App\Models\ERPOrderHead;
use App\Models\ERPOrderItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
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
            DB::transaction(function () {
                $this->createERPOrderHead();
                $this->createERPOrderItems();

                $this->order->markAsSentToERP();
            });
        } catch (Throwable $exception) {
            $this->fail($exception);
        }
    }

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

    private function createERPOrderItems()
    {
        $this->order->orderItems->each(function (OrderItem $orderItem) {
            ERPOrderItem::create([
                'ORDERNUM' => $orderItem->order_id,
                'MATERIAL' => $orderItem->product->erp_id,
                'QUANTITY' => $orderItem->quantity,
                'PRICE' => $orderItem->price_at_time_of_purchase,
                // 'COMMENT' => $this->order->...
            ]);
        });
    }
}
