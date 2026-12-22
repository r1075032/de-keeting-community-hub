import { useState } from 'react';
import { QRCodeSVG } from 'qrcode.react';
import { epcQr, IBAN, parseAmount } from '../lib/gift';

const AMOUNTS = ['10', '25', '50'];

export function Doneren() {
  const [choice, setChoice] = useState('25');
  const [own, setOwn] = useState('');
  const amount = parseAmount(choice === 'own' ? own : choice);
  const text = amount?.toLocaleString('nl-BE', { minimumFractionDigits: amount % 1 ? 2 : 0, maximumFractionDigits: 2 });

  return (
    <>
      <section className="wrap block split top-align">
        <div>
          <h1>Doe een gift</h1>
          <p className="lead">Kies een bedrag en scan de code met je bank-app.</p>
          <fieldset className="amounts">
            <legend>Bedrag</legend>
            {AMOUNTS.map((a) => (
              <label key={a}><input type="radio" name="amount" checked={choice === a} onChange={() => setChoice(a)} /><span>€{a}</span></label>
            ))}
            <label><input type="radio" name="amount" checked={choice === 'own'} onChange={() => setChoice('own')} /><span>Ander bedrag</span></label>
          </fieldset>
          {choice === 'own' && (
            <div className="field">
              <label htmlFor="own">Jouw bedrag in euro</label>
              <input id="own" inputMode="decimal" value={own} onChange={(e) => setOwn(e.target.value)} aria-describedby="own-help" />
              <small id="own-help">{own && !amount ? 'Vul een bedrag in tussen €0,01 en €10.000, bijvoorbeeld 12,50.' : 'Bijvoorbeeld 12,50.'}</small>
            </div>
          )}
        </div>
        <div className="bubble qr" aria-live="polite">
          {amount ? (
            <>
              <div className="code"><QRCodeSVG value={epcQr(amount)} size={220} level="M" title={`Betaalcode voor een gift van €${text}`} /></div>
              <p><strong>Gift van €{text}</strong></p>
              <p>Controleer in je bank-app of er "De Keeting vzw" staat.</p>
            </>
          ) : <p><strong>Vul eerst een bedrag in.</strong></p>}
        </div>
      </section>

      <section className="mist">
        <div className="wrap block three">
          <div>
            <h2>Zelf overschrijven</h2>
            <p className="iban">{IBAN}</p>
            <p>Op naam van De Keeting vzw, met de mededeling "Gift".</p>
          </div>
          <div>
            <h2>Met fiscaal attest</h2>
            <p className="iban">BE86 8939 4407 0450</p>
            <p>Vanaf €40 per jaar, via het Netwerk tegen Armoede. Vermeld "project 204 - De Keeting".</p>
          </div>
          <div>
            <h2>Terwijl je online winkelt</h2>
            <p>Ga eerst naar onze pagina op Trooper en klik daar door naar de webshop. Een deel van je aankoop gaat dan naar ons. Jij betaalt niets extra.</p>
            <p><a href="https://www.trooper.be/dekeeting">Naar onze Trooper-pagina</a></p>
          </div>
        </div>
      </section>
    </>
  );
}
