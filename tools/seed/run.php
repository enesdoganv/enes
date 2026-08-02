<?php
/**
 * Content seed.
 *
 * Run with:  wp eval-file tools/seed/run.php
 *
 * Idempotent — safe to re-run. All front-end copy is French (the project's
 * primary language); English and Turkish are added later through Polylang.
 *
 * @package EnesDogan
 */

// No strict_types here: `wp eval-file` evaluates this file rather than
// including it, and a declare() cannot appear inside eval'd code. The included
// files below are real includes and do declare it.

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/helpers.php';

if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF Pro is not active — the seed cannot write any content fields.' );
}

WP_CLI::log( '— Site settings' );

update_option( 'blogname', 'Enes Dogan Photography' );
update_option( 'blogdescription', 'Photographe de couple et de famille à Paris' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'timezone_string', 'Europe/Paris' );
update_option( 'date_format', 'j F Y' );
update_option( 'start_of_week', 1 );
update_option( 'WPLANG', 'fr_FR' );

WP_CLI::log( '— Media' );

$media = enesdogan_seed_all_media(
	dirname( __DIR__ ) . '/images.json',
	dirname( __DIR__ ) . '/media'
);

WP_CLI::log( sprintf( '  %d images in the library.', count( $media ) ) );

/* ---------------------------------------------------------------------------
 * Pages
 * ------------------------------------------------------------------------- */

WP_CLI::log( '— Pages' );

$home = enesdogan_seed_page(
	array(
		'slug'            => 'accueil',
		'title'           => 'Accueil',
		'template'        => 'templates/page-home.php',
		'seo_title'       => 'Photographe de couple et de famille à Paris | Enes Dogan',
		'seo_description' => 'Photographe éditorial à Paris : demandes en mariage au Trocadéro, séances couple, fiançailles, mariages et portraits de famille. Réservez votre séance.',
	)
);

$about = enesdogan_seed_page(
	array(
		'slug'            => 'a-propos',
		'title'           => 'À propos',
		'template'        => 'templates/page-about.php',
		'content'         => '<p>Je photographie des gens qui s’aiment, à Paris, depuis bientôt dix ans. Des demandes en mariage au petit matin au Trocadéro, des familles qui traversent le pont Alexandre-III en riant, des couples qui ne savent pas quoi faire de leurs mains les cinq premières minutes — et qui l’oublient complètement ensuite.</p><p>Mon travail tient en une idée simple : je ne mets pas les gens en scène, je les mets à l’aise. Le reste arrive tout seul. Je photographie en lumière naturelle, je dirige peu, et je préfère une image un peu imparfaite mais vraie à une pose techniquement irréprochable et vide.</p><p>Je travaille en français, en anglais et en turc. Si vous venez à Paris pour quelques jours, je connais les heures où la ville est encore calme et les endroits où elle ne l’est jamais — c’est souvent là que se font les meilleures images.</p>',
		'seo_title'       => 'À propos d’Enes Dogan, photographe à Paris',
		'seo_description' => 'Photographe éditorial installé à Paris, je photographie les couples et les familles en lumière naturelle, sans mise en scène. Français, anglais, turc.',
	)
);

update_field( 'page_eyebrow', 'Le photographe', $about );
update_field( 'about_image', $media['about:0'] ?? 0, $about );

/* --- About page blocks, mirroring the reference /about/ structure ------- */

update_field( 'about_banner_image', $media['about:5'] ?? 0, $about );
update_field( 'about_banner_title', 'Celui où vous apprenez à me connaître', $about );
update_field( 'about_banner_subtitle', 'le photographe derrière l’objectif', $about );

update_field( 'about_intro_title', 'Voici moi, Enes', $about );
update_field( 'about_intro_text', '<p>Je suis le regard, les mains et la patience derrière Enes Dogan Photography. Je photographie des mariages, des demandes en mariage et des familles, à Paris et partout où l’on m’emmène.</p><p>Quand je ne travaille pas, je marche dans la ville avec un appareil au cou et sans destination précise. C’est comme ça que je trouve la plupart des lieux que je propose ensuite à mes clients.</p><p>Je crois qu’une bonne photo commence par une conversation. Je prends le temps de savoir qui vous êtes avant de lever l’appareil — c’est ce qui fait la différence entre une pose et un moment.</p>', $about );
update_field(
	'about_intro_images',
	array_values( array_filter( array( $media['about:1'] ?? 0, $media['about:3'] ?? 0 ) ) ),
	$about
);
update_field( 'about_intro_cta_label', 'Prenons contact', $about );

update_field( 'about_traits_eyebrow', 'ce que disent celles et ceux avec qui j’ai travaillé', $about );
update_field( 'about_traits_words', 'attentif, chaleureux, discret, patient', $about );

update_field( 'about_video_image', $media['couple:4'] ?? 0, $about );
update_field( 'about_video_title', 'C’est moi — votre photographe', $about );
update_field( 'about_video_subtitle', 'quelques minutes pour faire connaissance', $about );

update_field( 'about_facts_title', '5 choses sur moi', $about );
update_field( 'about_facts_text', '<p><strong>J’AIME MANGER</strong> — faut-il vraiment en dire plus ? Donnez-moi l’adresse d’une bonne boulangerie et je suis à vous.</p><p><strong>J’AIME VOYAGER</strong> — les lieux, les habitudes, la façon dont les gens se disent bonjour. Je trouve fascinant à quel point on est différents à quelques heures d’avion.</p><p><strong>JE ME RÉFUGIE DANS LES SÉRIES</strong> — mes proches le savent, c’est mon vrai défaut. Je peux recommencer la même série pour la quatrième fois sans aucune honte.</p><p><strong>J’APPRENDS LE PIANO</strong> — mal, lentement, et avec beaucoup trop d’enthousiasme pour mes voisins.</p><p><strong>MON LANGAGE AFFECTIF, C’EST LE TEMPS PASSÉ ENSEMBLE</strong> — c’est sans doute pour ça que je préfère les longues séances aux formats express, et pourquoi je propose toujours de commencer par un café plutôt que par un devis. On travaille mieux quand on se connaît un peu.</p>', $about );
update_field( 'about_facts_image', $media['about:4'] ?? 0, $about );

update_field( 'about_obsession_title', 'Ma dernière obsession', $about );
update_field( 'about_obsession_text', '<p>Depuis quelques mois, je suis captivé par la lenteur de l’argentique. Il y a quelque chose de magique dans l’attente du développement, et dans le grain que le numérique ne sait pas imiter.</p><p>De temps en temps, vous trouverez donc quelques images argentiques dans vos galeries — et bientôt, en option, dans les formules.</p>', $about );
update_field( 'about_obsession_image', $media['about:2'] ?? 0, $about );
update_field( 'about_obsession_cta_label', 'Voir le portfolio', $about );

update_field( 'about_traits2_eyebrow', 'ce qu’ils ont dit de notre collaboration', $about );
update_field( 'about_traits2_words', 'rassurant, passionné, précis, fiable', $about );
update_field( 'about_cta_label', 'Je suis prêt — écrivons-nous', $about );

update_field( 'about_kudos_title', 'Leurs mots', $about );
update_field( 'about_links_eyebrow', 'plus de liens', $about );

update_field( 'about_closing_title', 'Commencez à vivre votre rêve', $about );
update_field(
	'about_closing_images',
	array_values(
		array_filter(
			array(
				$media['wedding:0'] ?? 0,
				$media['family:0'] ?? 0,
				$media['proposal:1'] ?? 0,
				$media['couple:0'] ?? 0,
				$media['engagement:0'] ?? 0,
				$media['vacation:0'] ?? 0,
			)
		)
	),
	$about
);

$portfolio = enesdogan_seed_page(
	array(
		'slug'            => 'portfolio',
		'title'           => 'Portfolio',
		'template'        => 'templates/page-portfolio.php',
		'order'           => 5,
		'seo_title'       => 'Portfolio — photographies de couples à Paris',
		'seo_description' => 'Une sélection de séances récentes : demandes en mariage au Trocadéro, couples à Montmartre, mariages et portraits de famille à Paris.',
	)
);

update_field( 'page_eyebrow', 'Mon travail', $portfolio );
update_field( 'page_intro', '<p>Une sélection de séances récentes. Ce ne sont pas les images les plus spectaculaires que je choisis ici, mais celles qui ressemblent le plus à ce que c’était sur le moment.</p>', $portfolio );
update_field(
	'page_gallery',
	array_values(
		array_filter(
			array(
				$media['proposal:1'] ?? 0, $media['couple:2'] ?? 0, $media['engagement:2'] ?? 0,
				$media['wedding:3'] ?? 0, $media['family:3'] ?? 0, $media['vacation:2'] ?? 0,
				$media['proposal:4'] ?? 0, $media['couple:3'] ?? 0, $media['engagement:4'] ?? 0,
			)
		)
	),
	$portfolio
);

$services = enesdogan_seed_page(
	array(
		'slug'            => 'prestations',
		'title'           => 'Prestations',
		'template'        => 'templates/page-index.php',
		'order'           => 10,
		'seo_title'       => 'Prestations photo à Paris | Enes Dogan',
		'seo_description' => 'Six formules de séances photo à Paris — demande en mariage, couple, fiançailles, mariage, famille et vacances. Tarifs et détails de chaque prestation.',
	)
);

update_field( 'page_eyebrow', 'Prestations', $services );
update_field( 'hub_eyebrow', 'Mes', $services );
update_field( 'hub_kicker', 'photographie à paris', $services );
update_field( 'page_intro', '<p>Six façons de raconter la même chose : ce qui vous lie. Chaque formule a son rythme, sa durée et son tarif — choisissez celle qui ressemble le plus à votre moment. Si vous hésitez entre deux, écrivez-moi : je vous dirai franchement laquelle correspond le mieux à ce que vous avez en tête.</p>', $services );
update_field( 'hub_label_one', 'Histoires d’amour', $services );
update_field( 'hub_label_two', 'Histoires de vie', $services );
update_field( 'hub_closing_title', 'Commencez à vivre votre rêve', $services );
update_field(
	'hub_closing_images',
	array_values( array_filter( array(
		$media['proposal:0'] ?? 0, $media['engagement:0'] ?? 0, $media['wedding:0'] ?? 0,
		$media['couple:0'] ?? 0, $media['family:0'] ?? 0, $media['vacation:0'] ?? 0,
	) ) ),
	$services
);

$business = enesdogan_seed_page(
	array(
		'slug'            => 'professionnels',
		'title'           => 'Professionnels',
		'template'        => 'templates/page-index.php',
		'order'           => 20,
		'seo_title'       => 'Photographie professionnelle à Paris | Enes Dogan',
		'seo_description' => 'Personal branding, événements d’entreprise, gastronomie et hôtellerie, lifestyle et commercial : photographie professionnelle à Paris.',
	)
);

update_field( 'page_eyebrow', 'Professionnels', $business );
update_field( 'hub_eyebrow', 'Pour les', $business );
update_field( 'hub_kicker', 'image de marque', $business );
update_field( 'page_intro', '<p>Le même regard, appliqué au travail : des images qui ressemblent à votre maison, à votre équipe et à ce que vous fabriquez réellement — pas à une banque d’images. Chaque projet commence par une conversation sur l’usage réel des photos, parce que c’est ce qui détermine tout le reste.</p>', $business );
update_field( 'hub_label_one', 'Portraits & équipes', $business );
update_field( 'hub_label_two', 'Lieux & produits', $business );
update_field( 'hub_closing_title', 'Travaillons ensemble', $business );
update_field(
	'hub_closing_images',
	array_values( array_filter( array(
		$media['branding:0'] ?? 0, $media['corporate:0'] ?? 0, $media['gastronomy:0'] ?? 0,
		$media['commercial:0'] ?? 0, $media['branding:2'] ?? 0, $media['gastronomy:3'] ?? 0,
	) ) ),
	$business
);

$journal = enesdogan_seed_page(
	array(
		'slug'            => 'journal',
		'title'           => 'Journal',
		'order'           => 30,
		'content'         => '<p>Des séances racontées en détail et des conseils pratiques pour préparer une demande en mariage, une séance couple ou un mariage à Paris.</p>',
		'seo_title'       => 'Journal — histoires et conseils | Enes Dogan',
		'seo_description' => 'Séances racontées en détail et conseils pratiques pour préparer une demande en mariage, une séance couple ou un mariage à Paris.',
	)
);

$contact = enesdogan_seed_page(
	array(
		'slug'            => 'contact',
		'title'           => 'Contact',
		'template'        => 'templates/page-contact.php',
		'order'           => 50,
		'content'         => '<p>Dites-moi ce que vous avez en tête : la date, le lieu si vous en avez déjà un, et ce que vous aimeriez garder de ce moment. Je réponds sous 48 heures, toujours personnellement.</p><p>Pour une demande en mariage, précisez si la personne concernée doit rester dans l’ignorance — j’ai l’habitude, et j’adapte les échanges en conséquence.</p>',
		'seo_title'       => 'Contact — réserver une séance photo à Paris | Enes Dogan',
		'seo_description' => 'Réservez votre séance photo à Paris ou demandez un devis pour un mariage ou un projet professionnel. Réponse sous 48 heures.',
	)
);

update_field( 'page_eyebrow', 'Écrivez-moi', $contact );
update_field( 'contact_dialogue_title', 'C’est un dialogue, pas un monologue', $contact );
update_field( 'contact_dialogue_text', 'Je réponds à chaque message personnellement, sous 48 heures, même quand la réponse est « je ne suis pas la bonne personne pour ça ». Dites-moi simplement ce que vous avez en tête.', $contact );
update_field( 'contact_pro_title', 'Vous êtes une entreprise ?', $contact );
update_field( 'contact_pro_text', 'Personal branding, événement, restaurant, campagne : décrivez le projet et l’usage prévu des images, je reviens vers vous avec une proposition chiffrée.', $contact );
update_field(
	'page_slides',
	array(
		enesdogan_slide( 'page_slides', $media, 'couple:1', 'Prenons contact', 'réponse sous 48 heures', '', '' ),
	),
	$contact
);

// Deferred until $contact exists — the portfolio slide links to it.
update_field(
	'page_slides',
	array(
		enesdogan_slide( 'page_slides', $media, 'couple:5', 'Mon travail', 'Une sélection de séances', 'Réserver une séance', get_permalink( $contact ) ),
	),
	$portfolio
);

$giftcards = enesdogan_seed_page(
	array(
		'slug'            => 'cartes-cadeaux',
		'title'           => 'Cartes cadeaux',
		'template'        => 'templates/page-giftcards.php',
		'order'           => 60,
		'content'         => '<p>Offrir une séance, c’est offrir une matinée à Paris et une trentaine d’images que l’on garde vingt ans. La carte est envoyée par e-mail au destinataire, avec votre message, et reste valable un an.</p>',
		'seo_title'       => 'Cartes cadeaux — offrir une séance photo à Paris',
		'seo_description' => 'Offrez une séance photo à Paris : montant au choix à partir de 50 €, carte envoyée par e-mail avec votre message, valable un an.',
	)
);

update_field( 'page_eyebrow', 'Offrir', $giftcards );
update_field( 'about_image', $media['couple:0'] ?? 0, $giftcards );

$legal = enesdogan_seed_page(
	array(
		'slug'            => 'mentions-legales',
		'title'           => 'Mentions légales',
		'content'         => '<p>Éditeur du site : Enes Dogan Photography, Paris, France. Directeur de la publication : Enes Dogan.</p><p>Hébergement : à compléter avant la mise en ligne.</p><p>L’ensemble des photographies présentées sur ce site est protégé par le droit d’auteur. Toute reproduction sans autorisation écrite est interdite.</p>',
		'seo_title'       => 'Mentions légales | Enes Dogan Photography',
		'seo_description' => 'Mentions légales du site Enes Dogan Photography : éditeur, directeur de la publication, hébergement et droits d’auteur.',
	)
);

$privacy = enesdogan_seed_page(
	array(
		'slug'            => 'confidentialite',
		'title'           => 'Politique de confidentialité',
		'content'         => '<p>Les informations transmises via le formulaire de contact servent uniquement à répondre à votre demande. Elles ne sont ni revendues ni transmises à des tiers.</p><p>Conformément au RGPD, vous pouvez demander l’accès, la rectification ou la suppression de vos données à tout moment en écrivant à l’adresse de contact indiquée sur ce site.</p>',
		'seo_title'       => 'Politique de confidentialité | Enes Dogan Photography',
		'seo_description' => 'Comment sont traitées les données transmises via le formulaire de contact, et comment exercer vos droits RGPD.',
	)
);

update_field( 'page_intro', '<p>Des séances racontées en détail — ce que les gens voulaient, ce qui a compliqué la journée, et ce qui est resté. Plus quelques conseils pratiques pour préparer la vôtre.</p>', $journal );
update_field( 'journal_cta_title', 'Racontons la vôtre', $journal );
update_field( 'journal_cta_text', 'Chaque séance commence par une conversation. Dites-moi ce que vous avez en tête et je vous répondrai franchement, même si la réponse est « ce n’est pas pour moi ».', $journal );
update_field( 'journal_cta_label', 'Écrivez-moi', $journal );
update_field( 'journal_cta_image', $media['couple:4'] ?? 0, $journal );
update_field( 'journal_closing_title', 'Commencez à vivre votre rêve', $journal );
update_field(
	'journal_closing_images',
	array_values( array_filter( array(
		$media['proposal:0'] ?? 0, $media['engagement:0'] ?? 0, $media['wedding:0'] ?? 0,
		$media['couple:0'] ?? 0, $media['family:0'] ?? 0, $media['vacation:0'] ?? 0,
	) ) ),
	$journal
);

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $journal );

require __DIR__ . '/services.php';
require __DIR__ . '/journal.php';
require __DIR__ . '/brands.php';

/* ---------------------------------------------------------------------------
 * Homepage fields
 * ------------------------------------------------------------------------- */

WP_CLI::log( '— Homepage' );

$service_urls = array();

foreach ( $GLOBALS['enesdogan_service_ids'] as $slug => $id ) {
	$service_urls[ $slug ] = get_permalink( $id );
}

update_field(
	'hero_slides',
	array(
		enesdogan_slide( 'hero_slides', $media, 'proposal:0', 'Elle a dit oui', 'Demandes en mariage à Paris', 'Voir la prestation', $service_urls['demande-en-mariage'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'couple:0', 'Rien que vous deux', 'Séances couple', 'Voir la prestation', $service_urls['couple'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'engagement:0', 'Avant le grand jour', 'Fiançailles', 'Voir la prestation', $service_urls['fiancailles'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'wedding:0', 'Le jour même', 'Mariages', 'Voir la prestation', $service_urls['mariage'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'family:0', 'Tous ensemble', 'Portraits de famille', 'Voir la prestation', $service_urls['famille'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'vacation:0', 'De passage à Paris', 'Séances vacances', 'Voir la prestation', $service_urls['vacances'] ?? '' ),
		enesdogan_slide( 'hero_slides', $media, 'proposal:3', 'La lumière du matin', 'Trocadéro, 7 h 12', 'Réserver une séance', get_permalink( $contact ) ),
		enesdogan_slide( 'hero_slides', $media, 'couple:4', 'Paris vous va bien', 'Photographie éditoriale', 'Découvrir le studio', get_permalink( $about ) ),
	),
	$home
);

// Collage — four images, in the reference's slot order:
// large left, upper middle, tall right, lower middle.
update_field( 'collage_heading', 'Le plus beau reste à venir', $home );
update_field(
	'collage_images',
	array_values(
		array_filter(
			array(
				$media['engagement:1'] ?? 0,  // large left
				$media['branding:5'] ?? 0,    // upper middle
				$media['wedding:4'] ?? 0,     // tall right
				$media['couple:2'] ?? 0,      // lower middle
			)
		)
	),
	$home
);

update_field( 'statement_words', 'Vrai, Intentionnel, Intemporel', $home );

update_field( 'stories_eyebrow', 'Dernières', $home );
update_field( 'journal_title', 'Histoires d’amour et de vie', $home );
update_field( 'journal_count', 3, $home );

// Service tagline row, immediately before the testimonials.
update_field( 'tagline_eyebrow', 'On me trouve le plus souvent derrière', $home );
update_field( 'tagline_text', 'Demandes en mariage & fiançailles - Couples & familles - Mariages & séjours à Paris', $home );

// Closing strip — six images, full width, just above the footer.
update_field( 'closing_title', 'Commencez à vivre votre rêve', $home );
update_field(
	'closing_images',
	array_values(
		array_filter(
			array(
				$media['wedding:1'] ?? 0,
				$media['family:1'] ?? 0,
				$media['proposal:2'] ?? 0,
				$media['couple:4'] ?? 0,
				$media['engagement:3'] ?? 0,
				$media['vacation:3'] ?? 0,
			)
		)
	),
	$home
);

update_field( 'about_image', $media['about:0'] ?? 0, $home );
// Three-image collage, in the reference's slot order: small top, large right, mid.
update_field(
	'about_images',
	array_values(
		array_filter(
			array(
				$media['about:1'] ?? 0,   // small, top
				$media['about:0'] ?? 0,   // large, right
				$media['about:5'] ?? 0,   // medium, middle
			)
		)
	),
	$home
);
update_field( 'about_title', 'Bonjour, c’est Enes', $home );
/*
 * Three paragraphs, written to the reference's own measure: 369px wide at
 * 18/36, filling roughly 504px so the button below lands where the reference
 * puts it.
 */
update_field( 'about_text', '<p>Je photographie des couples et des familles à Paris depuis bientôt dix ans. J’aime les débuts maladroits, les fous rires imprévus, et cette minute où les gens oublient l’appareil.</p><p>Je travaille en lumière naturelle, je dirige très peu, et je préfère une image imparfaite mais vraie à une pose irréprochable et vide.</p><p>Si vous venez de loin, je vous dirai à quelle heure la ville est encore à nous. Si vous habitez ici, je vous emmènerai sans doute dans une rue que vous n’aviez jamais remarquée.</p>', $home );

update_field( 'testimonials_title', 'Leurs mots', $home );

update_field( 'cta_image', $media['vacation:1'] ?? 0, $home );
update_field( 'cta_title', 'Racontons votre histoire', $home );
update_field( 'cta_label', 'Réserver une séance', $home );
update_field( 'cta_url', array( 'title' => 'Réserver une séance', 'url' => get_permalink( $contact ), 'target' => '' ), $home );

/* ---------------------------------------------------------------------------
 * Testimonials
 * ------------------------------------------------------------------------- */

WP_CLI::log( '— Témoignages' );

$testimonials = array(
	array(
		'slug'    => 'camille-et-julien',
		'author'  => 'Camille & Julien',
		'context' => 'Demande en mariage, Trocadéro',
		'quote'   => 'Enes était déjà en place quand nous sommes arrivés, invisible parmi les visiteurs du Trocadéro. Julien n’a rien vu venir, et moi je n’ai rien vu du tout — sauf lui. Tout ce que nous avions répété s’est envolé en trois secondes.\n\nCe que je n’avais pas anticipé, c’est à quel point les minutes d’après compteraient. Enes nous a laissés respirer, appeler nos parents, rire bêtement, et il a continué à photographier sans jamais nous demander de recommencer quoi que ce soit.\n\nLes photos sont arrivées dix jours plus tard. Nous les avons regardées trois fois de suite en pleurant, puis nous les avons envoyées à toute la famille. Un an après, celle où je découvre la bague est encadrée dans notre entrée.',
		'order'   => 1,
	),
	array(
		'slug'    => 'the-hartleys',
		'author'  => 'La famille Hartley',
		'context' => 'Séance famille, Île de la Cité',
		'quote'   => 'Nous étions six, dont deux enfants de moins de quatre ans, et nous étions certains que ce serait un désastre. Enes a laissé les petits courir et a photographié autour d’eux. Ce sont les seules photos de famille où nous nous reconnaissons vraiment.',
		'order'   => 2,
	),
	array(
		'slug'    => 'sofia-e-marco',
		'author'  => 'Sofia & Marco',
		'context' => 'Séance couple, Montmartre',
		'quote'   => 'Nous ne savions absolument pas quoi faire de nos mains. Au bout de dix minutes nous avions oublié qu’on nous photographiait. C’est exactement ce que nous espérions et que nous n’osions pas demander.',
		'order'   => 3,
	),
);

$kudos_photos = array( $media['wedding:2'] ?? 0, $media['family:2'] ?? 0, $media['couple:1'] ?? 0 );

foreach ( $testimonials as $i => $testimonial ) {
	$kudos_id = enesdogan_seed_testimonial( $testimonial );

	// The spotlight layout leads with a photo, so every testimonial needs one.
	if ( $kudos_id && ! empty( $kudos_photos[ $i ] ) ) {
		set_post_thumbnail( $kudos_id, (int) $kudos_photos[ $i ] );
	}
}

/* ---------------------------------------------------------------------------
 * Menus
 * ------------------------------------------------------------------------- */

WP_CLI::log( '— Menus' );

$service_children = array();

foreach ( $GLOBALS['enesdogan_service_labels'] as $slug => $label ) {
	$service_children[] = array( 'title' => $label, 'page' => $GLOBALS['enesdogan_service_ids'][ $slug ] ?? 0 );
}

$sector_children = array();

foreach ( $GLOBALS['enesdogan_sector_labels'] as $slug => $label ) {
	$sector_children[] = array( 'title' => $label, 'page' => $GLOBALS['enesdogan_sector_ids'][ $slug ] ?? 0 );
}

if ( ! empty( $GLOBALS['enesdogan_brands_page'] ) ) {
	$sector_children[] = array( 'title' => 'Marques en lumière', 'page' => $GLOBALS['enesdogan_brands_page'] );
}

enesdogan_seed_menu(
	'Menu principal',
	'primary',
	array(
		array( 'title' => 'À propos', 'page' => $about ),
		array( 'title' => 'Portfolio', 'page' => $portfolio ),
		array( 'title' => 'Prestations', 'page' => $services, 'children' => $service_children ),
		array( 'title' => 'Professionnels', 'page' => $business, 'children' => $sector_children ),
		array( 'title' => 'Journal', 'page' => $journal ),
		array( 'title' => 'Cartes cadeaux', 'page' => $giftcards ),
		array(
			'title'    => 'Contact',
			'page'     => $contact,
			'children' => array(
				array( 'title' => 'Vous êtes une entreprise ?', 'page' => $contact, 'anchor' => 'professionnels' ),
			),
		),
	)
);

enesdogan_seed_menu(
	'Pied de page',
	'footer',
	array(
		array( 'title' => 'Portfolio', 'page' => $portfolio ),
		array( 'title' => 'Prestations', 'page' => $services ),
		array( 'title' => 'Professionnels', 'page' => $business ),
		array( 'title' => 'Journal', 'page' => $journal ),
		array( 'title' => 'Cartes cadeaux', 'page' => $giftcards ),
		array( 'title' => 'Contact', 'page' => $contact ),
	)
);

enesdogan_seed_menu(
	'Mentions légales',
	'legal',
	array(
		array( 'title' => 'Mentions légales', 'page' => $legal ),
		array( 'title' => 'Confidentialité', 'page' => $privacy ),
	)
);

/* ---------------------------------------------------------------------------
 * Theme options
 * ------------------------------------------------------------------------- */

WP_CLI::log( '— Réglages du thème' );

update_field( 'wordmark_name', 'Enes Dogan', 'option' );
update_field( 'wordmark_suffix', 'Photography', 'option' );
update_field( 'contact_email', 'bonjour@enesdoganphotography.com', 'option' );
update_field( 'contact_phone', '+33 6 22 73 10 71', 'option' );
update_field( 'contact_city', 'Paris, France', 'option' );

update_field(
	'social_links',
	array(
		/*
		 * Real profiles only. sameAs asserts which accounts belong to this
		 * business, so a bare network domain there is a claim we cannot support —
		 * and the schema builder drops any URL without a profile path anyway.
		 * Add Pinterest and LinkedIn here when the accounts exist.
		 */
		array( 'social_label' => 'Instagram', 'social_url' => 'https://www.instagram.com/enesdoganv/' ),
	),
	'option'
);

// Hub references — templates read these instead of guessing slugs.
update_field( 'services_hub_page', $services, 'option' );
update_field( 'business_hub_page', $business, 'option' );

update_field( 'footer_tagline', 'Photographe de couple et de famille à Paris. Demandes en mariage, fiançailles, mariages et portraits, en lumière naturelle.', 'option' );
update_field( 'footer_copyright', '© ' . gmdate( 'Y' ) . ' Enes Dogan Photography — Tous droits réservés', 'option' );

// The banner ships enabled with a placeholder campaign so the mechanism is
// visible; the real copy, code and year are set by the client in wp-admin.
update_field( 'announcement_enabled', 1, 'option' );
update_field( 'announcement_campaign_id', 'proposal-2027', 'option' );
update_field( 'announcement_text', 'Réservez dès maintenant votre demande en mariage 2027 — 10 % pour les prévoyants.', 'option' );
update_field( 'announcement_code', 'PARIS2027', 'option' );
update_field( 'announcement_cta_label', 'En profiter', 'option' );
update_field( 'announcement_cta_url', get_permalink( $contact ), 'option' );

update_field(
	'giftcard_presets',
	array(
		array( 'giftcard_preset_amount' => 100 ),
		array( 'giftcard_preset_amount' => 250 ),
		array( 'giftcard_preset_amount' => 500 ),
	),
	'option'
);
update_field( 'giftcard_min', 50, 'option' );
update_field( 'giftcard_max', 2000, 'option' );

flush_rewrite_rules();

WP_CLI::success( 'Seed terminé.' );
