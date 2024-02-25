import { Address } from './address';

export interface Organization {
    id: number;
    name: string;
    additional_information?: string;
    billingAddress?: Address;
    shippingAddress?: Address;
    created_at: string;
}
