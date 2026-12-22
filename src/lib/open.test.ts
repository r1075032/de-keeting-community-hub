import { describe, expect, it } from 'vitest';
import { openingOn, status } from './open';
import { epcQr, parseAmount } from './gift';

// Tijden met +01:00 of +02:00, zodat de test overal hetzelfde geeft.
describe('openingsuren', () => {
  it('is open op vrijdagvoormiddag', () => {
    expect(status(new Date('2026-12-18T10:00:00+01:00'))).toMatchObject({ open: true, title: 'Nu open tot 13.30 uur', detail: 'Warme maaltijd, €3' });
  });
  it('sluit stipt om 13.30 uur', () => {
    expect(status(new Date('2026-12-18T13:29:00+01:00')).open).toBe(true);
    expect(status(new Date('2026-12-18T13:30:00+01:00')).open).toBe(false);
  });
  it('kondigt de opening van vandaag aan', () => {
    expect(status(new Date('2026-12-28T07:00:00+01:00')).title).toBe('Vandaag open vanaf 9.00 uur');
  });
  it('slaat kerstavond en Kerstmis over', () => {
    expect(status(new Date('2026-12-23T15:00:00+01:00')).title).toBe('Zondag open vanaf 9.00 uur');
  });
  it('zegt morgen als het morgen is', () => {
    expect(status(new Date('2026-12-27T15:00:00+01:00')).title).toBe('Morgen open vanaf 9.00 uur');
  });
  it('kent het Repair Café enkel op de eerste zaterdag', () => {
    expect(openingOn({ year: 2026, month: 12, day: 5 })?.what).toBe('Repair Café');
    expect(openingOn({ year: 2026, month: 12, day: 12 })).toBeNull();
  });
  it('is op zondag enkel in de winter open', () => {
    expect(openingOn({ year: 2026, month: 12, day: 6 })?.what).toBe('Winteropening');
    expect(openingOn({ year: 2027, month: 6, day: 6 })).toBeNull();
  });
  it('rekent met de tijd in Mechelen, ook in de zomer', () => {
    expect(status(new Date('2027-07-05T07:30:00Z')).open).toBe(true);
    expect(status(new Date('2027-07-05T06:30:00Z')).open).toBe(false);
  });
});

describe('gift', () => {
  it('leest bedragen met een komma', () => {
    expect(parseAmount('12,50')).toBe(12.5);
    expect(parseAmount('12.5')).toBe(12.5);
  });
  it('weigert ongeldige bedragen', () => {
    for (const s of ['', '0', '-5', 'abc', '1,2,3', '12,345', '20000']) expect(parseAmount(s)).toBeNull();
  });
  it('maakt een geldige betaalcode', () => {
    expect(epcQr(25).split('\n')).toEqual(['BCD', '002', '1', 'SCT', '', 'De Keeting vzw', 'BE86001256125950', 'EUR25.00', '', '', 'Gift']);
  });
});
