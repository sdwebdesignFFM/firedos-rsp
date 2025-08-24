import { File } from './file';
import { User } from './user';

export type ActivityType = 'upload' | 'share';

// Actor is essentially a subset of User with an additional role
export interface FileFeedActor extends Pick<User, 'id' | 'name' | 'avatar'> {
    role: 'uploader' | 'sharer';
}

// Simplified folder interface - could potentially import from a Folder type if it exists
export interface FileFeedFolder {
    id: string | number;
    name: string;
    path: string;
}

// Permissions specific to file operations
export interface FileFeedPermissions {
    can_download: boolean;
    can_share: boolean;
    can_delete: boolean;
    can_update: boolean;
}

// FileFeedItem extends core File properties and adds feed-specific attributes
export interface FileFeedItem extends Pick<File, 'id' | 'name' | 'extension' | 'mime_type' | 'size' | 'thumbnail_url'> {
    activity_type: ActivityType;
    activity_date: string;
    activity_date_formatted: string;
    actor?: FileFeedActor;
    folder?: FileFeedFolder;
    permissions: FileFeedPermissions;
    download_url: string;
}

export interface FileFeedResponse {
    data: FileFeedItem[];
    meta: {
        has_more: boolean;
        next_cursor?: string;
    };
}
