import { User } from './User';
import { OrderItem } from './order-items';

export interface Order {
    id: number;
    userId: number;
    user?: User;
    totalPrice: number;
    status: string;
    orderItems: OrderItem[];
    orderedAt: string;
    createdAt: string;
    updatedAt: string;
}
