import { Gift } from './Home';

const VERHALEN = [
  ['Maria', 'Hier voelde ik me niet meer alleen.', 'Na een scheiding staat Maria er alleen voor met twee kinderen. Ze komt langs voor kledij en blijft voor de koffie.'],
  ['Patrick', 'Ze behandelden me met respect.', 'Patrick leefde jaren op straat. Nu komt hij nog elke week, als vrijwilliger in de keuken.'],
  ['Lina', 'Maandag is mijn vaste afspraak.', 'Na haar pensioen wordt het stil bij Lina thuis. In de ontmoetingsruimte leert ze nieuwe mensen kennen.'],
];

export function Verhalen() {
  return (
    <>
      <section className="wrap block">
        <h1>Verhalen</h1>
        <p className="lead">Mensen in armoede aan het woord. Dat is waar De Keeting voor staat.</p>
        <p className="notice"><strong>Dit zijn voorbeelden.</strong> De namen en verhalen zijn verzonnen om het ontwerp te tonen. Hier komen echte verhalen, enkel met toestemming van de persoon zelf.</p>
        <ul className="stories">
          {VERHALEN.map(([name, quote, text]) => (
            <li key={name}>
              <blockquote>{quote}</blockquote>
              <p><strong>{name}</strong></p>
              <p>{text}</p>
            </li>
          ))}
        </ul>
      </section>
      <Gift />
    </>
  );
}
