<?php
/**
 * De inhoud van elke pagina, als gewone WordPress-blokken.
 * Na het activeren staat alles in de pagina's zelf en pas je het daar aan.
 */

defined( 'ABSPATH' ) || exit;

/* Kleine hulpjes die geldige blokken schrijven. */
function keeting_block( $name, $attrs, $html ) {
	$json = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';
	return "<!-- wp:$name$json -->\n$html\n<!-- /wp:$name -->\n";
}
function keeting_group( $class, $inner, $tag = 'div' ) {
	$attrs = 'div' === $tag ? array() : array( 'tagName' => $tag );
	$attrs += array( 'className' => $class, 'layout' => array( 'type' => 'default' ) );
	return keeting_block( 'group', $attrs, "<$tag class=\"wp-block-group $class\">$inner</$tag>" );
}
function keeting_h( $level, $text ) {
	return keeting_block( 'heading', 2 === $level ? array() : array( 'level' => $level ), "<h$level class=\"wp-block-heading\">$text</h$level>" );
}
function keeting_p( $text, $class = '' ) {
	return keeting_block( 'paragraph', $class ? array( 'className' => $class ) : array(), $class ? "<p class=\"$class\">$text</p>" : "<p>$text</p>" );
}
function keeting_img( $file, $alt ) {
	$url = esc_url( get_theme_file_uri( "assets/images/$file" ) );
	return keeting_block( 'image', array(), "<figure class=\"wp-block-image\"><img src=\"$url\" alt=\"" . esc_attr( $alt ) . '"/></figure>' );
}
/** Knoppen: array( tekst, adres, stijl ) met stijl '', 'line' of 'white'. */
function keeting_buttons( ...$buttons ) {
	$html = '';
	foreach ( $buttons as $button ) {
		$class = empty( $button[2] ) ? '' : 'is-' . $button[2];
		$html .= keeting_block( 'button', $class ? array( 'className' => $class ) : array(), '<div class="wp-block-button' . ( $class ? " $class" : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $button[1] ) . "\">{$button[0]}</a></div>" );
	}
	return keeting_block( 'buttons', array(), "<div class=\"wp-block-buttons\">$html</div>" );
}
function keeting_list( $class, $items ) {
	$html = '';
	foreach ( $items as $item ) {
		$html .= keeting_block( 'list-item', array(), "<li>$item</li>" );
	}
	return keeting_block( 'list', array( 'className' => $class ), "<ul class=\"wp-block-list $class\">$html</ul>" );
}
function keeting_code( $shortcode ) {
	return keeting_block( 'shortcode', array(), "[$shortcode]" );
}
function keeting_rows( $class, $rows ) {
	$html = '';
	foreach ( $rows as $row ) {
		$inner = keeting_h( 3, $row[0] );
		if ( isset( $row[2] ) ) {
			$inner .= keeting_p( $row[1], 'price' );
		}
		$html .= keeting_group( 'row', $inner . keeting_p( end( $row ) ) );
	}
	return keeting_group( $class, $html );
}
function keeting_call( $title, $text, $label, $url ) {
	return keeting_group( 'red', keeting_group( 'wrap block gift', keeting_group( 'gift-text', keeting_h( 2, $title ) . keeting_p( $text ) ) . keeting_buttons( array( $label, $url, 'white' ) ) ), 'section' );
}

/** Alle pagina's: adres => titel, omschrijving en blokken. */
function keeting_pages() {
	$url     = function ( $path ) {
		return home_url( "/$path/" );
	};
	$section = function ( $class, $inner ) {
		return keeting_group( $class, $inner, 'section' );
	};
	$gift    = keeting_call( 'Steun De Keeting', 'Met een gift helpen we mensen aan een maaltijd, kledij en een warme plek.', 'Doe een gift', $url( 'doneren' ) );

	return array(
		'start' => array(
			'title'       => 'Start',
			'description' => 'Bij De Keeting in Mechelen kan je terecht voor een maaltijd, kledij, een douche, een babbel en hulp om de juiste dienst te vinden. Iedereen is welkom.',
			'blocks'      =>
				$section( 'wrap hero',
					keeting_group( 'bubble',
						keeting_h( 1, 'Kom binnen, iedereen is welkom' ) .
						keeting_code( 'keeting_status' ) .
						keeting_p( 'Kroonstraat 64-66, Mechelen. Je hoeft geen afspraak te maken.' )
					) .
					keeting_group( 'week', keeting_h( 2, 'Wanneer zijn we open?' ) . keeting_code( 'keeting_week' ) )
				) .
				$section( 'mist', keeting_group( 'wrap block',
					keeting_h( 2, 'Bij De Keeting vind je' ) .
					keeting_list( 'offers', array(
						'<strong>Eten</strong>een broodmaaltijd of een warme maaltijd',
						'<strong>Kledij</strong>gratis, voor volwassenen en kinderen',
						'<strong>Een douche</strong>gratis, met handdoek en toiletgerief',
						'<strong>Een wasmachine</strong>en een droogkast',
						'<strong>Wifi en computers</strong>om iets op te zoeken of te ontspannen',
						'<strong>Een babbel</strong>met een tas koffie of thee erbij',
					) ) .
					keeting_buttons( array( 'Bekijk alle diensten', $url( 'hulp-diensten' ) ) )
				) ) .
				$section( 'wrap block split',
					keeting_img( 'ontmoeten.webp', 'Mensen drinken samen koffie aan een ronde tafel' ) .
					keeting_group( 'text',
						keeting_h( 2, 'We luisteren en zoeken mee' ) .
						keeting_p( 'De Keeting is een vereniging waar armen het woord nemen. Je kan hier je verhaal kwijt. Heb je hulp nodig, dan zoeken we samen de juiste dienst of organisatie.' ) .
						keeting_p( 'Wat we van bezoekers horen, brengen we ook naar het beleid. Zo werken we mee aan oplossingen voor armoede in Mechelen.' ) .
						keeting_buttons( array( 'Help mee als vrijwilliger', $url( 'vrijwilligers' ), 'line' ) )
					)
				) . $gift,
		),
		'hulp-diensten' => array(
			'title'       => 'Hulp en diensten',
			'description' => 'Maaltijden, gratis kledij, een douche, een wasmachine, computers en telefoon bij De Keeting in Mechelen.',
			'blocks'      =>
				$section( 'wrap block split',
					keeting_group( 'text', keeting_h( 1, 'Hulp en diensten' ) . keeting_p( 'Kom langs voor kledij, eten, een douche of een vraag. Iedereen is welkom, zonder oordeel.', 'lead' ) ) .
					keeting_img( 'kledij.webp', 'Vrijwilligers sorteren kledij aan een lange tafel' )
				) .
				$section( 'mist', keeting_group( 'wrap block',
					keeting_h( 2, 'Dit kan je bij ons doen' ) .
					keeting_rows( 'rows', array(
						array( 'Maaltijden', '€1 of €3', 'Maandag eten we brood met beleg, donderdag brood met beleg en soep. Dat kost €1. Vrijdag is er een warme maaltijd voor €3. Schrijf je daarvoor in ten laatste op donderdag om 13.30 uur.' ),
						array( 'Kledinghoek', 'Gratis', 'Open op maandag, donderdag en vrijdag van 10 tot 12 uur. Je mag elke dag enkele stukken meenemen, voor volwassenen en kinderen.' ),
						array( 'Badkamer', 'Gratis', 'Er is een bad en een douche. Handdoeken en toiletgerief liggen klaar.' ),
						array( 'Wasmachine', '€1,50', 'Wasmiddel is er. We werken met een lijst: schrijf je in op het bureau.' ),
						array( 'Droogkast', '€1', 'Ook hiervoor schrijf je je in op het bureau.' ),
						array( 'Computers en wifi', 'Gratis', 'Zoek iets op of ontspan je. Wie hulp nodig heeft bij een vraag, gaat voor.' ),
						array( 'Telefoon', 'Gratis bij een hulpvraag', 'Bel gratis naar een dienst of organisatie. Een persoonlijk gesprek kost €0,25.' ),
					) ) .
					keeting_p( 'Op zondag is enkel de ontmoetingsruimte open. De kledinghoek, de douche en de wasmachine zijn dan gesloten.', 'small' )
				) ) .
				$section( 'wrap block three',
					keeting_group( 'text', keeting_h( 2, 'De weg wijzen' ) . keeting_p( 'We geven zelf geen hulpverlening. We luisteren en brengen je bij de juiste dienst of organisatie in Mechelen. Dat noemen we schakelen.' ) ) .
					keeting_group( 'text', keeting_h( 2, 'Je rechten kennen' ) . keeting_p( 'Veel mensen krijgen niet waar ze recht op hebben, zoals goedkoop internet. In het project Recht oep?! zoeken we dat samen uit.' ) ) .
					keeting_group( 'text', keeting_h( 2, 'Het beleid veranderen' ) . keeting_p( 'We brengen problemen naar het KansArmoedeNetwerk, dat De Keeting voorzit. Een paar keer per jaar overleggen we daar met de schepen van Welzijn.' ) )
				) .
				keeting_call( 'Heb je een vraag?', 'Kom langs of bel 015 27 09 25.', 'Neem contact op', $url( 'contact' ) ),
		),
		'activiteiten' => array(
			'title'       => 'Activiteiten',
			'description' => 'De agenda van De Keeting: Repair Café, bingo, kooklessen en meer in Mechelen.',
			'blocks'      =>
				$section( 'wrap block',
					keeting_h( 1, 'Activiteiten' ) .
					keeting_p( 'Samen eten, spelen, leren en herstellen. Inschrijven doe je aan het onthaal of op 015 27 09 25.', 'lead' ) .
					keeting_code( 'keeting_agenda' )
				) .
				$section( 'mist', keeting_group( 'wrap block split',
					keeting_group( 'text',
						keeting_h( 2, 'Repair Café Mechelen' ) .
						keeting_p( 'Elke eerste zaterdag van de maand herstellen vrijwilligers en bezoekers samen kapotte spullen: kledij, fietsen en klein elektro. Het is gratis.' ) .
						keeting_list( 'ticks', array( 'Breng je spullen binnen voor 12 uur.', 'Je mag één ding per soort laten herstellen.', 'Heb je een wisselstuk? Breng het mee.', 'We kunnen niet beloven dat alles lukt.' ) )
					) .
					keeting_img( 'repair.webp', 'Mensen herstellen toestellen aan een werktafel, met fietsen aan de muur' )
				) ) .
				$section( 'wrap block split',
					keeting_img( 'koken.webp', 'Mensen koken samen in een grote keuken' ) .
					keeting_group( 'text',
						keeting_h( 2, 'Koken voor elkaar' ) .
						keeting_p( 'De kookgroep maakt donderdag soep en vrijdag een warme maaltijd. Wil je mee koken? Je hoeft geen ervaring te hebben.' ) .
						keeting_buttons( array( 'Bekijk de werkgroepen', $url( 'vrijwilligers' ) ) )
					)
				),
		),
		'vrijwilligers' => array(
			'title'       => 'Vrijwilligers',
			'description' => 'Word vrijwilliger bij De Keeting in Mechelen: in de keuken, de kledinghoek, de ontmoetingsruimte of het Repair Café.',
			'blocks'      =>
				$section( 'wrap block split',
					keeting_group( 'text',
						keeting_h( 1, 'Word vrijwilliger' ) .
						keeting_p( 'Zonder vrijwilligers geen soep, geen koffie en geen kledinghoek. Kies wat bij je past.', 'lead' ) .
						keeting_buttons( array( 'Mail ons', 'mailto:info@dekeeting.be' ), array( 'Bel 015 27 09 25', 'tel:+3215270925', 'line' ) )
					) .
					keeting_img( 'koken.webp', 'Mensen koken samen in een grote keuken' )
				) .
				$section( 'mist', keeting_group( 'wrap block',
					keeting_h( 2, 'In deze werkgroepen kan je helpen' ) .
					keeting_rows( 'rows two', array(
						array( 'Kookgroep', 'Je maakt soep op donderdag of de warme maaltijd op vrijdag, en helpt bij grote etentjes zoals de zomerbarbecue.' ),
						array( 'Ontmoetingsruimte', 'Je zorgt voor koffie, thee, brood en gezelligheid. Je helpt ook bij activiteiten zoals bingo en een dartstornooi.' ),
						array( 'Kledinghoek', 'Je helpt bij de gratis kledij, op maandag, donderdag of vrijdag van 10 tot 12 uur.' ),
						array( 'Repair Café', 'Je herstelt samen met bezoekers kledij, fietsen of klein elektro, elke eerste zaterdag van de maand.' ),
						array( 'Themawerking', 'Je denkt mee over een probleem dat mensen in armoede raakt en over oplossingen voor het beleid.' ),
					) )
				) ) .
				$section( 'wrap block',
					keeting_h( 2, 'Ben je zelf bezoeker?' ) .
					keeting_p( 'Ook dan kan je meehelpen. We kijken samen naar wat je graag doet en waar je goed in bent.' ) .
					keeting_buttons( array( 'Stel je vraag', $url( 'contact' ), 'line' ) )
				),
		),
		'verhalen' => array(
			'title'       => 'Verhalen',
			'description' => 'Mensen in armoede aan het woord bij De Keeting in Mechelen.',
			'blocks'      =>
				$section( 'wrap block',
					keeting_h( 1, 'Verhalen' ) .
					keeting_p( 'Mensen in armoede aan het woord. Dat is waar De Keeting voor staat.', 'lead' ) .
					keeting_p( '<strong>Dit zijn voorbeelden.</strong> De namen en verhalen zijn verzonnen om het ontwerp te tonen. Vervang ze door echte verhalen, enkel met toestemming van de persoon zelf.', 'notice' ) .
					keeting_group( 'stories', implode( '', array_map( function ( $story ) {
						return keeting_group( 'story', keeting_p( $story[1], 'quote' ) . keeting_p( "<strong>{$story[0]}</strong>" ) . keeting_p( $story[2] ) );
					}, array(
						array( 'Maria', 'Hier voelde ik me niet meer alleen.', 'Na een scheiding staat Maria er alleen voor met twee kinderen. Ze komt langs voor kledij en blijft voor de koffie.' ),
						array( 'Patrick', 'Ze behandelden me met respect.', 'Patrick leefde jaren op straat. Nu komt hij nog elke week, als vrijwilliger in de keuken.' ),
						array( 'Lina', 'Maandag is mijn vaste afspraak.', 'Na haar pensioen wordt het stil bij Lina thuis. In de ontmoetingsruimte leert ze nieuwe mensen kennen.' ),
					) ) ) )
				) . $gift,
		),
		'doneren' => array(
			'title'       => 'Doe een gift',
			'description' => 'Steun De Keeting met een gift. Scan de code met je bank-app of schrijf zelf over.',
			'blocks'      =>
				$section( 'wrap block', keeting_code( 'keeting_gift' ) ) .
				$section( 'mist', keeting_group( 'wrap block three',
					keeting_group( 'text', keeting_h( 2, 'Zelf overschrijven' ) . keeting_p( 'BE86 0012 5612 5950', 'iban' ) . keeting_p( 'Op naam van De Keeting vzw, met de mededeling "Gift".' ) ) .
					keeting_group( 'text', keeting_h( 2, 'Met fiscaal attest' ) . keeting_p( 'BE86 8939 4407 0450', 'iban' ) . keeting_p( 'Vanaf €40 per jaar, via het Netwerk tegen Armoede. Vermeld "project 204 - De Keeting".' ) ) .
					keeting_group( 'text', keeting_h( 2, 'Terwijl je online winkelt' ) . keeting_p( 'Ga eerst naar onze pagina op Trooper en klik daar door naar de webshop. Een deel van je aankoop gaat dan naar ons. Jij betaalt niets extra.' ) . keeting_p( '<a href="https://www.trooper.be/dekeeting">Naar onze Trooper-pagina</a>' ) )
				) ),
		),
		'contact' => array(
			'title'       => 'Contact',
			'description' => 'De Keeting, Kroonstraat 64-66 in Mechelen. Bel 015 27 09 25, mail of kom langs.',
			'blocks'      =>
				$section( 'wrap block split top-align',
					keeting_group( 'text',
						keeting_h( 1, 'Contact' ) .
						keeting_p( 'Kom langs, bel of mail. Je mag ook gewoon binnenstappen.', 'lead' ) .
						keeting_rows( 'rows plain', array(
							array( 'Adres', 'Kroonstraat 64-66, 2800 Mechelen<br><a href="https://www.google.com/maps/search/?api=1&amp;query=Kroonstraat+66+2800+Mechelen">Toon op de kaart</a>' ),
							array( 'Telefoon', '<a href="tel:+3215270925">015 27 09 25</a>' ),
							array( 'E-mail', '<a href="mailto:info@dekeeting.be">info@dekeeting.be</a>' ),
							array( 'Kantooruren', '9.00 tot 12.00 uur en 13.00 tot 16.30 uur' ),
							array( 'Bezoekers', '<a href="' . esc_url( home_url( '/' ) ) . '">Bekijk de openingsuren van deze week</a>' ),
						) )
					) .
					keeting_code( 'keeting_formulier' )
				) .
				$section( 'mist', keeting_group( 'wrap block',
					keeting_h( 2, 'Vragen die we vaak krijgen' ) .
					keeting_group( 'faq', implode( '', array_map( function ( $item ) {
						return keeting_block( 'details', array(), "<details class=\"wp-block-details\"><summary>{$item[0]}</summary>" . keeting_p( $item[1] ) . '</details>' );
					}, array(
						array( 'Wie mag langskomen?', 'Iedereen. Je hoeft geen afspraak te maken, kom gewoon binnen tijdens de openingsuren.' ),
						array( 'Wat kost het?', 'Veel is gratis, zoals kledij, een douche en wifi. Voor eten, de wasmachine en de droogkast vragen we een kleine bijdrage.' ),
						array( 'Kan ik kledij of spullen geven?', 'Bel of mail ons eerst. Dan weten we of we het kunnen gebruiken.' ),
						array( 'Hoe word ik vrijwilliger?', 'Mail naar info@dekeeting.be, bel 015 27 09 25 of kom langs.' ),
						array( 'Krijg ik een fiscaal attest voor mijn gift?', 'Ja, vanaf €40 per jaar. Gebruik dan het rekeningnummer van het Netwerk tegen Armoede op de pagina Doe een gift.' ),
					) ) ) )
				) ),
		),
	);
}

function keeting_header() {
	$links = '';
	foreach ( array( 'hulp-diensten' => 'Hulp en diensten', 'activiteiten' => 'Activiteiten', 'vrijwilligers' => 'Vrijwilligers', 'verhalen' => 'Verhalen', 'contact' => 'Contact', 'doneren' => 'Steun ons' ) as $slug => $label ) {
		$page  = get_page_by_path( $slug );
		$attrs = array( 'label' => $label );
		if ( $page ) {
			$attrs += array( 'type' => 'page', 'id' => $page->ID, 'kind' => 'post-type' );
		}
		$attrs['url'] = home_url( "/$slug/" );
		if ( 'doneren' === $slug ) {
			$attrs['className'] = 'nav-gift';
		}
		$links .= '<!-- wp:navigation-link ' . serialize_block_attributes( $attrs ) . " /-->\n";
	}
	$logo = '<a class="logo-link" href="' . esc_url( home_url( '/' ) ) . '"><svg class="logo" viewBox="0 0 220 120" role="img" aria-label="vzw De Keeting, naar de startpagina"><path fill="currentColor" d="M110 4C49 4 4 27 4 57s45 51 106 51c10 0 20-.6 29-1.800C142 112 138 117 132 120c17-1 29-8 34-20 31-9 50-24 50-43C216 27 171 4 110 4z"></path><text x="110" y="42" fill="#fff" font-size="18" font-weight="700" text-anchor="middle">vzw</text><text x="110" y="76" fill="#fff" font-size="35" font-weight="700" text-anchor="middle">De Keeting</text></svg></a>';
	return keeting_group( 'wrap', keeting_block( 'html', array(), $logo ) . keeting_block( 'navigation', array( 'ariaLabel' => 'Hoofdmenu', 'overlayMenu' => 'mobile', 'icon' => 'menu' ), $links ) );
}

function keeting_footer() {
	return keeting_group( 'wrap',
		keeting_group( 'text', keeting_h( 2, 'vzw De Keeting' ) . keeting_p( 'Vereniging waar armen het woord nemen, in Mechelen.' ) ) .
		keeting_p( 'Kroonstraat 64-66<br>2800 Mechelen<br><a href="tel:+3215270925">015 27 09 25</a><br><a href="mailto:info@dekeeting.be">info@dekeeting.be</a><br><a href="https://www.facebook.com/dekeeting/">Facebook</a>' ) .
		keeting_img( 'vlaanderen.png', 'Vlaanderen, verbeelding werkt' ) .
		keeting_p( 'Ontwerpvoorstel. De foto\'s zijn sfeerbeelden, gemaakt met AI. Vervang ze door eigen foto\'s en pas deze zin daarna aan.', 'small' )
	);
}

add_action( 'init', function () {
	register_block_pattern_category( 'de-keeting', array( 'label' => 'De Keeting' ) );
	$patterns = array(
		'bovenbalk'     => array( 'Bovenbalk', keeting_header() ),
		'onderaan'      => array( 'Onderaan', keeting_footer() ),
		'niet-gevonden' => array( 'Niet gevonden', keeting_group( 'wrap block', keeting_h( 1, 'Deze pagina bestaat niet' ) . keeting_p( 'Misschien is het adres verkeerd getypt of is de pagina verhuisd.', 'lead' ) . keeting_buttons( array( 'Naar de startpagina', home_url( '/' ) ) ), 'section' ) ),
	);
	foreach ( keeting_pages() as $slug => $page ) {
		$patterns[ "pagina-$slug" ] = array( 'Pagina: ' . $page['title'], $page['blocks'] );
	}
	foreach ( $patterns as $slug => list( $title, $content ) ) {
		register_block_pattern( "de-keeting/$slug", array( 'title' => $title, 'content' => $content, 'categories' => array( 'de-keeting' ) ) );
	}
}, 20 );
