import { Link } from 'react-router';
import kledij from '../assets/kledij.webp';

const DIENSTEN = [
  ['Maaltijden', '€1 of €3', 'Maandag eten we brood met beleg, donderdag brood met beleg en soep. Dat kost €1. Vrijdag is er een warme maaltijd voor €3. Schrijf je daarvoor in ten laatste op donderdag om 13.30 uur.'],
  ['Kledinghoek', 'Gratis', 'Open op maandag, donderdag en vrijdag van 10 tot 12 uur. Je mag elke dag enkele stukken meenemen, voor volwassenen en kinderen.'],
  ['Badkamer', 'Gratis', 'Er is een bad en een douche. Handdoeken en toiletgerief liggen klaar.'],
  ['Wasmachine', '€1,50', 'Wasmiddel is er. We werken met een lijst: schrijf je in op het bureau.'],
  ['Droogkast', '€1', 'Ook hiervoor schrijf je je in op het bureau.'],
  ['Computers en wifi', 'Gratis', 'Zoek iets op of ontspan je. Wie hulp nodig heeft bij een vraag, gaat voor.'],
  ['Telefoon', 'Gratis bij een hulpvraag', 'Bel gratis naar een dienst of organisatie. Een persoonlijk gesprek kost €0,25.'],
];

export function Diensten() {
  return (
    <>
      <section className="wrap block split">
        <div>
          <h1>Hulp en diensten</h1>
          <p className="lead">Kom langs voor kledij, eten, een douche of een vraag. Iedereen is welkom, zonder oordeel.</p>
        </div>
        <img src={kledij} alt="Vrijwilligers sorteren kledij aan een lange tafel" width="800" height="600" />
      </section>

      <section className="mist">
        <div className="wrap block">
          <h2>Dit kan je bij ons doen</h2>
          <dl className="rows">
            {DIENSTEN.map(([title, price, text]) => (
              <div key={title}><dt>{title}</dt><dd className="price">{price}</dd><dd>{text}</dd></div>
            ))}
          </dl>
          <p className="small">Op zondag is enkel de ontmoetingsruimte open. De kledinghoek, de douche en de wasmachine zijn dan gesloten.</p>
        </div>
      </section>

      <section className="wrap block three">
        <div>
          <h2>De weg wijzen</h2>
          <p>We geven zelf geen hulpverlening. We luisteren en brengen je bij de juiste dienst of organisatie in Mechelen. Dat noemen we schakelen.</p>
        </div>
        <div>
          <h2>Je rechten kennen</h2>
          <p>Veel mensen krijgen niet waar ze recht op hebben, zoals goedkoop internet. In het project Recht oep?! zoeken we dat samen uit.</p>
        </div>
        <div>
          <h2>Het beleid veranderen</h2>
          <p>We brengen problemen naar het KansArmoedeNetwerk, dat De Keeting voorzit. Een paar keer per jaar overleggen we daar met de schepen van Welzijn.</p>
        </div>
      </section>

      <section className="red">
        <div className="wrap block gift">
          <h2>Heb je een vraag?</h2>
          <p>Kom langs of bel 015 27 09 25.</p>
          <Link className="btn btn-white" to="/contact">Neem contact op</Link>
        </div>
      </section>
    </>
  );
}
