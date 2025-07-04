import { Organization } from '@models/organization';

export interface ErpCustomer {
    id: string;
    customer_id: string;
    organization?: Organization;
    name: string;
    additional_information: string;
    zip_code: string;
    city: string;
    country: string;
    currency: string;
    sales_department: string;
    is_active: boolean;
}
