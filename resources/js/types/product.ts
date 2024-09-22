import { File } from './file';
import { Media } from './media';
import { ProductCategory } from './productCategory';

export interface Product {
    id?: number;
    erp_id?: string;
    productCategories?: ProductCategory[];
    name: string;
    description: string;
    featured_image?: Media;
    gallery_images?: Media[];
    price: number;
    quantity: number;
    is_internal: boolean;
    is_digital: boolean;
    file_id?: number;
    file?: File;
    published_at?: string;
    digitalProductDownloadLink?: string;
    created_at: string;
    updated_at: string;
}
