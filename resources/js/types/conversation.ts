import { User } from './User';
import { Message } from './message';

export interface Conversation {
    id: number;
    messages: Message[];
    latestMessage?: Message;
    participants: User[];
    created_at: string;
    updated_at: string;
    updated_at_human: string;
}
