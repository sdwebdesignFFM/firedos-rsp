import { LocaleType } from '../types/locale-type';

export function getLocaleLabel(locale: LocaleType) {
    switch (locale) {
        case 'EN':
            return 'English';
        case 'FR':
            return 'Français';
        case 'ES':
            return 'Español';
        case 'DE':
            return 'Deutsch';
        case 'IT':
            return 'Italiano';
        default:
            return 'English';
    }
}
