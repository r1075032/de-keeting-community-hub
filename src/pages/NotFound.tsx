import { Link } from 'react-router';

export function NotFound() {
  return (
    <section className="wrap block">
      <h1>Deze pagina bestaat niet</h1>
      <p className="lead">Misschien is het adres verkeerd getypt of is de pagina verhuisd.</p>
      <p className="actions"><Link className="btn" to="/">Naar de startpagina</Link></p>
    </section>
  );
}
