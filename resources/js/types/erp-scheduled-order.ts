import { ErpCustomer } from '@models/erp-customer';
import { ERPScheduledOrderItem } from '@models/erp-scheduled-order-item';

export interface ERPScheduledOrder {
    id: number;
    customer_id: string;
    customer?: ErpCustomer;
    document_number: string;
    document_type: string;
    valid_from: string;
    total_amount: number;
    country: string;
    sales_department: string;
    department_name: string;
    contact_number: string;
    email: string;
    items: ERPScheduledOrderItem[];
}
