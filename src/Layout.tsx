import { useEffect, useRef, useState } from 'react';
import { Link, NavLink, Outlet, useLocation } from 'react-router';
import vlaanderen from './assets/vlaanderen.png';

const LINKS = [
  ['/hulp-diensten', 'Hulp en diensten'],
  ['/activiteiten', 'Activiteiten'],
  ['/vrijwilligers', 'Vrijwilligers'],
  ['/verhalen', 'Verhalen'],
  ['/contact', 'Contact'],
] as const;

export function Logo() {
  return (
    <svg className="logo" viewBox="0 0 220 120" role="img" aria-label="vzw De Keeting, naar de startpagina">
      <path fill="currentColor" d="M110 4C49 4 4 27 4 57s45 51 106 51c10 0 20-.6 29-1.800C142 112 138 117 132 120c17-1 29-8 34-20 31-9 50-24 50-43C216 27 171 4 110 4z" />
      <text x="110" y="42" fill="#fff" fontSize="18" fontWeight="700" textAnchor="middle">vzw</text>
      <text x="110" y="76" fill="#fff" fontSize="35" fontWeight="700" textAnchor="middle">De Keeting</text>
    </svg>
  );
}

export function Layout() {
  const [open, setOpen] = useState(false);
  const { pathname } = useLocation();
  const first = useRef(true);
  const main = useRef<HTMLElement>(null);

  useEffect(() => {
    setOpen(false);
    const title = main.current?.querySelector('h1')?.textContent;
    document.title = pathname === '/' || !title ? 'De Keeting, ontmoetingsplaats in Mechelen' : `${title}, De Keeting`;
    // Bij een nieuwe pagina: naar boven en de inhoud voorlezen.
    if (first.current) { first.current = false; return; }
    window.scrollTo(0, 0);
    main.current?.focus({ preventScroll: true });
  }, [pathname]);

  return (
    <>
      <a className="skip" href="#main" onClick={(e) => { e.preventDefault(); main.current?.focus(); }}>Naar de inhoud</a>
      <header className="top">
        <div className="wrap">
          <Link to="/"><Logo /></Link>
          <button className="menu-button" type="button" aria-expanded={open} aria-controls="menu" onClick={() => setOpen(!open)}>Menu</button>
          <nav id="menu" className={open ? 'menu open' : 'menu'} aria-label="Hoofdmenu">
            <ul>
              {LINKS.map(([to, label]) => <li key={to}><NavLink to={to}>{label}</NavLink></li>)}
              <li><NavLink className="btn" to="/doneren">Steun ons</NavLink></li>
            </ul>
          </nav>
        </div>
      </header>
      <main id="main" ref={main} tabIndex={-1}><Outlet /></main>
      <footer className="foot">
        <div className="wrap">
          <div>
            <h2>vzw De Keeting</h2>
            <p>Vereniging waar armen het woord nemen, in Mechelen.</p>
          </div>
          <address>
            Kroonstraat 64-66<br />2800 Mechelen<br />
            <a href="tel:+3215270925">015 27 09 25</a><br />
            <a href="mailto:info@dekeeting.be">info@dekeeting.be</a><br />
            <a href="https://www.facebook.com/dekeeting/">Facebook</a>
          </address>
          <img src={vlaanderen} alt="Vlaanderen, verbeelding werkt" width="150" height="150" />
          <p className="small">
            Dit is een ontwerpvoorstel, niet de officiële website. Die vind je op <a href="https://www.dekeeting.be">www.dekeeting.be</a>.
            De foto's zijn sfeerbeelden, gemaakt met AI.
          </p>
        </div>
      </footer>
    </>
  );
}
