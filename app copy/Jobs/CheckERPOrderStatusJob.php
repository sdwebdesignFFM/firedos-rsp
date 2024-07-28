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

                if ($order->status !== $erpoOrderHead->STATUS) {
                    $this->updateOrderStatus($order, $erpoOrderHead->STATUS);
                }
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
            OrderStatus::CONFIRMED => 'confirm',
            OrderStatus::CANCELLED => 'cancel',
            OrderStatus::PROCESSING => 'process',
            OrderStatus::SHIPPED => 'ship',
            OrderStatus::DELIVERED => 'deliver',
            OrderStatus::RETURNED => 'return',
            OrderStatus::REFUNDED => 'refund',
        };
    }
}
