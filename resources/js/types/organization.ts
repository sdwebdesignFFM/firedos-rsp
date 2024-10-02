import { User } from '@models/user';
import { Address } from './address';
import { ErpCustomer } from '@models/erp-customer';

export interface Organization {
    id: number;
    name: string;
    erp_id: string;
    customer?: ErpCustomer;
    additional_information?: string;
    billingAddress?: Address;
    shippingAddress?: Address;
    users?: User[];
    created_at: string;
}
