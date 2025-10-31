export interface PendingApproval {
    id: number;
    type: 'sticky_note' | 'forum_thread';
    title: string;
    user_name: string;
    board_name?: string;
    category_name?: string;
    created_at: string;
    url: string;
}
