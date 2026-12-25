# De Keeting

Een ontwerpvoorstel voor de website van vzw De Keeting in Mechelen. Je ziet meteen of er open is en wat er te eten valt.

Dit is niet de officiële site. Die staat op [www.dekeeting.be](https://www.dekeeting.be). De sfeerfoto's zijn met AI gemaakt.

![Startscherm van De Keeting](docs/desktop.webp)

- **Live:** https://lukasgys.github.io/de-keeting-community-hub/
- **Eerste ontwerp in Figma:** [origineel bestand](https://www.figma.com/design/g587eB40r06YMqF2VR1NvG)
- **Wireframes en nieuwe iteratie:** [Figma-pagina](https://www.figma.com/design/humpluMSmWidmJHkqiQh7j?node-id=5-217)
- **Presentatie:** [Figma Slides](https://www.figma.com/slides/pGMprpRCAy1x8rZMBgTjD9)

## Wat je kan doen

- De tekstballon toont of De Keeting nu open is en wanneer de volgende opening is
- Kalender met activiteiten
- Een QR-code voor een gift, met je eigen bedrag
- Ook beschikbaar als WordPress-thema

## Techniek

React 18, TypeScript en Vite, met tests in Vitest. WordPress-thema in PHP met blokken.

```
npm install
npm run dev               ontwikkelen
npm test                  tests
npm run build             controle van de types en build
npm run build:single      één los HTML-bestand
npm run build:wordpress   lettertypes en beelden naar het WordPress-thema kopiëren
```

Bij elke push naar `main` test, bouwt en publiceert GitHub Actions de site. Daarvoor staat bij *Settings > Pages* de bron op *GitHub Actions*.

## WordPress-thema

Het thema staat in [`wordpress/de-keeting`](wordpress/de-keeting).

1. Maak een zip van de map `wordpress/de-keeting`.
2. Kies in WordPress *Weergave > Thema's > Nieuw thema > Thema uploaden* en activeer het.
3. De pagina's worden bij het activeren gemaakt. Bestaande pagina's blijven staan.
4. Pas de openingsuren, sluitingsdagen en het mailadres aan bij *Instellingen > De Keeting*.
5. Voeg activiteiten toe bij *Activiteiten*. Voorbije activiteiten verdwijnen vanzelf.

Het contactformulier gebruikt `wp_mail`. Verstuur na de installatie een testbericht, want veel hosts vragen een SMTP-instelling.

## Wat er veranderde in iteratie 2

- De site publiceerde ruwe broncode en bleef daardoor leeg. Dat is opgelost.
- De kleur komt nu uit het logo.
- De openingsuren staan bovenaan.

De vorige versie staat onder de tag [`v1-origineel`](https://github.com/lukasgys/de-keeting-community-hub/tree/v1-origineel).
