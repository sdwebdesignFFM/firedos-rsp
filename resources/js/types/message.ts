import { User } from './user';

export interface Message {
    id: number;
    body: string;
    read_at: string;
    sender: User;
}
