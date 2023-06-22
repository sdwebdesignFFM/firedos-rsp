import { Message } from './message';
import { User } from './user';

export interface Conversation {
    id: number;
    messages: Message[];
    participants: User[];
    created_at: string;
    updated_at: string;
    updated_at_human: string;
}
