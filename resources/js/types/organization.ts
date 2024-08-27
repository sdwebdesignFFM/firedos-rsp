import { User } from '@models/user';
import { Address } from './address';

export interface Organization {
    id: number;
    name: string;
    erp_id: string;
    additional_information?: string;
    billingAddress?: Address;
    shippingAddress?: Address;
    users?: User[];
    created_at: string;
}
