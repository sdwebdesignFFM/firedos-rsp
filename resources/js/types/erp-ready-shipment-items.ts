import { ErpCustomer } from '@models/erp-customer';

export interface ERPReadyShipmentItem {
    id: number;
    customer_id: number;
    document_type: string;
    document_number: string;
    item_number: number;
    item_type: string;
    material_code: string;
    material_description: string;
    quantity: number;
    open_quantity: number;
    quantity_unit: string;
    desired_delivery_date: string;
    erpCustomer?: ErpCustomer;
}
