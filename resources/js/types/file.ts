import { Share } from './share';
import { User } from './user';

export interface File {
    id: number;
    folder_id: number;
    owner_id: number;
    onedrive_id?: string;
    owner?: User;
    name: string;
    path: string;
    thumbnail_path?: string;
    thumbnail_url?: string;
    signed_url?: string;
    can_write_by_user: boolean;
    can_delete_by_user: boolean;
    mime_type: string;
    size: number;
    extension: string;
    shares: Share[];
    deleted_at: string;
    created_at: string;
    updated_at: string;
}
