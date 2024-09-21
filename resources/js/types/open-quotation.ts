import { OpenQuotationItem } from '@models/open-quotation-item';

export interface OpenQuotation {
    id: number;
    document_number: string;
    items: OpenQuotationItem[];
    customer_id: string;
    customer_name: string;
    gross_amount: string;
    total_discount_amount: string;
    grand_total: string;
    sales_department: string;
    currency: string;
    valid_from: string;
    valid_until: string;
    valid_until_for_humans: string;
}
