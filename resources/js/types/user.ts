import { Group } from './group';
import { LocaleType } from './locale-type';
import { Organization } from './organization';
import { Role } from './role';
import { UserSetting } from './user-setting';

export interface User {
    id: number;
    organization_id: number;
    organization?: Organization;
    groups?: Group[];
    name: string;
    email: string;
    role: Role;
    avatar?: string;
    permissions: string[];
    locale: LocaleType;
    timezone: string;
    email_verified_at: string;
    settings?: UserSetting[];
    used_storage_volume: number;
    created_at: string;
    last_login_at: string;
    last_activity_at: string;
    last_login_at_diff?: string;
    last_activity_at_diff?: string;
    has_pending_invitation: boolean;
    gdpr_accepted_at?: string;
}
