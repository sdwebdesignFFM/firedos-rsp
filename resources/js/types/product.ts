import { ProductCategory } from './productCategory';

export interface Product {
    id: number;
    category_id?: number;
    productCategories?: ProductCategory[];
    name: string;
    description: string;
    featured_image?: string;
    gallery_images?: any[];
    price: number;
    quantity: number;
    created_at: string;
    updated_at: string;
}
