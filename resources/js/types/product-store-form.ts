import { Media } from './media';
import { Product } from './product';

export interface ProductStoreForm extends Omit<Product, 'created_at' | 'updated_at'> {
    categoryIds: number[];
    temporary_featured_image?: Media;
    temporary_gallery_images: Media[];
    removed_image_ids: number[];
}
