export function useCurrency() {
    const formatCurrency = (value: number, currency: string = 'EUR', locale: string = 'de-DE') => {
        return new Intl.NumberFormat(locale, { style: 'currency', currency }).format(value);
    };

    return {
        formatCurrency,
    };
}
