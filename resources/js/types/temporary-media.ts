import { Media } from './media';

export interface TemporaryMedia {
    id: number;
    media?: Media[];
    created_at: string;
    updated_at: string;
}
