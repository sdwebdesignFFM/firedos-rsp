import { File } from './file';
import { ProductCategory } from './productCategory';

export interface Product {
    id?: number;
    category_id?: number;
    productCategories?: ProductCategory[];
    name: string;
    description: string;
    featured_image?: string;
    gallery_images?: string[];
    price: number;
    quantity: number;
    is_internal: boolean;
    is_digital: boolean;
    file_id?: number;
    file?: File;
    published_at?: string;
    created_at: string;
    updated_at: string;
}
