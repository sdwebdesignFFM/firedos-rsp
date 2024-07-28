import { User } from './user';

export interface Group {
    id: number;
    name: string;
    users?: User[];
    users_count?: number;
}
