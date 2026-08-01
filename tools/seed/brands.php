<?php
/**
 * Seeds the "Marques en lumière" page and its brand profiles.
 *
 * Brand profiles are ordinary journal posts in one category, so they reuse the
 * existing content model rather than introducing a parallel one.
 *
 * All four brands below are invented placeholders — flagged as such — to be
 * replaced with Enes's real clients.
 *
 * @package EnesDogan
 *
 * @var array<string,int> $media    Media map, from run.php.
 * @var int               $business Business index page ID.
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

WP_CLI::log( '— Marques en lumière' );

const ENESDOGAN_BRAND_CATEGORY = 'Marques en lumière';

$enesdogan_brands = array(
	array(
		'slug'      => 'marque-atelier-lumiere',
		'title'     => 'Atelier Lumière, céramiste rue de Charonne',
		'lead'      => 'Deux jours dans un atelier de six mètres carrés, à photographier des mains qui savent exactement ce qu’elles font.',
		'thumbnail' => $media['branding-grid:8'] ?? 0,
		'date'      => '2026-06-28 09:00:00',
		'content'   => '<p><em>Marque fictive, utilisée comme exemple en attendant les vrais clients d’Enes.</em></p>

<p>Camille fabrique des pièces uniques dans un atelier si petit qu’on ne peut pas y reculer. C’était tout le problème : comment photographier un travail qui demande de la distance dans une pièce qui n’en offre aucune ?</p>

<h2>Ce qu’on cherchait</h2>

<p>Des images pour son site, sa boutique en ligne et deux salons professionnels. Trois usages très différents, donc trois cadrages : le produit seul sur fond neutre, le produit en situation, et Camille au travail.</p>

<h2>Comment on s’y est pris</h2>

<p>Nous avons travaillé en fin de matinée, quand la seule fenêtre de l’atelier donne une lumière rasante. J’ai photographié au 35 mm pour tenir dans la pièce, et nous avons sorti les pièces finies dans la cour pour les plans produit.</p>

<p>Deux jours, une centaine d’images retenues, et une leçon : dans un espace contraint, c’est l’heure qui fait la photo, pas l’objectif.</p>',
	),
	array(
		'slug'      => 'marque-maison-sereine',
		'title'     => 'Maison Sereine, hôtel particulier dans le Marais',
		'lead'      => 'Photographier un lieu qui se remplit et se vide six fois par jour, sans jamais fermer.',
		'thumbnail' => $media['gastronomy-grid:1'] ?? 0,
		'date'      => '2026-05-16 09:00:00',
		'content'   => '<p><em>Marque fictive, utilisée comme exemple en attendant les vrais clients d’Enes.</em></p>

<p>Un hôtel de douze chambres ne peut pas s’arrêter pour une séance photo. Le brief était clair : des images neuves pour le site et les plateformes de réservation, sans déranger un seul client.</p>

<h2>La contrainte, c’était le planning</h2>

<p>Les chambres se libèrent entre 11 h et 15 h. J’avais donc quatre heures par jour, et il fallait que chaque chambre soit refaite juste avant. Nous avons travaillé avec la gouvernante, pièce par pièce, dans l’ordre du ménage.</p>

<h2>Le résultat</h2>

<p>Trois jours, douze chambres, les parties communes et le petit-déjeuner. Les images sont livrées en trois recadrages — site, plateformes, réseaux — parce que chaque support impose son format et qu’un recadrage automatique coupe toujours au mauvais endroit.</p>',
	),
	array(
		'slug'      => 'marque-cave-oberkampf',
		'title'     => 'La Cave d’Oberkampf, caviste et bar à vin',
		'lead'      => 'Une carte qui change toutes les semaines, et des photos qui devaient tenir un an.',
		'thumbnail' => $media['gastronomy-grid:6'] ?? 0,
		'date'      => '2026-04-09 09:00:00',
		'content'   => '<p><em>Marque fictive, utilisée comme exemple en attendant les vrais clients d’Enes.</em></p>

<p>Le problème d’un lieu dont la carte tourne en permanence : on ne peut pas photographier les plats, ils seront périmés dans quinze jours. Il fallait donc photographier autre chose.</p>

<h2>Photographier le lieu, pas la carte</h2>

<p>Nous avons construit la série autour de ce qui ne change pas : la lumière de fin d’après-midi sur le comptoir, les mains qui servent, les habitués. La carte apparaît en arrière-plan, jamais comme sujet.</p>

<p>Résultat : un an plus tard, les images sont toujours utilisées, alors que la carte a tourné vingt fois.</p>',
	),
	array(
		'slug'      => 'marque-studio-nord',
		'title'     => 'Studio Nord, agence de design à Pantin',
		'lead'      => 'Onze personnes, un open space, et une demande précise : « pas de photos d’entreprise ».',
		'thumbnail' => $media['branding-grid:10'] ?? 0,
		'date'      => '2026-03-05 09:00:00',
		'content'   => '<p><em>Marque fictive, utilisée comme exemple en attendant les vrais clients d’Enes.</em></p>

<p>La première chose que m’a dite la fondatrice : « surtout pas des gens qui rient devant un tableau blanc ». C’est le brief le plus utile que j’aie reçu.</p>

<h2>Une journée normale, photographiée</h2>

<p>Nous avons choisi un mercredi, jour de revue de projet. Je suis resté sept heures sans rien organiser : la réunion, le déjeuner, les conversations à deux devant un écran, quelqu’un qui réfléchit seul près de la fenêtre.</p>

<h2>Les portraits</h2>

<p>Onze portraits individuels, faits en fin de journée, chacun en trois minutes. Pas de fond blanc : chaque personne à son poste, dans sa lumière. C’est moins uniforme, et c’est exactement ce qu’ils voulaient.</p>',
	),
);

$enesdogan_brand_ids = array();

foreach ( $enesdogan_brands as $enesdogan_brand ) {
	$enesdogan_pid = enesdogan_seed_post(
		array(
			'slug'               => $enesdogan_brand['slug'],
			'title'              => $enesdogan_brand['title'],
			'content'            => $enesdogan_brand['content'],
			'category'           => ENESDOGAN_BRAND_CATEGORY,
			'thumbnail'          => $enesdogan_brand['thumbnail'],
			'date'               => $enesdogan_brand['date'],
			'article_standfirst' => $enesdogan_brand['lead'],
			'article_location'   => 'Paris',
			'seo_title'          => wp_html_excerpt( $enesdogan_brand['title'], 44, '' ) . ' | Enes Dogan',
			'seo_description'    => wp_html_excerpt( $enesdogan_brand['lead'], 155, '…' ),
		)
	);

	if ( $enesdogan_pid ) {
		$enesdogan_brand_ids[] = $enesdogan_pid;
	}
}

$enesdogan_brands_page = enesdogan_seed_page(
	array(
		'slug'            => 'marques-en-lumiere',
		'title'           => 'Marques en lumière',
		'template'        => 'templates/page-brands.php',
		'parent'          => $business,
		'order'           => 5,
		'seo_title'       => 'Marques en lumière — projets photo | Enes Dogan',
		'seo_description' => 'Quelques marques parisiennes photographiées de près : un atelier de céramique, un hôtel du Marais, un bar à vin et une agence de design.',
	)
);

update_field( 'brands_category', ENESDOGAN_BRAND_CATEGORY, $enesdogan_brands_page );
update_field(
	'page_intro',
	'<p>Derrière chaque marque il y a une pièce, une contrainte et quelqu’un qui sait exactement ce qu’il fait. Voici quelques projets racontés en détail — ce que le client cherchait, ce qui compliquait les choses, et comment nous nous y sommes pris.</p>',
	$enesdogan_brands_page
);
update_field( 'hub_closing_title', 'Travaillons ensemble', $enesdogan_brands_page );
update_field(
	'hub_closing_images',
	array_values( array_filter( array(
		$media['branding-grid:0'] ?? 0, $media['corporate-grid:0'] ?? 0, $media['gastronomy-grid:0'] ?? 0,
		$media['commercial-grid:0'] ?? 0, $media['branding-grid:4'] ?? 0, $media['gastronomy-grid:9'] ?? 0,
	) ) ),
	$enesdogan_brands_page
);

$GLOBALS['enesdogan_brands_page'] = $enesdogan_brands_page;

WP_CLI::log( sprintf( '  %d marques.', count( $enesdogan_brand_ids ) ) );
