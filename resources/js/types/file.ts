export interface File {
    id: number;
    folder_id: number;
    user_id: number;
    name: string;
    path: string;
    mime_type: string;
    size: number;
    extension: string;
    deleted_at: string;
    created_at: string;
    updated_at: string;
}
