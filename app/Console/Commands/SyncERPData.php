<?php

namespace App\Console\Commands;

use App\Models\ERP\ERPCustomer;
use App\Models\ERP\ERPReadyShipmentItem;
use App\Models\ERP\ERPScheduledOrder;
use App\Models\ERP\ERPScheduledOrderItem;
use App\Models\ERP\ERPOpenQuotation;
use App\Models\ERP\ERPOpenQuotationItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncERPData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'erp:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync the ERP data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->syncERPCustomers();
            $this->syncERPScheduledOrders();
            $this->syncERPScheduledOrdersItems();
            $this->syncERPReadyShipmentItems();
            $this->syncOpenQuotations();
        } catch (\Throwable $th) {
            $this->error($th->getMessage());
        }

        $this->info('Syncing complete!');
    }

    private function syncERPCustomers(): void
    {
        $this->info('Syncing ERPCustomers...');

        DB::connection('erp')->table('paulyitcust011')
            ->orderBy('CUSTOMER', 'desc')
            ->chunk(200, function ($chunk) {
                foreach ($chunk as $item) {
                    ERPCustomer::updateOrCreate([
                        'customer_id' => $item->CUSTOMER,
                    ], [
                        'name' => $item->NAME1,
                        'additional_info' => $item->NAME2,
                        'zip_code' => $item->ZIPSTREET,
                        'city' => $item->CITY,
                        'street' => $item->ADDRESSLINE1,
                        'phone' => $item->TELNUM,
                        'email' => $item->TLXNUM,
                        'price_list_type' => $item->PRICELIST,
                    ]);
                }
            });
    }

    private function syncERPScheduledOrders(): void
    {
        $this->info('Syncing ERPScheduledOrders...');

        $lastSyncedScheduledOrder = ERPScheduledOrder::max('valid_from');

        DB::connection('erp')->table('paulysalt011')
            ->when($lastSyncedScheduledOrder, function ($query, $lastSyncedScheduledOrder) {
                return $query->where('VALIDFROM', '>', $lastSyncedScheduledOrder);
            })
            ->orderBy('DOCNUM', 'desc')
            ->chunk(200, function ($chunk) {
                foreach ($chunk as $item) {
                    ERPScheduledOrder::updateOrCreate([
                        'document_number' => $item->DOCNUM,
                        'valid_from' => $item->VALIDFROM,
                    ], [
                        'document_type' => $item->DOCTYPE,
                        'customer_id' => $item->CUSTOMER,
                        'total_amount' => $item->GRANDTOTAL,
                        'country' => $item->COUNTRY,
                        'sales_department' => $item->SALDEPT,
                        'department_name' => $item->DEPTNAME,
                        'contact_number' => $item->CONTACTNUM,
                        'email' => $item->EMAIL,
                    ]);
                }
            });
    }

    private function syncERPScheduledOrdersItems(): void
    {
        $this->info('Syncing ERPScheduledOrderItems...');

        DB::connection('erp')->table('paulysalt012')
            ->orderBy('DOCNUM', 'desc')
            ->chunk(200, function ($chunk) {
                $docNums = $chunk->pluck('DOCNUM')->unique();

                $scheduledOrders = ERPScheduledOrder::query()->whereIn('document_number', $docNums)
                    ->get()
                    ->keyBy('document_number');

                foreach ($chunk as $item) {
                    $scheduledOrder = $scheduledOrders->where('document_number', $item->DOCNUM)->first();

                    if (!$scheduledOrder) {
                        $this->warn('ERPScheduledOrder not found for document number: ' . $item->DOCNUM);
                        continue;
                    }

                    ERPScheduledOrderItem::updateOrCreate([
                        'erp_scheduled_order_id' => $scheduledOrder->id,
                        'item_number' => $item->ITEMNUM,
                        'material_code' => $item->MATERIAL,
                    ], [
                        'item_type' => $item->ITEMTYPE,
                        'material_description' => $item->MTEXT,
                        'quantity' => $item->QUANTITY,
                        'quantity_unit' => $item->QUNIT,
                        'gross_amount' => $item->GROSS,
                        'desired_delivery_date' => $item->DESDLVDATE,
                    ]);
                }
            });
    }

    private function syncERPReadyShipmentItems(): void
    {
        $this->info('Syncing ERPReadyShipmentItems...');

        DB::connection('erp')->table('paulysalt013')
            ->orderBy('DOCNUM', 'desc')
            ->chunk(200, function ($chunk) {
                $docNums = $chunk->pluck('DOCNUM')->unique();

                $scheduledOrders = ERPScheduledOrder::query()->whereIn('document_number', $docNums)
                    ->get()
                    ->keyBy('document_number');

                foreach ($chunk as $item) {
                    $scheduledOrder = $scheduledOrders->where('document_number', $item->DOCNUM)->first();

                    if (!$scheduledOrder) {
                        $this->warn('ERPScheduledOrder not found for document number: ' . $item->DOCNUM);
                        continue;
                    }

                    ERPReadyShipmentItem::updateOrCreate([
                        'erp_scheduled_order_id' => $scheduledOrder->id,
                        'customer_id' => $item->CUSTOMER,
                        'item_number' => $item->ITEMNUM,
                        'material_code' => $item->MATERIAL,
                    ], [
                        'item_type' => $item->ITEMTYPE,
                        'material_description' => $item->MTEXT,
                        'quantity' => $item->QUANTITY,
                        'open_quantity' => $item->OPENQUANTITY,
                        'quantity_unit' => $item->QUNIT,
                        'desired_delivery_date' => $item->DESDLVDATE,
                    ]);
                }
            });
    }

    private function syncOpenQuotations(): void
    {
        $this->info('Syncing OpenQuotations...');

        DB::connection('erp')->table('paulysalt01offerhead')
            ->orderBy('DOCNUM', 'desc')
            ->chunk(200, function ($chunk) {
                foreach ($chunk as $item) {
                    ERPOpenQuotation::updateOrCreate([
                        'document_number' => $item->docnum,
                        'customer_id' => $item->customer,
                    ], [
                        'customer_name' => $item->name1,
                        'gross_amount' => $item->gross,
                        'total_discount_amount' => $item->totdiscamnt,
                        'grand_total' => $item->grandtotal,
                        'sales_department' => $item->saldept,
                        'currency' => $item->currency,
                        'valid_from' => $item->validfrom,
                        'valid_until' => $item->validuntil,
                    ]);
                }
            });

        DB::connection('erp')->table('paulysalt01offeritem')
            ->orderBy('DOCNUM', 'desc')
            ->chunk(200, function ($chunk) {
                $docNums = $chunk->pluck('DOCNUM')->unique();

                $openQuotations = ERPOpenQuotation::query()->whereIn('document_number', $docNums)
                    ->get()
                    ->keyBy('document_number');

                foreach ($chunk as $item) {
                    $openQuotation = $openQuotations
                        ->where('document_number', $item->DOCNUM)
                        ->first();

                    if (!$openQuotation) {
                        $this->warn('ERPOpenQuotation not found for document number: ' . $item->DOCNUM);
                        continue;
                    }

                    ERPOpenQuotationItem::updateOrCreate([
                        'erp_open_quotation_id' => $openQuotation->id,
                        'item_number' => $item->ITEMNUM,
                        'material_code' => $item->MATERIAL,
                    ], [
                        'item_type' => $item->ITEMTYPE,
                        'material_description' => $item->MTEXT,
                        'quantity' => $item->QUANTITY,
                        'quantity_unit' => $item->QUNIT,
                        'gross_amount' => $item->GROSS,
                        'desired_delivery_date' => $item->DESDLVDATE,
                    ]);
                }
            });
    }
}
