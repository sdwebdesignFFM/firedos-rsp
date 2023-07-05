import { User } from './User';
import { ForumThread } from './forum-thread';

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
    created_at: string;
    updated_at: string;
}
