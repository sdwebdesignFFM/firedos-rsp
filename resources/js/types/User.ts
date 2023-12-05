import { LocaleType } from './locale-type';
import { UserSetting } from './user-setting';

export interface User {
    id: number;
    name: string;
    email: string;
    locale: LocaleType;
    email_verified_at: string;
    user_settings?: UserSetting[];
    used_storage_volume: number;
    created_at: string;
}
