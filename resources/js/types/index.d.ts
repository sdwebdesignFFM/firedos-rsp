import { User } from './User';
import { BackendResource } from './backend-resource';
import { Calendar } from './calendar';
import { Conversation } from './conversation';

export type PageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    auth: {
        user: BackendResource<User>;
    };
    permissions: string[];
    flash: {
        message: string;
    };
    calendars: Calendar[];
    conversations: BackendResource<Conversation[]>;
};
