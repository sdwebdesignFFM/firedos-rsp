import { User } from './User';

export type SharePermission = 'read' | 'write' | 'delete';

export interface Share {
    id: number;
    shareable_id: number;
    shareable_type: string;
    owner_id: number;
    shared_with_id?: number;
    shared_with_user?: User;
    group_id?: number;
    group?: any;
    external_user_id?: number;
    permission: SharePermission;
    expires_at?: string;
    created_at: string;
    updated_at: string;
}
