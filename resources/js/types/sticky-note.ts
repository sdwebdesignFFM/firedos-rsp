import { User } from './User';

export type StickyNoteType = 'news' | 'note';

export interface StickyNote {
    id: string;
    board_id: string;
    parent_id: string;
    user_id: string;
    user?: User;
    locale: string;
    image_url: string;
    title: string;
    body: string;
    is_pinned: boolean;
    is_public: boolean;
    color: string;
    type: StickyNoteType;
    created_at: string;
    created_at_for_humans: string;
    updated_at: string;
}
