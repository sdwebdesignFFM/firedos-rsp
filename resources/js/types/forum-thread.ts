import { ForumCategory } from './forum-category';
import { ForumPost } from './forum-posts';
import { User } from './user';

export interface ForumThread {
    id: number;
    forum_category_id: number;
    category?: ForumCategory;
    title: string;
    body: string;
    strippedBody: string;
    posts?: ForumPost[];
    posts_count?: number;
    likes_count?: number;
    latest_post?: ForumPost;
    user_id: number;
    user?: User;
    isFollowing: boolean;
    is_solved_at: string;
    solution_id?: number;
    pinned_at: string;
    view_count: number;
    published_at: string | null;
    created_at: string;
    updated_at: string;
}
