import { Link } from 'react-router';
import koken from '../assets/koken.webp';

const GROEPEN = [
  ['Kookgroep', 'Je maakt soep op donderdag of de warme maaltijd op vrijdag, en helpt bij grote etentjes zoals de zomerbarbecue.'],
  ['Ontmoetingsruimte', 'Je zorgt voor koffie, thee, brood en gezelligheid. Je helpt ook bij activiteiten zoals bingo en een dartstornooi.'],
  ['Kledinghoek', 'Je helpt bij de gratis kledij, op maandag, donderdag of vrijdag van 10 tot 12 uur.'],
  ['Repair Café', 'Je herstelt samen met bezoekers kledij, fietsen of klein elektro, elke eerste zaterdag van de maand.'],
  ['Themawerking', 'Je denkt mee over een probleem dat mensen in armoede raakt en over oplossingen voor het beleid.'],
];

export function Vrijwilligers() {
  return (
    <>
      <section className="wrap block split">
        <div>
          <h1>Word vrijwilliger</h1>
          <p className="lead">Zonder vrijwilligers geen soep, geen koffie en geen kledinghoek. Kies wat bij je past.</p>
          <p className="actions">
            <a className="btn" href="mailto:info@dekeeting.be?subject=Ik%20wil%20vrijwilliger%20worden">Mail ons</a>
            <a className="btn btn-line" href="tel:+3215270925">Bel 015 27 09 25</a>
          </p>
        </div>
        <img src={koken} alt="Mensen koken samen in een grote keuken" width="800" height="600" />
      </section>
      <section className="mist">
        <div className="wrap block">
          <h2>In deze werkgroepen kan je helpen</h2>
          <dl className="rows two">
            {GROEPEN.map(([title, text]) => <div key={title}><dt>{title}</dt><dd>{text}</dd></div>)}
          </dl>
        </div>
      </section>
      <section className="wrap block">
        <h2>Ben je zelf bezoeker?</h2>
        <p>Ook dan kan je meehelpen. We kijken samen naar wat je graag doet en waar je goed in bent.</p>
        <p className="actions"><Link className="btn btn-line" to="/contact">Stel je vraag</Link></p>
      </section>
    </>
  );
}
