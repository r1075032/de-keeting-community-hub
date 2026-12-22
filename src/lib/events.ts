// Bron: www.dekeeting.be, december 2026. Voorbije activiteiten verdwijnen vanzelf.
import { addDays, mechelen, openingOn, type Day } from './open';

export interface KeetingEvent {
  date: Day;
  title: string;
  time: string;
  note: string;
}

const EVENTS: KeetingEvent[] = [
  { date: { year: 2027, month: 1, day: 15 }, title: 'Nieuwjaarsbingo', time: '14.00 tot 16.30 uur', note: 'Schrijf je in ten laatste op vrijdag 8 januari.' },
  { date: { year: 2027, month: 1, day: 18 }, title: 'Kookles: samen cake bakken', time: 'Vraag het uur aan het onthaal', note: 'Inschrijven is verplicht. Er is plaats voor 15 mensen.' },
  { date: { year: 2027, month: 1, day: 22 }, title: 'Nieuwjaarsreceptie', time: '11.00 tot 16.00 uur', note: 'Met een hapje, een drankje en slam poetry. Iedereen is welkom.' },
  { date: { year: 2027, month: 2, day: 26 }, title: 'Casinonamiddag', time: '14.00 tot 16.30 uur', note: 'Schrijf je in ten laatste op vrijdag 19 februari.' },
];

const key = (d: Day) => d.year * 10000 + d.month * 100 + d.day;

export function upcoming(now: Date): KeetingEvent[] {
  const { date: today } = mechelen(now);
  let repair = today;
  while (openingOn(repair)?.what !== 'Repair Café') repair = addDays(repair, 1);
  return [
    ...EVENTS.filter((e) => key(e.date) >= key(today)),
    { date: repair, title: 'Repair Café', time: '9.30 tot 12.00 uur', note: 'Laat kledij, een fiets of klein elektro gratis herstellen.' },
  ].sort((a, b) => key(a.date) - key(b.date));
}
