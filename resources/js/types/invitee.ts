export type InvitationStatus = 'pending' | 'accepted' | 'declined';

export interface Invitee {
    id: number;
    email: string;
    name: string;
    invitation_status?: InvitationStatus;
    created_at: string;
    updated_at: string;
}
