import { Folder } from '@models/folder';

export interface OneDriveSync {
    id: number;
    folder?: Folder;
    path: string;
    syncStatus: string;
    lastSyncedAt: string;
}
