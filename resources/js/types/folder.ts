import { File } from './file';

export interface Folder {
    id: number;
    name: string;
    virtual_path: string;
    parent_id: number;
    user_id: number;
    children: Folder[];
    files: File[];
    created_at: string;
    updated_at: string;
}
