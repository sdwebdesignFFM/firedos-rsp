import { User } from './User';
import { Like } from './likes';

export interface Comment {
    id: number;
    user_id: number;
    parent_id: number | null;
    user?: User;
    body: string;
    is_public: boolean;
    likes: Like[];
    replies: Comment[];
    created_at: string;
    created_at_for_humans: string;
    updated_at: string;
}
