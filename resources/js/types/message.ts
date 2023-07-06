import { User } from './User';

export interface Message {
    id: number;
    body: string;
    read_at: string;
    sender: User;
    created_at: string;
    created_at_human: string;
}
