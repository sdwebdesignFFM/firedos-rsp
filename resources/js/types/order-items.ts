import { Product } from './product';

export interface OrderItem {
    id: number;
    orderId: number;
    productId: number;
    product?: Product;
    quantity: number;
    priceAtTimeOfPurchase: number;
    createdAt: string;
    updatedAt: string;
}
