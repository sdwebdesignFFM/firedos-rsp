import { Media } from '@models/media';
import { User } from '@models/user';
import { Address } from './address';
import { OrderItem } from './order-items';

export type OrderStatus =
    | 'draft'
    | 'confirmed'
    | 'pending'
    | 'accepted'
    | 'declined'
    | 'processing'
    | 'shipped'
    | 'discarded'
    | 'cancelled';

export const orderStatuses: { value: OrderStatus; label: string }[] = [
    { value: 'draft', label: 'Draft' },
    { value: 'confirmed', label: 'Order Placed' },
    { value: 'pending', label: 'Pending' },
    { value: 'accepted', label: 'Accepted Offer' },
    { value: 'declined', label: 'Declined Offer' },
    { value: 'processing', label: 'Processing' },
    { value: 'shipped', label: 'Shipped' },
    { value: 'discarded', label: 'Discarded' },
    { value: 'cancelled', label: 'Cancelled' },
];

export interface Order {
    id: number;
    userId: number;
    user?: User;
    totalPrice: number;
    discount?: number;
    shippingCost: number;
    status: OrderStatus;
    orderItems: OrderItem[];
    billingAddress?: Address;
    shippingAddress?: Address;
    offerFiles?: Media[];
    orderConfirmationFiles?: Media[];
    declineReason?: string;
    orderedAt: string;
    createdAt: string;
    updatedAt: string;
}
