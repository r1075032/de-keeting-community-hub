import { useState, type FormEvent } from 'react';
import { Link } from 'react-router';

const FAQ = [
  ['Wie mag langskomen?', 'Iedereen. Je hoeft geen afspraak te maken, kom gewoon binnen tijdens de openingsuren.'],
  ['Wat kost het?', 'Veel is gratis, zoals kledij, een douche en wifi. Voor eten, de wasmachine en de droogkast vragen we een kleine bijdrage.'],
  ['Kan ik kledij of spullen geven?', 'Bel of mail ons eerst. Dan weten we of we het kunnen gebruiken.'],
  ['Hoe word ik vrijwilliger?', 'Mail naar info@dekeeting.be, bel 015 27 09 25 of kom langs.'],
  ['Krijg ik een fiscaal attest voor mijn gift?', 'Ja, vanaf €40 per jaar. Gebruik dan het rekeningnummer van het Netwerk tegen Armoede op de pagina Doe een gift.'],
];

export function Contact() {
  const [sent, setSent] = useState(false);

  // Er is geen server: het formulier zet het bericht klaar in het mailprogramma.
  const submit = (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const data = new FormData(e.currentTarget);
    window.location.href = `mailto:info@dekeeting.be?subject=${encodeURIComponent(`Vraag van ${data.get('name')}`)}&body=${encodeURIComponent(String(data.get('message')))}`;
    setSent(true);
  };

  return (
    <>
      <section className="wrap block split top-align">
        <div>
          <h1>Contact</h1>
          <p className="lead">Kom langs, bel of mail. Je mag ook gewoon binnenstappen.</p>
          <dl className="rows plain">
            <div><dt>Adres</dt><dd>Kroonstraat 64-66, 2800 Mechelen<br /><a href="https://www.google.com/maps/search/?api=1&query=Kroonstraat+66+2800+Mechelen">Toon op de kaart</a></dd></div>
            <div><dt>Telefoon</dt><dd><a href="tel:+3215270925">015 27 09 25</a></dd></div>
            <div><dt>E-mail</dt><dd><a href="mailto:info@dekeeting.be">info@dekeeting.be</a></dd></div>
            <div><dt>Kantooruren</dt><dd>9.00 tot 12.00 uur en 13.00 tot 16.30 uur</dd></div>
            <div><dt>Bezoekers</dt><dd>Maandag, donderdag en vrijdag van 9.00 tot 13.30 uur. <Link to="/">Bekijk de hele week</Link></dd></div>
          </dl>
        </div>
        <form className="form" onSubmit={submit}>
          <h2>Stel je vraag</h2>
          <div className="field"><label htmlFor="name">Naam</label><input id="name" name="name" autoComplete="name" required /></div>
          <div className="field"><label htmlFor="message">Bericht</label><textarea id="message" name="message" rows={6} required /></div>
          <button className="btn" type="submit">Open het bericht in je mail</button>
          <p className="small" role="status">{sent ? 'Opent er geen mailprogramma? Mail dan naar info@dekeeting.be of bel 015 27 09 25.' : 'Je verstuurt het bericht daarna zelf vanuit je mailprogramma.'}</p>
        </form>
      </section>
      <section className="mist">
        <div className="wrap block">
          <h2>Vragen die we vaak krijgen</h2>
          <div className="faq">
            {FAQ.map(([q, a]) => <details key={q}><summary>{q}</summary><p>{a}</p></details>)}
          </div>
        </div>
      </section>
    </>
  );
}
