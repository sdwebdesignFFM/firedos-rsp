import { User } from './User';
import { Breadcrumb } from './breadcrumb';
import { File } from './file';
import { Share } from './share';

export interface Folder {
    id: string;
    name: string;
    breadcrumbs: Breadcrumb[];
    parent_id: number;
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
