import { ForumThread } from './forum-thread';
import { Like } from './likes';
import { User } from './user';

export interface ForumPost {
    id: number;
    user_id: number;
    parent_id?: number;
    parent?: ForumPost;
    replies?: ForumPost[];
    user?: User;
    forum_thread_id: number;
    thread?: ForumThread;
    body: string;
    likes?: Like[];
    created_at: string;
    updated_at: string;
}
