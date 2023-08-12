import { File } from './file';
import { Share } from './share';

export interface Folder {
    id: number;
    name: string;
    virtual_path: string;
    parent_id: number;
    user_id: number;
    children: Folder[];
    files: File[];
    shares: Share[];
    created_at: string;
    updated_at: string;
}
