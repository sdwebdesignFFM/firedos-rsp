import { User } from './User';
import { BackendResource } from './backend-resource';
import { Conversation } from './conversation';

export type PageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    auth: {
        user: User;
    };
    conversations: BackendResource<Conversation[]>;
};
