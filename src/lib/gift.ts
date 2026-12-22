export const IBAN = 'BE86 0012 5612 5950';

/** Leest "12,50" of "12.50". Geeft null als het bedrag niet kan. */
export function parseAmount(text: string): number | null {
  if (!/^\d{1,5}([.,]\d{1,2})?$/.test(text.trim())) return null;
  const amount = Number(text.trim().replace(',', '.'));
  return amount > 0 && amount <= 10000 ? amount : null;
}

/** Betaalcode volgens de Europese standaard (EPC069-12), voor bank-apps. */
export function epcQr(amount: number): string {
  return ['BCD', '002', '1', 'SCT', '', 'De Keeting vzw', IBAN.replace(/ /g, ''), `EUR${amount.toFixed(2)}`, '', '', 'Gift'].join('\n');
}
