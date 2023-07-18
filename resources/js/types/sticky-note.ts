import { User } from './User';
import { Comment } from './comment';
import { Like } from './likes';

export type StickyNoteType = 'news' | 'note';

export interface StickyNote {
    id: number;
    board_id: number;
    parent_id: number;
    user_id: number;
    user?: User;
    locale: string;
    image_url: string;
    title: string;
    body: string;
    is_pinned: boolean;
    is_public: boolean;
    color: string;
    type: StickyNoteType;
    comments?: Comment[];
    likes?: Like[];
    created_at: string;
    created_at_for_humans: string;
    updated_at: string;
}
