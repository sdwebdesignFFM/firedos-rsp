<?php

namespace App\Jobs;

use App\Models\Enums\OrderStatus;
use App\Models\ERPOrderHead;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CheckERPOrderStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ERPOrderHead::query()->chunk(100, function ($erpoOrderHeads) {
            foreach ($erpoOrderHeads as $erpoOrderHead) {
                $order = Order::find($erpoOrderHead->ORDERNUM);

                if ($order === null) {
                    // TODO: mail to me
                    continue;
                }

                // Was disabled because we do not automate the status change of the order via ERP at the moment
                // if ($order->status !== $erpoOrderHead->STATUS) {
                //     $this->updateOrderStatus($order, $erpoOrderHead->STATUS);
                // }
            }
        });
    }

    private function updateOrderStatus(Order $order, OrderStatus $newStatus): void
    {
        $stateMethod = $this->determineStateMethod($newStatus);

        try {
            if (method_exists($order->state(), $stateMethod)) {
                $order->state()->$stateMethod();
            }
        } catch (\Throwable $th) {
            Log::error("Method {$stateMethod} does not exist in the state machine of the order with ID {$order->id}");
        }
    }

    public function determineStateMethod(OrderStatus $newStatus): string
    {
        return  match ($newStatus) {
            OrderStatus::CONFIRMED => 'confirmOrder',
            OrderStatus::ACCEPTED => 'acceptOrder',
            OrderStatus::DECLINED => 'declineOrder',
            OrderStatus::PENDING => 'pending',
            OrderStatus::CANCELLED => 'cancel',
            OrderStatus::SHIPPED => 'ship',
        };
    }
}
