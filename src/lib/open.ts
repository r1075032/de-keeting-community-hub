// Openingsuren voor bezoekers. Bron: www.dekeeting.be, december 2026.

export interface Opening {
  from: string;
  to: string;
  what: string;
  meal?: string;
  price?: string;
}

/** 0 = zondag, zoals in Date.getDay(). */
const WEEK: Record<number, Opening> = {
  1: { from: '9.00', to: '13.30', what: 'Ontmoetingsruimte', meal: 'Brood met beleg', price: '€1' },
  4: { from: '9.00', to: '13.30', what: 'Ontmoetingsruimte', meal: 'Brood, beleg en soep', price: '€1' },
  5: { from: '9.00', to: '13.30', what: 'Ontmoetingsruimte', meal: 'Warme maaltijd', price: '€3' },
};
const REPAIR: Opening = { from: '9.30', to: '12.00', what: 'Repair Café' };
const WINTER: Opening = { from: '9.00', to: '12.00', what: 'Winteropening' };

/** Winteropening op zondag. Bekend: vanaf november. Einde (februari) laten bevestigen. */
const WINTER_MONTHS = [11, 12, 1, 2];
/** Dagen waarop De Keeting gesloten is, als maand-dag. */
const CLOSED = ['12-24', '12-25', '1-1'];

export interface Day {
  year: number;
  month: number;
  day: number;
}

export function weekday({ year, month, day }: Day): number {
  return new Date(Date.UTC(year, month - 1, day)).getUTCDay();
}

export function addDays({ year, month, day }: Day, n: number): Day {
  const d = new Date(Date.UTC(year, month - 1, day + n));
  return { year: d.getUTCFullYear(), month: d.getUTCMonth() + 1, day: d.getUTCDate() };
}

export function openingOn(date: Day): Opening | null {
  if (CLOSED.includes(`${date.month}-${date.day}`)) return null;
  const wd = weekday(date);
  if (wd === 6) return date.day <= 7 ? REPAIR : null;
  if (wd === 0) return WINTER_MONTHS.includes(date.month) ? WINTER : null;
  return WEEK[wd] ?? null;
}

const minutes = (time: string) => {
  const [h, m] = time.split('.').map(Number);
  return h * 60 + m;
};

/** De tijd in Mechelen, ook als het toestel op een andere tijdzone staat. */
export function mechelen(now: Date): { date: Day; minute: number } {
  const parts = Object.fromEntries(
    new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Europe/Brussels', hourCycle: 'h23',
      year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric',
    }).formatToParts(now).map((p) => [p.type, Number(p.value)]),
  );
  return { date: { year: parts.year, month: parts.month, day: parts.day }, minute: parts.hour * 60 + parts.minute };
}

const NAMES = ['zondag', 'maandag', 'dinsdag', 'woensdag', 'donderdag', 'vrijdag', 'zaterdag'];
export const dayName = (d: Day) => NAMES[weekday(d)];

export interface Status {
  open: boolean;
  title: string;
  detail: string;
}

export function status(now: Date): Status {
  const { date, minute } = mechelen(now);
  const today = openingOn(date);
  const describe = (o: Opening) => (o.meal ? `${o.meal}, ${o.price}` : o.what);
  if (today && minute >= minutes(today.from) && minute < minutes(today.to)) {
    return { open: true, title: `Nu open tot ${today.to} uur`, detail: describe(today) };
  }
  if (today && minute < minutes(today.from)) {
    return { open: false, title: `Vandaag open vanaf ${today.from} uur`, detail: describe(today) };
  }
  for (let i = 1; i <= 14; i++) {
    const next = addDays(date, i);
    const opening = openingOn(next);
    if (opening) {
      const when = i === 1 ? 'Morgen' : dayName(next).replace(/^./, (c) => c.toUpperCase());
      return { open: false, title: `${when} open vanaf ${opening.from} uur`, detail: describe(opening) };
    }
  }
  return { open: false, title: 'Bel ons voor de openingsuren', detail: '' };
}
