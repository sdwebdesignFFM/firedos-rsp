import { Folder } from '@models/folder';

export interface OneDriveSync {
    id: number;
    folderName: string;
    folder?: Folder;
    path: string;
    syncStatus: string;
    lastSyncedAt: string;
}
