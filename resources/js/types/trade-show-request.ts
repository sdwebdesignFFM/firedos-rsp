export interface TradeShowRequest {
    id?: number;
    first_name: string;
    last_name: string;
    email: string;
    trade_show_name: string;
    location: string;
    starts_at: string;
    ends_at: string;
    exhibits_details: string;
    tools_needed: string;
    shipping_method: string;
    banners: {
        type: string;
        quantity: number;
    }[];
    rollups: {
        type: string;
        quantity: number;
    }[];
    brochures: {
        type: string;
        quantity: number;
    }[];
    flyers: {
        type: string;
        quantity: number;
    }[];
    giveaways: {
        type: string;
        quantity: number;
    }[];
    documentation_stands: {
        type: string;
        quantity: number;
    }[];
    brochure_stand_needed: boolean;
    additional_equipment: string;
    exhibitor_pass_names: {
        name: string;
        email: string;
    }[];
    parking_tickets_quantity: number;
    created_at?: string;
}
