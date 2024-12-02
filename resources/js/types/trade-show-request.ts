export interface TradeShowRequest {
    id?: number;
    first_name: string;
    last_name: string;
    email: string;
    trade_show_name: string;
    location: string;
    starts_at: string;
    ends_at: string;
    exhibits: number[];
    tools: string[];
    shipping_method: string;
    banners: {
        id: number;
        quantity: number;
    }[];
    rollups: {
        id: number;
        quantity: number;
    }[];
    brochures: {
        id: number;
        quantity: number;
    }[];
    flyers: {
        id: number;
        quantity: number;
    }[];
    giveaways: {
        id: number;
        quantity: number;
    }[];
    data_sheet_stands_quantity: number;
    brochure_stand_needed: boolean;
    additional_equipment: string;
    exhibitor_pass_names: {
        name: string;
        email: string;
    }[];
    parking_tickets_quantity: number;
    created_at?: string;
}
