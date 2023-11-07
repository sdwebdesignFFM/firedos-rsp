import { LocaleType } from './locale-type';

export interface User {
    id: number;
    name: string;
    email: string;
    locale: LocaleType;
    email_verified_at: string;
    used_storage_volume: number;
    created_at: string;
}
