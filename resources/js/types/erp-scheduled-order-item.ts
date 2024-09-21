export interface ERPScheduledOrderItem {
    id: number;
    erp_scheduled_order_id: number;
    document_type: string;
    item_number: string;
    item_type: string;
    material_code: string;
    material_description: string;
    quantity: number;
    quantity_unit: string;
    gross_amount: number;
    desired_delivery_date: string;
}
