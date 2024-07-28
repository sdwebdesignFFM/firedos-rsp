import { User } from './user';

export interface MessageRead {
    id?: number;
    message_id: number;
    user_id: number;
    read_at: string | null;
    created_at: string;
}

export interface Message {
    id: number;
    body: string;
    messageReads: MessageRead[];
    sender: User;
    created_at: string;
    created_at_human: string;
}
