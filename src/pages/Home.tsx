import { useEffect, useState } from 'react';
import { Link } from 'react-router';
import ontmoeten from '../assets/ontmoeten.webp';
import { mechelen, status, weekday } from '../lib/open';

const WEEK = [
  { day: 1, name: 'Maandag', time: '9.00 tot 13.30 uur', what: 'Brood met beleg', price: '€1' },
  { day: 4, name: 'Donderdag', time: '9.00 tot 13.30 uur', what: 'Brood, beleg en soep', price: '€1' },
  { day: 5, name: 'Vrijdag', time: '9.00 tot 13.30 uur', what: 'Warme maaltijd', price: '€3' },
  { day: 6, name: 'Eerste zaterdag', time: '9.30 tot 12.00 uur', what: 'Repair Café', price: 'Gratis' },
  { day: 0, name: 'Zondag, in de winter', time: '9.00 tot 12.00 uur', what: 'Enkel ontmoetingsruimte', price: '' },
];

export function Home() {
  const [now, setNow] = useState(() => new Date());
  useEffect(() => {
    const timer = setInterval(() => setNow(new Date()), 30_000);
    return () => clearInterval(timer);
  }, []);
  const state = status(now);
  const { date } = mechelen(now);
  const today = weekday(date);

  return (
    <>
      <section className="wrap hero">
        <div className="bubble">
          <h1>Kom binnen, iedereen is welkom</h1>
          <p className="status"><strong>{state.title}</strong>{state.detail && <span>{state.detail}</span>}</p>
          <p>Kroonstraat 64-66, Mechelen. Je hoeft geen afspraak te maken.</p>
        </div>
        <div className="week">
          <h2>Wanneer zijn we open?</h2>
          <ul>
            {WEEK.map((d) => (
              <li key={d.day} className={d.day === today && (today !== 6 || date.day <= 7) ? 'today' : undefined}>
                <strong>{d.name}</strong><span>{d.time}</span><span>{d.what}</span><b>{d.price}</b>
              </li>
            ))}
          </ul>
          <p className="small">Eet je vrijdag mee? Schrijf je in ten laatste op donderdag om 13.30 uur. Gesloten op 24 en 25 december.</p>
        </div>
      </section>

      <section className="mist">
        <div className="wrap block">
          <h2>Bij De Keeting vind je</h2>
          <ul className="offers">
            <li><strong>Eten</strong>een broodmaaltijd of een warme maaltijd</li>
            <li><strong>Kledij</strong>gratis, voor volwassenen en kinderen</li>
            <li><strong>Een douche</strong>gratis, met handdoek en toiletgerief</li>
            <li><strong>Een wasmachine</strong>en een droogkast</li>
            <li><strong>Wifi en computers</strong>om iets op te zoeken of te ontspannen</li>
            <li><strong>Een babbel</strong>met een tas koffie of thee erbij</li>
          </ul>
          <p className="actions"><Link className="btn" to="/hulp-diensten">Bekijk alle diensten</Link></p>
        </div>
      </section>

      <section className="wrap block split">
        <img src={ontmoeten} alt="Mensen drinken samen koffie aan een ronde tafel" width="800" height="600" />
        <div>
          <h2>We luisteren en zoeken mee</h2>
          <p>De Keeting is een vereniging waar armen het woord nemen. Je kan hier je verhaal kwijt. Heb je hulp nodig, dan zoeken we samen de juiste dienst of organisatie.</p>
          <p>Wat we van bezoekers horen, brengen we ook naar het beleid. Zo werken we mee aan oplossingen voor armoede in Mechelen.</p>
          <p className="actions"><Link className="btn btn-line" to="/vrijwilligers">Help mee als vrijwilliger</Link></p>
        </div>
      </section>

      <Gift />
    </>
  );
}

export function Gift() {
  return (
    <section className="red">
      <div className="wrap block gift">
        <h2>Steun De Keeting</h2>
        <p>Met een gift helpen we mensen aan een maaltijd, kledij en een warme plek.</p>
        <Link className="btn btn-white" to="/doneren">Doe een gift</Link>
      </div>
    </section>
  );
}
