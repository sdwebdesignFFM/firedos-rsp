export interface OrderItem {
    id: number;
    orderId: number;
    productId: number;
    quantity: number;
    priceAtTimeOfPurchase: number;
    createdAt: string;
    updatedAt: string;
}
