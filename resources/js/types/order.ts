import { User } from './User';
import { Address } from './address';
import { OrderItem } from './order-items';

export interface Order {
    id: number;
    userId: number;
    user?: User;
    totalPrice: number;
    status: string;
    orderItems: OrderItem[];
    billingAddress?: Address;
    shippingAddress?: Address;
    orderedAt: string;
    createdAt: string;
    updatedAt: string;
}
