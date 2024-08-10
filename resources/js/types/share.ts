import { ExternalUser } from './external-user';
import { Group } from './group';
import { User } from './user';

export type SharePermission = 'read' | 'write' | 'delete';

export interface Share {
    id: number;
    shareable_id: number;
    shareable_type: string;
    owner_id: number;
    shared_with_id?: number;
    shared_with_user?: User;
    group_id?: number;
    shared_with_group?: Group;
    external_user_id?: number;
    shared_with_external_user?: ExternalUser;
    permission: SharePermission;
    expires_at?: string;
    created_at: string;
    updated_at: string;
}
