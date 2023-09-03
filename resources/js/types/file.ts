import { Share } from './share';

export interface File {
    id: number;
    folder_id: number;
    owner_id: number;
    name: string;
    path: string;
    signed_url?: string;
    mime_type: string;
    size: number;
    extension: string;
    shares: Share[];
    deleted_at: string;
    created_at: string;
    updated_at: string;
}
