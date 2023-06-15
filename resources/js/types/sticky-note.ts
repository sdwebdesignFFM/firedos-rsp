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
    type: StickyNoteType;
    created_at: string;
    updated_at: string;
}
