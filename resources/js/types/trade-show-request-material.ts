import { Media } from '@models/media';

export interface TradeShowRequestMaterial {
    id: number;
    name: string;
    type: 'exhibit' | 'banner' | 'roll-up' | 'brochure' | 'flyer' | 'giveaway' | 'further_equipment';
    type_label: string;
    material_number: string;
    image: Media;
}
