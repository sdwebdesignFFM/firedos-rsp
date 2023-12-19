import { LocaleType } from './locale-type';
import { Organization } from './organization';
import { Role } from './role';
import { UserSetting } from './user-setting';

export interface User {
    id: number;
    organization_id: number;
    organization?: Organization;
    name: string;
    email: string;
    role: Role;
    permissions: string[];
    locale: LocaleType;
    email_verified_at: string;
    user_settings?: UserSetting[];
    used_storage_volume: number;
    created_at: string;
}
