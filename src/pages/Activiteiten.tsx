import { Link } from 'react-router';
import koken from '../assets/koken.webp';
import repair from '../assets/repair.webp';
import { upcoming } from '../lib/events';
import { dayName } from '../lib/open';

const MONTHS = ['jan', 'feb', 'mrt', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'dec'];

export function Activiteiten() {
  return (
    <>
      <section className="wrap block">
        <h1>Activiteiten</h1>
        <p className="lead">Samen eten, spelen, leren en herstellen. Inschrijven doe je aan het onthaal of op 015 27 09 25.</p>
        <ol className="agenda">
          {upcoming(new Date()).map((e) => (
            <li key={e.title}>
              <p className="date"><b>{e.date.day}</b>{MONTHS[e.date.month - 1]}</p>
              <div>
                <h2>{e.title}</h2>
                <p><strong>{dayName(e.date).replace(/^./, (c) => c.toUpperCase())}, {e.time.replace(/^Vraag/, 'vraag')}</strong></p>
                <p>{e.note}</p>
              </div>
            </li>
          ))}
        </ol>
      </section>

      <section className="mist">
        <div className="wrap block split">
          <div>
            <h2>Repair Café Mechelen</h2>
            <p>Elke eerste zaterdag van de maand herstellen vrijwilligers en bezoekers samen kapotte spullen: kledij, fietsen en klein elektro. Het is gratis.</p>
            <ul className="ticks">
              <li>Breng je spullen binnen voor 12 uur.</li>
              <li>Je mag één ding per soort laten herstellen.</li>
              <li>Heb je een wisselstuk? Breng het mee.</li>
              <li>We kunnen niet beloven dat alles lukt.</li>
            </ul>
          </div>
          <img src={repair} alt="Mensen herstellen toestellen aan een werktafel, met fietsen aan de muur" width="800" height="600" />
        </div>
      </section>

      <section className="wrap block split">
        <img src={koken} alt="Mensen koken samen in een grote keuken" width="800" height="600" />
        <div>
          <h2>Koken voor elkaar</h2>
          <p>De kookgroep maakt donderdag soep en vrijdag een warme maaltijd. Wil je mee koken? Je hoeft geen ervaring te hebben.</p>
          <p className="actions"><Link className="btn" to="/vrijwilligers">Bekijk de werkgroepen</Link></p>
        </div>
      </section>
    </>
  );
}
