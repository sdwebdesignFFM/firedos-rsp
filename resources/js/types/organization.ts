import { User } from '@models/user';
import { Address } from './address';
import { ErpCustomer } from '@models/erp-customer';
import { OrganizationBudget } from '@models/organization-budget';

export interface Organization {
    id: number;
    name: string;
    erp_id: string;
    customer?: ErpCustomer;
    additional_information?: string;
    billingAddress?: Address;
    shippingAddress?: Address;
    users?: User[];
    organizationBudgetForCurrentYear?: OrganizationBudget;
    organizationBudgets?: OrganizationBudget[];
    created_at: string;
}
