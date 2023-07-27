import { LocaleType } from './locale-type';

export interface Translation {
    id: number;
    translatable_id: number;
    translatable_type: string;
    locale: LocaleType;
    field: string;
    content: string;
    created_at: string;
    updated_at: string;
}
