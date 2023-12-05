export type UserSettingType = 'hasCollapsedLeftSidebar' | 'getMailForumsOnceADay';

export interface UserSetting {
    id: number;
    user_id: number;
    key: string;
    value: any;
}
