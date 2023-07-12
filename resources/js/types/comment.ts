import { User } from './User';

export interface Comment {
    id: number;
    user_id: number;
    parent_id: number | null;
    user?: User;
    body: string;
    is_public: boolean;
    created_at: string;
    created_at_for_humans: string;
    updated_at: string;
}
