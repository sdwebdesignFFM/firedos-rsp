import { ForumThread } from './forum-thread';

export interface ForumCategory {
    id: number;
    threads?: ForumThread[];
    title: string;
    slug: string;
    description: string;
    created_at: string;
    updated_at: string;
}
