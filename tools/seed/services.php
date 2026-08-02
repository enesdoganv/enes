<?php
/**
 * Seeds the six service hubs and the four business sectors.
 *
 * Both use the same field set and the same template, so they are seeded by one
 * loop over one data shape.
 *
 * @package EnesDogan
 *
 * @var array<string,int> $media    Media map, from run.php.
 * @var int               $services Services index page ID.
 * @var int               $business Business index page ID.
 * @var int               $contact  Contact page ID.
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

WP_CLI::log( '— Prestations et secteurs' );

$enesdogan_contact_url = get_permalink( $contact );

/**
 * Build a gallery ID list from a media category.
 *
 * @param array<string,int> $media Media map.
 * @return array<int,int>
 */
$gallery = static function ( array $media, string $category, int $from = 1, int $count = 5 ): array {
	$ids = array();

	for ( $i = $from; $i < $from + $count; $i++ ) {
		if ( ! empty( $media[ $category . ':' . $i ] ) ) {
			$ids[] = $media[ $category . ':' . $i ];
		}
	}

	return $ids;
};

$definitions = array(

	/* ---------------------------------------------------------------- Services */

	array(
		'group'     => 'service',
		'slug'      => 'demande-en-mariage',
		'subtitle'  => 'Trocadéro & Montmartre',
		'title'     => 'Demande en mariage',
		'label'     => 'Demande en mariage',
		'parent'    => $services,
		'order'     => 1,
		'media'     => 'proposal',
		'eyebrow'   => 'La prestation phare',
		'intro'     => '<p>Vous avez une bague dans la poche et une seule chance de bien faire. Je suis là avant vous, déjà en place, invisible — et je photographie tout, du premier genou à terre jusqu’aux appels passés aux parents dix minutes plus tard.</p><p>Trocadéro, pont Bir-Hakeim, Montmartre au lever du jour, jardins du Palais-Royal : je connais les heures où ces endroits sont encore calmes. Nous choisissons ensemble, en fonction de votre histoire et de l’heure à laquelle votre partenaire accepte de sortir sans poser de questions.</p>',
		'price'     => 450,
		'includes'  => array(
			array( 'include_title' => 'Repérage et plan B', 'include_detail' => 'Nous choisissons le lieu, l’heure exacte et un scénario de repli en cas de pluie.' ),
			array( 'include_title' => '45 minutes de couverture', 'include_detail' => 'La demande, la réaction, et la séance couple qui suit dans la foulée.' ),
			array( 'include_title' => 'Photographe discret', 'include_detail' => 'Je me fonds parmi les touristes : votre partenaire ne me repère jamais avant le grand moment.' ),
			array( 'include_title' => '60 photos retouchées', 'include_detail' => 'Galerie privée en ligne, téléchargement haute définition, sous 10 jours ouvrés.' ),
			array( 'include_title' => 'Aperçu sous 24 h', 'include_detail' => 'Cinq images envoyées le lendemain, pour l’annonce aux proches.' ),
			array( 'include_title' => 'Droits d’usage privés', 'include_detail' => 'Impression, partage et faire-part : les images sont à vous.' ),
		),
		'faq'       => array(
			array( 'faq_question' => 'Comment faites-vous pour rester invisible ?', 'faq_answer' => 'J’arrive vingt à trente minutes avant vous et je me place à distance avec un téléobjectif, comme n’importe quel visiteur. Nous convenons d’un signal discret pour que je sache que le moment approche.' ),
			array( 'faq_question' => 'Et s’il pleut ?', 'faq_answer' => 'Nous décidons ensemble la veille au soir. Soit nous décalons d’une heure, soit nous basculons sur le lieu couvert prévu au moment de la réservation — c’est inclus, sans supplément.' ),
			array( 'faq_question' => 'Peut-on continuer la séance après la demande ?', 'faq_answer' => 'C’est prévu : les quarante-cinq minutes couvrent la demande et la séance couple qui suit. C’est souvent le meilleur moment, parce que la tension est retombée.' ),
			array( 'faq_question' => 'Combien de temps à l’avance faut-il réserver ?', 'faq_answer' => 'Trois à quatre semaines en moyenne. En haute saison, comptez plutôt deux mois. Si votre date est proche, écrivez-moi quand même — il reste parfois de la place.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'couple',
		'subtitle' => 'Paris, à deux',
		'title'    => 'Séance couple',
		'label'    => 'Couple',
		'parent'   => $services,
		'order'    => 2,
		'media'    => 'couple',
		'eyebrow'  => 'Rien que vous deux',
		'intro'    => '<p>Une heure dans Paris, sans occasion particulière. Pas d’anniversaire à fêter, pas de bague à sortir — juste vous deux tels que vous êtes en ce moment de votre vie.</p><p>Nous marchons, nous discutons, je photographie. Je donne quelques directions au début, le temps que vous oubliiez l’appareil, puis je me tais.</p>',
		'price'    => 390,
		'includes' => array(
			array( 'include_title' => '1 heure de séance', 'include_detail' => 'Un ou deux quartiers, à pied, à votre rythme.' ),
			array( 'include_title' => 'Choix du lieu', 'include_detail' => 'Nous décidons ensemble à partir de ce que vous aimez, pas d’une liste imposée.' ),
			array( 'include_title' => '50 photos retouchées', 'include_detail' => 'Galerie privée, téléchargement haute définition sous 10 jours.' ),
			array( 'include_title' => 'Conseils tenue et lumière', 'include_detail' => 'Un guide envoyé à la réservation, pour éviter les mauvaises surprises.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Nous ne sommes pas à l’aise devant un appareil.', 'faq_answer' => 'Personne ne l’est les cinq premières minutes. C’est pour cela que la séance dure une heure et non vingt minutes : le début sert à s’habituer, et les meilleures images arrivent presque toujours dans le dernier tiers.' ),
			array( 'faq_question' => 'À quelle heure faut-il prévoir ?', 'faq_answer' => 'Tôt le matin ou dans l’heure qui précède le coucher du soleil. La lumière est plus douce et les lieux sont beaucoup moins fréquentés.' ),
			array( 'faq_question' => 'Peut-on changer de tenue ?', 'faq_answer' => 'Oui, un changement est possible pendant l’heure. Au-delà, mieux vaut prévoir une séance plus longue — écrivez-moi et nous ajusterons.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'fiancailles',
		'subtitle' => 'avant le grand jour',
		'title'    => 'Fiançailles',
		'label'    => 'Fiançailles',
		'parent'   => $services,
		'order'    => 3,
		'media'    => 'engagement',
		'eyebrow'  => 'Avant le grand jour',
		'intro'    => '<p>Entre la demande et le mariage, il y a une période que personne ne photographie jamais — et c’est dommage, parce que c’est souvent la plus légère.</p><p>Une séance de fiançailles sert aussi à quelque chose de très concret : vous apprenez à être photographiés ensemble avant le jour J, et le jour J vous n’y pensez plus.</p>',
		'price'    => 490,
		'includes' => array(
			array( 'include_title' => '1 h 30 de séance', 'include_detail' => 'Deux lieux, avec le temps de souffler entre les deux.' ),
			array( 'include_title' => 'Deux tenues', 'include_detail' => 'Une décontractée, une habillée — le contraste rend la galerie plus vivante.' ),
			array( 'include_title' => '80 photos retouchées', 'include_detail' => 'Galerie privée, téléchargement haute définition sous 10 jours.' ),
			array( 'include_title' => 'Images pour le faire-part', 'include_detail' => 'Un jeu de cadrages verticaux et horizontaux pensés pour l’impression.' ),
			array( 'include_title' => 'Répétition avant le mariage', 'include_detail' => 'Vous saurez exactement comment je travaille le jour du mariage.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Faut-il faire les fiançailles et le mariage avec le même photographe ?', 'faq_answer' => 'Ce n’est pas obligatoire, mais c’est utile : nous nous connaissons déjà le jour du mariage, et vous n’avez plus à vous demander où je suis ni ce que j’attends de vous.' ),
			array( 'faq_question' => 'Quand faut-il la programmer ?', 'faq_answer' => 'Trois à six mois avant le mariage, pour que les images soient disponibles à temps pour les faire-part.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'mariage',
		'subtitle' => 'Paris & ailleurs',
		'title'    => 'Mariage',
		'label'    => 'Mariage',
		'parent'   => $services,
		'order'    => 4,
		'media'    => 'wedding',
		'eyebrow'  => 'Le jour même',
		/*
		 * Quote-based: full wedding coverage varies too much (guest count,
		 * venues, hours, second shooter) for an honest fixed price.
		 */
		'price'    => null,
		'intro'    => '<p>Un mariage ne se résume pas à une durée et à un nombre de photos. Il y a votre nombre d’invités, vos lieux, l’heure à laquelle la fête se termine vraiment, et le fait que vous vouliez ou non des images des préparatifs.</p><p>C’est pour cela que je ne publie pas de tarif fixe : je préfère construire une proposition qui corresponde à votre journée plutôt que de vous vendre une formule dans laquelle il faudrait entrer de force.</p>',
		'includes' => array(
			array( 'include_title' => 'Rendez-vous préparatoire', 'include_detail' => 'Nous passons en revue le déroulé heure par heure, en visio ou autour d’un café.' ),
			array( 'include_title' => 'Couverture continue', 'include_detail' => 'Des préparatifs à la piste de danse, selon la durée convenue ensemble.' ),
			array( 'include_title' => 'Second photographe', 'include_detail' => 'En option, recommandé au-delà de quatre-vingts invités ou sur deux lieux distincts.' ),
			array( 'include_title' => 'Galerie complète retouchée', 'include_detail' => 'Livraison sous quatre semaines, avec un aperçu de quinze images sous 48 heures.' ),
			array( 'include_title' => 'Album imprimé', 'include_detail' => 'En option : album fine art, fabrication européenne, maquette validée par vos soins.' ),
			array( 'include_title' => 'Repérage des lieux', 'include_detail' => 'Inclus pour les mariages parisiens, sur devis en dehors de l’Île-de-France.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Pourquoi pas de tarif affiché ?', 'faq_answer' => 'Parce qu’un mariage de trente personnes dans un jardin et un mariage de deux cents invités sur deux lieux n’ont rien à voir. Un prix d’appel affiché serait faux dans les deux cas. Écrivez-moi : la proposition arrive sous 48 heures.' ),
			array( 'faq_question' => 'Vous déplacez-vous hors de Paris ?', 'faq_answer' => 'Oui, en France comme à l’étranger. Les frais de déplacement et d’hébergement sont indiqués séparément dans le devis, jamais noyés dans le forfait.' ),
			array( 'faq_question' => 'Combien de temps pour recevoir les photos ?', 'faq_answer' => 'Quatre semaines pour la galerie complète, et un aperçu de quinze images sous 48 heures pour les partager à chaud.' ),
			array( 'faq_question' => 'Que se passe-t-il si vous êtes malade le jour J ?', 'faq_answer' => 'Je fais partie d’un réseau de photographes parisiens avec lesquels nous nous couvrons mutuellement. Le contrat prévoit ce cas et le remplaçant travaille dans la même approche.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'elopement',
		'subtitle' => 'se marier à Paris, à deux',
		'title'    => 'Elopement',
		'label'    => 'Elopement',
		'parent'   => $services,
		'order'    => 5,
		'media'    => 'couple',
		'eyebrow'  => 'Rien que vous deux',
		/*
		 * Quote-based, like a full wedding: the day is scoped per couple —
		 * ceremony or not, how many locations, half day or whole — so a headline
		 * package price would be wrong for almost everyone who asks.
		 */
		'price'    => null,
		'intro'    => '<p>Un elopement, c’est un mariage réduit à ce qui compte : vous deux, deux témoins s’il en faut, et une ville qui se réveille autour de vous. Pas de plan de table, pas de trois cents personnes à saluer, pas de journée passée à courir.</p><p>La plupart des couples que j’accompagne pour un elopement viennent de l’étranger. Je connais le déroulé : où l’on peut échanger ses vœux sans être interrompu, à quelle heure les quais sont encore calmes, combien de temps il faut réellement entre deux lieux à pied.</p>',
		'includes' => array(
			array( 'include_title' => 'Un repérage préparé avec vous', 'include_detail' => 'On choisit ensemble les lieux et l’heure, en fonction de la lumière et de l’affluence réelle ce jour-là.' ),
			array( 'include_title' => 'La cérémonie et le reste de la journée', 'include_detail' => 'Des vœux au dîner : je suis là pour la durée dont vous avez besoin, sans forfait horaire artificiel.' ),
			array( 'include_title' => 'Deux à trois lieux dans Paris', 'include_detail' => 'Les trajets sont calculés à pied ou en taxi selon la tenue et la météo.' ),
			array( 'include_title' => 'Galerie complète retouchée', 'include_detail' => 'Livrée sous trois semaines, en haute définition et en version web.' ),
			array( 'include_title' => 'Accompagnement en trois langues', 'include_detail' => 'Français, anglais et turc — utile quand on organise sa journée depuis l’étranger.' ),
			array( 'include_title' => 'Aide au repérage administratif', 'include_detail' => 'Je vous oriente vers les officiants et prestataires habitués aux cérémonies symboliques à Paris.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Quelle est la différence avec un mariage classique ?', 'faq_answer' => 'Le nombre d’invités, et donc le rythme. Un elopement se déroule sans contraintes de groupe : on avance à votre allure, on peut s’arrêter, recommencer, marcher jusqu’au lieu suivant. Photographiquement, cela change tout — il y a beaucoup plus de vrais moments et beaucoup moins de poses.' ),
			array( 'faq_question' => 'Peut-on vraiment se marier légalement à Paris en venant de l’étranger ?', 'faq_answer' => 'Le mariage civil français demande une résidence préalable dans la commune, ce qui est rarement compatible avec un voyage. La plupart des couples venus de l’étranger font donc leur formalité civile dans leur pays et vivent à Paris une cérémonie symbolique — la journée est identique, seule la signature a déjà eu lieu ailleurs.' ),
			array( 'faq_question' => 'Quels lieux conseillez-vous ?', 'faq_answer' => 'Cela dépend de l’heure. Le Trocadéro très tôt, avant les cars de touristes. Le Pont Alexandre III pour la fin de journée. Montmartre si vous voulez marcher et croiser la ville qui vit. On en parle avant, et je vous dis franchement ce qui sera bondé.' ),
			array( 'faq_question' => 'Combien de temps faut-il prévoir ?', 'faq_answer' => 'Une demi-journée suffit pour une cérémonie et deux lieux. Une journée complète permet d’ajouter le début de matinée, le déjeuner et la lumière du soir, qui est souvent la plus belle.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'famille',
		'subtitle' => 'tous ensemble',
		'title'    => 'Famille',
		'label'    => 'Famille',
		'parent'   => $services,
		'order'    => 6,
		'media'    => 'family',
		'eyebrow'  => 'Tous ensemble',
		'intro'    => '<p>Les meilleures photos de famille ne sont presque jamais celles où tout le monde regarde l’objectif en même temps. Je laisse les enfants faire ce qu’ils ont à faire et je photographie autour.</p><p>Il y aura aussi deux ou trois images bien alignées, pour les grands-parents. Mais ce ne sont pas celles que vous encadrerez.</p>',
		'price'    => 420,
		'includes' => array(
			array( 'include_title' => '1 heure de séance', 'include_detail' => 'En extérieur, dans un parc ou un quartier que vous aimez.' ),
			array( 'include_title' => 'Jusqu’à 6 personnes', 'include_detail' => 'Au-delà, écrivez-moi : nous ajustons la durée plutôt que le tarif à l’aveugle.' ),
			array( 'include_title' => '60 photos retouchées', 'include_detail' => 'Galerie privée, téléchargement haute définition sous 10 jours.' ),
			array( 'include_title' => 'Portraits individuels', 'include_detail' => 'Chaque enfant repart avec son propre portrait, en plus des images de groupe.' ),
			array( 'include_title' => 'Rythme adapté aux enfants', 'include_detail' => 'Pauses, goûter, et aucune obligation de tenir en place.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Nos enfants ne tiennent pas en place.', 'faq_answer' => 'Tant mieux. Une séance famille réussie ressemble à une promenade, pas à une séance de pose. Je m’adapte à eux, jamais l’inverse.' ),
			array( 'faq_question' => 'Peut-on faire la séance à la maison ?', 'faq_answer' => 'Oui, si la lumière naturelle est suffisante. Envoyez-moi deux ou trois photos de vos pièces prises au téléphone et je vous dirai si c’est jouable.' ),
			array( 'faq_question' => 'Quelle saison choisir ?', 'faq_answer' => 'Toutes fonctionnent. L’automne à Paris est particulièrement beau, et l’hiver a l’avantage de lieux presque vides.' ),
		),
	),

	array(
		'group'    => 'service',
		'slug'     => 'vacances',
		'subtitle' => 'le temps d’un séjour',
		'title'    => 'Vacances à Paris',
		'label'    => 'Vacances',
		'parent'   => $services,
		'order'    => 7,
		'media'    => 'vacation',
		'eyebrow'  => 'De passage',
		'intro'    => '<p>Vous êtes à Paris pour quatre jours et vous rentrerez avec deux cents photos prises au téléphone, dont aucune où vous êtes tous les deux.</p><p>Une heure suffit à régler ce problème. Nous marchons dans un quartier, je photographie, et vous repartez avec des images qui ressemblent à votre voyage plutôt qu’à une carte postale.</p>',
		'price'    => 350,
		'includes' => array(
			array( 'include_title' => '1 heure de séance', 'include_detail' => 'Un quartier, à pied, à côté de votre hôtel si vous le souhaitez.' ),
			array( 'include_title' => 'Itinéraire suggéré', 'include_detail' => 'Je propose trois options selon l’heure dont vous disposez et vos envies.' ),
			array( 'include_title' => '40 photos retouchées', 'include_detail' => 'Livraison sous 5 jours — souvent avant votre retour.' ),
			array( 'include_title' => 'Séance en français, anglais ou turc', 'include_detail' => 'Aucune barrière de langue pendant la séance.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Nous ne savons pas encore quel jour.', 'faq_answer' => 'Réservez sur la fourchette de dates de votre séjour et nous fixons l’heure exacte une fois la météo connue, deux à trois jours avant.' ),
			array( 'faq_question' => 'Recevrons-nous les photos avant de rentrer ?', 'faq_answer' => 'Le plus souvent, oui : la livraison est sous cinq jours, et un aperçu part dès le lendemain.' ),
			array( 'faq_question' => 'Peut-on inclure les enfants ?', 'faq_answer' => 'Bien sûr. Dites-le au moment de la réservation pour que je prévoie un rythme adapté.' ),
		),
	),

	/* ---------------------------------------------------------------- Sectors */

	array(
		'group'    => 'sector',
		'slug'     => 'personal-branding',
		'subtitle' => 'portraits de marque',
		'title'    => 'Personal branding',
		'label'    => 'Personal branding',
		'parent'   => $business,
		'order'    => 1,
		'media'    => 'branding',
		'eyebrow'  => 'Professionnels',
		'price'    => null,
		'intro'    => '<p>Votre visage est votre première page d’accueil. Une photo de profil prise à la va-vite dit quelque chose de vous, et rarement ce que vous voudriez.</p><p>Une séance de personal branding produit de quoi tenir un an : portraits serrés pour les réseaux, plans plus larges pour votre site, images de vous au travail pour les articles et les interventions.</p>',
		'includes' => array(
			array( 'include_title' => 'Rendez-vous de cadrage', 'include_detail' => 'Nous définissons les usages réels : site, LinkedIn, presse, conférences.' ),
			array( 'include_title' => 'Demi-journée ou journée', 'include_detail' => 'En studio, dans vos bureaux, ou dans un lieu qui vous ressemble.' ),
			array( 'include_title' => 'Plusieurs tenues et cadrages', 'include_detail' => 'De quoi alimenter tous vos supports sans que ce soit visiblement la même photo.' ),
			array( 'include_title' => 'Galerie retouchée', 'include_detail' => 'Formats carrés, verticaux et horizontaux livrés séparément, prêts à publier.' ),
			array( 'include_title' => 'Licence commerciale', 'include_detail' => 'Usage web et presse inclus, détaillé noir sur blanc dans le devis.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Je déteste être photographié.', 'faq_answer' => 'C’est ce que me disent presque tous mes clients en personal branding. Nous commençons par des plans où vous faites quelque chose — travailler, parler, marcher — plutôt que par un portrait frontal. Le regard caméra vient à la fin, quand il est devenu facile.' ),
			array( 'faq_question' => 'Pourquoi un devis plutôt qu’un tarif ?', 'faq_answer' => 'Parce que la durée, le nombre de lieux et l’étendue de la licence changent tout. Décrivez votre besoin et vous recevez une proposition chiffrée sous 48 heures.' ),
		),
	),

	array(
		'group'    => 'sector',
		'slug'     => 'evenements-corporate',
		'subtitle' => 'séminaires & soirées',
		'title'    => 'Événements corporate',
		'label'    => 'Événements corporate',
		'parent'   => $business,
		'order'    => 2,
		'media'    => 'corporate',
		'eyebrow'  => 'Professionnels',
		'price'    => null,
		'intro'    => '<p>Séminaires, lancements, remises de prix, soirées d’équipe : des événements qui coûtent cher à organiser et dont il ne reste souvent que trois photos floues.</p><p>Je couvre la journée entière ou une partie, et je livre vite — parce qu’un compte rendu d’événement publié trois semaines plus tard n’intéresse plus personne.</p>',
		'includes' => array(
			array( 'include_title' => 'Repérage du lieu', 'include_detail' => 'La veille ou le matin même, pour anticiper la lumière et les angles.' ),
			array( 'include_title' => 'Couverture à l’heure', 'include_detail' => 'Vous ne payez que les heures dont vous avez réellement besoin.' ),
			array( 'include_title' => 'Plans larges et portraits', 'include_detail' => 'Ambiance de salle, intervenants, échanges informels, détails de scénographie.' ),
			array( 'include_title' => 'Livraison express', 'include_detail' => 'Une sélection sous 24 heures pour vos réseaux, la galerie complète sous une semaine.' ),
			array( 'include_title' => 'Licence entreprise', 'include_detail' => 'Usage interne, presse et réseaux sociaux, précisé dans le devis.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Pouvez-vous photographier discrètement pendant les prises de parole ?', 'faq_answer' => 'Oui. Je travaille en objectifs lumineux et sans flash pendant les interventions, pour ne pas couper l’attention de la salle.' ),
			array( 'faq_question' => 'Gérez-vous le droit à l’image des participants ?', 'faq_answer' => 'Je fournis un modèle d’affichage et de mention à intégrer à vos inscriptions. La collecte des accords reste de votre côté, en tant qu’organisateur.' ),
		),
	),

	array(
		'group'    => 'sector',
		'slug'     => 'gastronomie-hotellerie',
		'subtitle' => 'restaurants & hôtels',
		'title'    => 'Gastronomie & hôtellerie',
		'label'    => 'Gastronomie & hôtellerie',
		'parent'   => $business,
		'order'    => 3,
		'media'    => 'gastronomy',
		'eyebrow'  => 'Professionnels',
		'price'    => null,
		'intro'    => '<p>Un plat se photographie dans les quatre-vingt-dix secondes qui suivent le dressage. Passé ce délai, il est toujours comestible mais il n’est plus photogénique.</p><p>Je travaille au rythme de la cuisine, pas l’inverse : en lumière naturelle quand c’est possible, sans styliste, sans plat factice, avec ce que vous servez réellement.</p>',
		'includes' => array(
			array( 'include_title' => 'Visite préalable', 'include_detail' => 'Nous repérons la lumière du lieu selon les heures et choisissons les plats à photographier.' ),
			array( 'include_title' => 'Plats, salle et équipe', 'include_detail' => 'La carte, l’ambiance des tables, et les portraits en cuisine.' ),
			array( 'include_title' => 'Retouche fidèle', 'include_detail' => 'Les couleurs correspondent à l’assiette réelle — le client ne doit pas être déçu à table.' ),
			array( 'include_title' => 'Formats plateformes', 'include_detail' => 'Recadrages livrés pour la carte, le site, les réseaux et les plateformes de réservation.' ),
			array( 'include_title' => 'Licence commerciale', 'include_detail' => 'Usage web, print et affichage, détaillé dans le devis.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Faut-il fermer le restaurant ?', 'faq_answer' => 'Non. Je photographie généralement entre les services, ou en salle pendant le service pour les images d’ambiance. Nous calons le planning sur le vôtre.' ),
			array( 'faq_question' => 'Combien de plats en une session ?', 'faq_answer' => 'Entre dix et quinze sur une demi-journée, en fonction de la complexité du dressage. Nous fixons la liste ensemble à l’avance.' ),
		),
	),

	array(
		'group'    => 'sector',
		'slug'     => 'lifestyle-commercial',
		'subtitle' => 'campagnes & lookbooks',
		'title'    => 'Lifestyle & commercial',
		'label'    => 'Lifestyle & commercial',
		'parent'   => $business,
		'order'    => 4,
		'media'    => 'commercial',
		'eyebrow'  => 'Professionnels',
		'price'    => null,
		'intro'    => '<p>Campagnes de marque, lookbooks, visuels produit mis en situation : des images faites pour être publiées, avec des gens dedans qui n’ont pas l’air de poser.</p><p>J’interviens du repérage à la livraison, avec ou sans direction artistique de votre côté.</p>',
		'includes' => array(
			array( 'include_title' => 'Note d’intention', 'include_detail' => 'Références visuelles et intentions validées avant la prise de vue.' ),
			array( 'include_title' => 'Repérage et logistique', 'include_detail' => 'Lieux, autorisations de tournage, planning de la journée.' ),
			array( 'include_title' => 'Production sur mesure', 'include_detail' => 'Modèles, stylisme et assistants coordonnés selon le budget convenu.' ),
			array( 'include_title' => 'Sélection accompagnée', 'include_detail' => 'Nous choisissons ensemble les images retenues avant la retouche finale.' ),
			array( 'include_title' => 'Licence négociée', 'include_detail' => 'Durée, territoires et supports définis précisément dans le devis.' ),
		),
		'faq'      => array(
			array( 'faq_question' => 'Travaillez-vous avec notre direction artistique ?', 'faq_answer' => 'Volontiers. Si vous avez déjà une DA, je m’aligne sur elle. Sinon, je propose une note d’intention que nous validons avant la prise de vue.' ),
			array( 'faq_question' => 'Comment sont calculés les droits d’utilisation ?', 'faq_answer' => 'Selon la durée, les territoires et les supports. Tout est écrit dans le devis : il n’y a jamais de facture surprise après diffusion.' ),
		),
	),
);


/*
 * Reference /wedding-services/ blocks (AUDIT-SERVICE-DETAIL.md), per page.
 * Sector pages get the commercial variants; services get session variants.
 */
$enesdogan_blocks = array(
	'demande-en-mariage' => array(
		'locations' => 'Trocadéro // Bir-Hakeim // Montmartre',
		'packages'  => array(
			array( 'package_name' => 'La demande', 'package_price' => 'À partir de 450 €', 'package_items' => "45 minutes de couverture\n60 photos retouchées\nAperçu sous 24 h\nRepérage et plan B" ),
			array( 'package_name' => 'Demande + séance', 'package_price' => 'À partir de 690 €', 'package_items' => "1 h 30 de couverture\n100 photos retouchées\nDeux lieux\nAperçu sous 24 h" ),
			array( 'package_name' => 'Le week-end', 'package_price' => 'À partir de 1 200 €', 'package_items' => "Demande + séance couple\nSéance le lendemain\n180 photos retouchées\nTirages fine art" ),
		),
		'steps'     => array(
			array( 'step_title' => 'On se parle', 'step_text' => 'Vous me racontez votre projet, la date, et si votre partenaire doit rester dans l’ignorance.' ),
			array( 'step_title' => 'On choisit le lieu et l’heure', 'step_text' => 'Je vous propose deux ou trois options selon la lumière et l’affluence, avec un plan B couvert.' ),
			array( 'step_title' => 'Le jour J', 'step_text' => 'J’arrive avant vous et je me fonds parmi les visiteurs. Vous n’avez qu’à faire ce que vous étiez venu faire.' ),
			array( 'step_title' => 'L’après', 'step_text' => 'La séance couple enchaîne dans la foulée, quand la tension est retombée. C’est souvent le meilleur moment.' ),
			array( 'step_title' => 'La livraison', 'step_text' => 'Cinq images dès le lendemain pour l’annonce, la galerie complète sous dix jours.' ),
		),
		'travel'    => 'Je me déplace partout en Île-de-France, et ailleurs en France sur devis.',
		'addons'    => array(
			array( 'addon_name' => 'Séance prolongée', 'addon_price' => '+150 €' ),
			array( 'addon_name' => 'Second photographe', 'addon_price' => '+250 €' ),
			array( 'addon_name' => 'Album fine art', 'addon_price' => '+320 €' ),
			array( 'addon_name' => 'Tirages 30×40', 'addon_price' => '+90 €' ),
		),
		'category'  => 'Demande en mariage',
	),
	'couple' => array(
		'locations' => 'Montmartre // Marais // Île Saint-Louis',
		'packages'  => array(
			array( 'package_name' => 'L’heure', 'package_price' => 'À partir de 390 €', 'package_items' => "1 heure de séance\n50 photos retouchées\nUn quartier\nGuide tenue et lumière" ),
			array( 'package_name' => 'La demi-journée', 'package_price' => 'À partir de 650 €', 'package_items' => "2 h 30 de séance\n90 photos retouchées\nDeux quartiers\nDeux tenues" ),
			array( 'package_name' => 'Le séjour', 'package_price' => 'À partir de 1 100 €', 'package_items' => "Deux séances sur deux jours\n150 photos retouchées\nLever et coucher du soleil" ),
		),
		'steps'     => array(
			array( 'step_title' => 'On choisit le quartier', 'step_text' => 'À partir de ce que vous aimez, pas d’une liste imposée.' ),
			array( 'step_title' => 'On cale l’heure', 'step_text' => 'Tôt le matin ou avant le coucher du soleil — la lumière et le calme changent tout.' ),
			array( 'step_title' => 'On marche', 'step_text' => 'Je donne quelques directions au début, puis je me tais et je photographie.' ),
			array( 'step_title' => 'La livraison', 'step_text' => 'Galerie privée sous dix jours, téléchargement haute définition.' ),
		),
		'travel'    => 'Paris et proche banlieue inclus. Ailleurs en France, écrivez-moi.',
		'addons'    => array(
			array( 'addon_name' => 'Tenue supplémentaire', 'addon_price' => '+80 €' ),
			array( 'addon_name' => 'Séance argentique', 'addon_price' => '+180 €' ),
			array( 'addon_name' => 'Tirages 30×40', 'addon_price' => '+90 €' ),
			array( 'addon_name' => 'Livraison express', 'addon_price' => '+120 €' ),
		),
		'category'  => 'Couple',
	),
	'fiancailles' => array(
		'locations' => 'Trocadéro // Tuileries // Buttes-Chaumont',
		'packages'  => array(
			array( 'package_name' => 'Essentiel', 'package_price' => 'À partir de 490 €', 'package_items' => "1 h 30 de séance\n80 photos retouchées\nDeux tenues\nImages pour le faire-part" ),
			array( 'package_name' => 'Complet', 'package_price' => 'À partir de 790 €', 'package_items' => "2 h 30 de séance\n120 photos retouchées\nTrois lieux\nTirages inclus" ),
		),
		'steps'     => array(
			array( 'step_title' => 'On prépare', 'step_text' => 'Trois à six mois avant le mariage, pour que les faire-part partent à temps.' ),
			array( 'step_title' => 'Deux tenues, deux lieux', 'step_text' => 'Une décontractée, une habillée — la galerie devient beaucoup plus riche.' ),
			array( 'step_title' => 'La répétition', 'step_text' => 'Vous apprenez comment je travaille, et le jour J vous n’y pensez plus.' ),
			array( 'step_title' => 'La livraison', 'step_text' => 'Sous dix jours, avec des cadrages pensés pour l’impression.' ),
		),
		'travel'    => 'Déplacement inclus dans Paris ; devis simple pour le reste de la France.',
		'addons'    => array(
			array( 'addon_name' => 'Troisième tenue', 'addon_price' => '+80 €' ),
			array( 'addon_name' => 'Faire-part imprimés', 'addon_price' => 'sur devis' ),
			array( 'addon_name' => 'Album fine art', 'addon_price' => '+320 €' ),
			array( 'addon_name' => 'Séance argentique', 'addon_price' => '+180 €' ),
		),
		'category'  => 'Fiançailles',
	),
	'mariage' => array(
		'locations' => 'Paris // Normandie // Provence // Toscane',
		'packages'  => array(
			array( 'package_name' => 'La cérémonie', 'package_price' => 'Sur devis', 'package_items' => "Préparatifs et cérémonie\n6 heures de couverture\nGalerie complète retouchée\nAperçu sous 48 h" ),
			array( 'package_name' => 'La journée', 'package_price' => 'Sur devis', 'package_items' => "Des préparatifs à la piste de danse\n10 à 12 heures\nSecond photographe en option\nRepérage inclus" ),
			array( 'package_name' => 'Le week-end', 'package_price' => 'Sur devis', 'package_items' => "Veille, jour J et lendemain\nSecond photographe inclus\nAlbum fine art\nDéplacement compris" ),
		),
		'steps'     => array(
			array( 'step_title' => 'Le premier échange', 'step_text' => 'Un café ou une visio : la date, les lieux, le nombre d’invités, ce qui compte pour vous.' ),
			array( 'step_title' => 'La proposition', 'step_text' => 'Une proposition chiffrée sous 48 heures, construite sur votre journée réelle.' ),
			array( 'step_title' => 'Le repérage', 'step_text' => 'Je visite les lieux et nous passons le déroulé heure par heure.' ),
			array( 'step_title' => 'Le jour J', 'step_text' => 'Je suis là avant les préparatifs et je pars quand la fête est lancée.' ),
			array( 'step_title' => 'Après', 'step_text' => 'Quinze images sous 48 heures, la galerie complète sous quatre semaines.' ),
		),
		'travel'    => 'Je me déplace en France comme à l’étranger — frais indiqués séparément, jamais noyés dans le forfait.',
		'addons'    => array(
			array( 'addon_name' => 'Second photographe', 'addon_price' => '+450 €' ),
			array( 'addon_name' => 'Album fine art', 'addon_price' => '+480 €' ),
			array( 'addon_name' => 'Séance de fiançailles', 'addon_price' => '+390 €' ),
			array( 'addon_name' => 'Heure supplémentaire', 'addon_price' => '+220 €' ),
		),
		'category'  => 'Mariage',
	),
	'famille' => array(
		'locations' => 'Monceau // Buttes-Chaumont // Chez vous',
		'packages'  => array(
			array( 'package_name' => 'La séance', 'package_price' => 'À partir de 420 €', 'package_items' => "1 heure en extérieur\nJusqu’à 6 personnes\n60 photos retouchées\nPortraits individuels" ),
			array( 'package_name' => 'La grande famille', 'package_price' => 'À partir de 680 €', 'package_items' => "2 heures\nJusqu’à 12 personnes\n100 photos retouchées\nDeux lieux" ),
		),
		'steps'     => array(
			array( 'step_title' => 'On choisit le moment', 'step_text' => 'Le matin, après le petit-déjeuner et avant la sieste — un enfant fatigué ne donnera rien.' ),
			array( 'step_title' => 'On se promène', 'step_text' => 'Les enfants font ce qu’ils ont à faire, je photographie autour.' ),
			array( 'step_title' => 'La photo alignée', 'step_text' => 'On la fait en une minute, en début de séance, pendant que l’attention est disponible.' ),
			array( 'step_title' => 'La livraison', 'step_text' => 'Galerie privée sous dix jours, avec le portrait de chaque enfant.' ),
		),
		'travel'    => 'Paris et petite couronne. Séance à domicile possible si la lumière naturelle suffit.',
		'addons'    => array(
			array( 'addon_name' => 'Personne supplémentaire', 'addon_price' => '+40 €' ),
			array( 'addon_name' => 'Séance à domicile', 'addon_price' => '+120 €' ),
			array( 'addon_name' => 'Tirages 30×40', 'addon_price' => '+90 €' ),
			array( 'addon_name' => 'Album famille', 'addon_price' => '+280 €' ),
		),
		'category'  => 'Famille',
	),
	'vacances' => array(
		'locations' => 'Montmartre // Marais // Quais de Seine',
		'packages'  => array(
			array( 'package_name' => 'Une heure', 'package_price' => 'À partir de 350 €', 'package_items' => "1 heure, un quartier\n40 photos retouchées\nLivraison sous 5 jours\nItinéraire suggéré" ),
			array( 'package_name' => 'Deux heures', 'package_price' => 'À partir de 590 €', 'package_items' => "2 heures, deux quartiers\n80 photos retouchées\nLivraison sous 5 jours" ),
		),
		'steps'     => array(
			array( 'step_title' => 'Vous réservez une fourchette', 'step_text' => 'Sur les dates de votre séjour ; l’heure exacte se fixe deux à trois jours avant.' ),
			array( 'step_title' => 'On choisit le quartier', 'step_text' => 'Idéalement près de votre hôtel, pour ne pas perdre la séance dans le métro.' ),
			array( 'step_title' => 'On marche une heure', 'step_text' => 'En français, en anglais ou en turc — aucune barrière de langue.' ),
			array( 'step_title' => 'Vous recevez avant de rentrer', 'step_text' => 'Aperçu dès le lendemain, galerie complète sous cinq jours.' ),
		),
		'travel'    => 'Séance dans Paris intra-muros ; Versailles et Giverny sur demande.',
		'addons'    => array(
			array( 'addon_name' => 'Heure supplémentaire', 'addon_price' => '+220 €' ),
			array( 'addon_name' => 'Livraison en 48 h', 'addon_price' => '+90 €' ),
			array( 'addon_name' => 'Séance au lever du soleil', 'addon_price' => '+60 €' ),
			array( 'addon_name' => 'Tirages souvenirs', 'addon_price' => '+70 €' ),
		),
		'category'  => 'Vacances',
	),
);


// Masonry grids for the sector pages (reference `block-photo-grid`).
$enesdogan_grids = array(
	'personal-branding'      => 'branding-grid',
	'evenements-corporate'   => 'corporate-grid',
	'gastronomie-hotellerie' => 'gastronomy-grid',
	'lifestyle-commercial'   => 'commercial-grid',
);

$GLOBALS['enesdogan_service_ids']    = array();
$GLOBALS['enesdogan_service_labels'] = array();
$GLOBALS['enesdogan_sector_ids']     = array();
$GLOBALS['enesdogan_sector_labels']  = array();

foreach ( $definitions as $definition ) {
	$is_service = 'service' === $definition['group'];

	$page_id = enesdogan_seed_page(
		array(
			'slug'            => $definition['slug'],
			'title'           => $definition['title'],
			'parent'          => $definition['parent'],
			'order'           => $definition['order'],
			'template'        => $is_service ? 'templates/page-service.php' : 'templates/page-sector.php',
			'seo_title'       => enesdogan_seo_title( $definition['title'] ),
			'seo_description' => wp_html_excerpt( wp_strip_all_tags( $definition['intro'] ), 155, '…' ),
		)
	);

	if ( ! $page_id ) {
		continue;
	}

	$category = $definition['media'];

	update_field( 'page_eyebrow', $definition['eyebrow'], $page_id );
	update_field( 'page_subtitle', $definition['subtitle'] ?? '', $page_id );
	update_field( 'page_intro', $definition['intro'], $page_id );
	update_field( 'page_includes', $definition['includes'], $page_id );
	update_field( 'page_faq', $definition['faq'], $page_id );
	update_field( 'page_gallery', $gallery( $media, $category, 1, 5 ), $page_id );

	// Reference-parity blocks, when this page has data for them.
	$blocks = $enesdogan_blocks[ $definition['slug'] ] ?? array();

	if ( ! empty( $blocks ) ) {
		update_field( 'svc_locations', $blocks['locations'] ?? '', $page_id );
		update_field( 'svc_packages_title', 'Formules', $page_id );
		update_field( 'svc_packages', $blocks['packages'] ?? array(), $page_id );
		update_field( 'svc_experience_title', 'Comment ça se passe', $page_id );
		update_field( 'svc_experience', $blocks['steps'] ?? array(), $page_id );
		update_field( 'svc_travel_note', $blocks['travel'] ?? '', $page_id );
		update_field( 'svc_addons', $blocks['addons'] ?? array(), $page_id );
		update_field( 'svc_related_label', 'Plus d’histoires', $page_id );
		update_field( 'svc_related_category', $blocks['category'] ?? '', $page_id );
	}

	update_field( 'svc_slider_images', $gallery( $media, $category, 0, 6 ), $page_id );

	// Sector pages lead with a masonry grid, as the reference does.
	if ( isset( $enesdogan_grids[ $definition['slug'] ] ) ) {
		update_field(
			'svc_photogrid_images',
			$gallery( $media, $enesdogan_grids[ $definition['slug'] ], 0, 12 ),
			$page_id
		);
	}
	update_field( 'svc_closing_title', 'Commencez à vivre votre rêve', $page_id );
	update_field(
		'svc_closing_images',
		array_values( array_filter( array(
			$media['proposal:0'] ?? 0, $media['engagement:0'] ?? 0, $media['wedding:0'] ?? 0,
			$media['couple:0'] ?? 0, $media['family:0'] ?? 0, $media['vacation:0'] ?? 0,
		) ) ),
		$page_id
	);

	update_field(
		'page_slides',
		array(
			enesdogan_slide( 'page_slides', $media, $category . ':0', $definition['title'], $definition['eyebrow'], 'Réserver', $enesdogan_contact_url ),
		),
		$page_id
	);

	// Pricing is driven entirely by the toggle, never by a hardcoded list.
	if ( null === $definition['price'] ) {
		update_field( 'has_price', 0, $page_id );
	} else {
		update_field( 'has_price', 1, $page_id );
		update_field( 'starting_price', $definition['price'], $page_id );
		update_field( 'booking_url', $enesdogan_contact_url, $page_id );
	}

	if ( ! empty( $media[ $category . ':0' ] ) ) {
		set_post_thumbnail( $page_id, (int) $media[ $category . ':0' ] );
	}

	if ( $is_service ) {
		$GLOBALS['enesdogan_service_ids'][ $definition['slug'] ]    = $page_id;
		$GLOBALS['enesdogan_service_labels'][ $definition['slug'] ] = $definition['label'];
	} else {
		$GLOBALS['enesdogan_sector_ids'][ $definition['slug'] ]    = $page_id;
		$GLOBALS['enesdogan_sector_labels'][ $definition['slug'] ] = $definition['label'];
	}
}

WP_CLI::log(
	sprintf(
		'  %d prestations, %d secteurs.',
		count( $GLOBALS['enesdogan_service_ids'] ),
		count( $GLOBALS['enesdogan_sector_ids'] )
	)
);
