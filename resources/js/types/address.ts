export interface Address {
    id: number;
    street: string;
    zip_code: string;
    city: string;
    state?: string;
    country?: string;
    phone?: string;
    email?: string;
}
