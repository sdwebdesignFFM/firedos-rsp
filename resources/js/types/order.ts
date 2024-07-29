import { Media } from '@models/media';
import { User } from '@models/User';
import { Address } from './address';
import { OrderItem } from './order-items';

export type OrderStatus =
    | 'draft'
    | 'pending'
    | 'confirmed'
    | 'declined'
    | 'processed'
    | 'shipped'
    | 'delivered'
    | 'cancelled'
    | 'returned'
    | 'refunded'
    | 'discarded';

export const orderStatuses: { value: OrderStatus; label: string }[] = [
    { value: 'draft', label: 'Draft' },
    { value: 'pending', label: 'Pending' },
    { value: 'confirmed', label: 'Confirmed' },
    { value: 'declined', label: 'Declined Offer' },
    { value: 'processed', label: 'Processed' },
    { value: 'shipped', label: 'Shipped' },
    { value: 'delivered', label: 'Delivered' },
    { value: 'cancelled', label: 'Cancelled' },
    { value: 'returned', label: 'Returned' },
    { value: 'refunded', label: 'Refunded' },
    { value: 'discarded', label: 'Discarded' },
];

export interface Order {
    id: number;
    userId: number;
    user?: User;
    totalPrice: number;
    shippingCost: number;
    status: OrderStatus;
    orderItems: OrderItem[];
    billingAddress?: Address;
    shippingAddress?: Address;
    offerFiles?: Media[];
    declineReason?: string;
    orderedAt: string;
    createdAt: string;
    updatedAt: string;
}
