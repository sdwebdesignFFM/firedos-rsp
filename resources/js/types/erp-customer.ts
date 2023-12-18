export interface ErpCustomer {
    id: number;
    company_name: string;
    additional_information?: string;
    zip_code: string;
    city: string;
    country: string;
    currency: string;
    is_active: boolean;
}
