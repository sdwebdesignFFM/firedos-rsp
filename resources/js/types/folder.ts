import { Breadcrumb } from './breadcrumb';
import { File } from './file';
import { Share } from './share';
import { User } from './user';

export interface Folder {
    id: string;
    name: string;
    onedrive_id?: string;
    breadcrumbs: Breadcrumb[];
    parent_id: string | null;
    owner_id: number;
    owner?: User;
    children: Folder[];
    files: File[];
    shares: Share[];
    can_write_by_user: boolean;
    can_delete_by_user: boolean;
    created_at: string;
    updated_at: string;
}
