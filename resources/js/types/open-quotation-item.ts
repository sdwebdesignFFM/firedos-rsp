export interface OpenQuotationItem {
    id: number;
    open_quotation_id: number;
    item_number: number;
    item_type: string;
    material_code: string;
    material_description: string;
    quantity: number;
    quantity_unit: string;
    gross_amount: string;
    desired_delivery_date: string;
}
