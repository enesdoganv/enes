<?php
/**
 * Seeds the journal — long-form editorial articles in French.
 *
 * @package EnesDogan
 *
 * @var array<string,int> $media Media map, from run.php.
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

WP_CLI::log( '— Journal' );

$articles = array(

	array(
		'slug'      => 'demande-en-mariage-trocadero-guide',
		'seo_title' => 'Demande en mariage au Trocadéro : le guide | Enes Dogan',
		'title'     => 'Organiser une demande en mariage au Trocadéro : le guide honnête',
		'category'  => 'Demande en mariage',
		'location'  => 'Paris, Trocadéro',
		'standfirst'=> 'Le plus beau point de vue sur la tour Eiffel est aussi le plus fréquenté de Paris. Voici comment y faire une demande qui vous appartient vraiment.',
		'thumbnail' => $media['proposal:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['proposal:1'] ?? 0, $media['proposal:2'] ?? 0, $media['proposal:4'] ?? 0, $media['proposal:5'] ?? 0 ) ) ),
		'date'      => '2026-06-12 09:00:00',
		'content'   => '<p>Chaque semaine, quelqu’un m’écrit pour me dire qu’il veut faire sa demande au Trocadéro « mais sans les touristes ». Je réponds toujours la même chose : c’est possible, et cela tient à une seule variable — l’heure.</p>

<h2>Sept heures du matin, et pas huit</h2>

<p>L’esplanade du Trocadéro appartient à tout le monde à partir de neuf heures. Avant huit heures, elle appartient aux joggeurs et à trois photographes de mariage. Entre les deux, il y a une fenêtre d’une quarantaine de minutes où la lumière est encore rasante, où la tour est éclairée sur sa face est, et où vous pouvez vous tenir au bord de la balustrade sans que personne ne traverse votre image.</p>

<p>En hiver, cette fenêtre se décale : le soleil se lève vers 8 h 30, et vous pouvez arriver à 8 h 15 sans souci. En juin, il faut être là à 6 h 45. C’est tôt. C’est aussi la raison pour laquelle les photos prises à cette heure-là ne ressemblent à aucune autre.</p>

<h2>Le problème du « comment la faire venir »</h2>

<p>C’est la vraie difficulté, et elle n’a rien de photographique. Faire sortir quelqu’un du lit à six heures du matin en vacances sans éveiller de soupçons demande un prétexte solide. Les trois qui fonctionnent le mieux, d’après ce que mes clients me racontent :</p>

<ul>
<li>un petit-déjeuner réservé « qui n’accepte que les créneaux tôt » ;</li>
<li>un vol ou un train à prendre plus tard dans la journée, qui justifie de commencer tôt ;</li>
<li>une visite guidée fictive, avec un faux e-mail de confirmation.</li>
</ul>

<p>Ce qui ne fonctionne pas : proposer une promenade matinale sans raison. Personne n’y croit, surtout pas quelqu’un qui vous connaît depuis des années.</p>

<h2>Où me placer</h2>

<p>Je me positionne généralement à une trentaine de mètres, sur le côté, avec un téléobjectif. De loin, je ressemble à n’importe quel visiteur qui photographie la tour. Nous convenons d’un signal — vous ajustez votre écharpe, vous changez de main votre sac — pour que je sache que le moment approche et que je commence à déclencher en continu.</p>

<p>Une chose que je précise toujours : ne cherchez pas l’objectif. La tentation est grande de vérifier que je suis bien là. C’est exactement ce qui trahit la mise en scène, à la fois pour votre partenaire sur le moment et sur les images ensuite.</p>

<h2>Les dix minutes d’après</h2>

<p>Ce sont souvent les meilleures. La tension est retombée, votre partenaire pleure ou rit, appelle sa mère, regarde la bague sous tous les angles. C’est là que je m’approche et que la séance couple commence réellement. Sur les quarante-cinq minutes de couverture, la demande elle-même dure rarement plus de deux minutes ; tout le reste, c’est cet après.</p>

<h2>Et s’il pleut</h2>

<p>Nous décidons la veille au soir. Paris sous la pluie donne des images superbes — les pavés réfléchissent la lumière, les parapluies apportent de la couleur — mais il faut le vouloir. Si ce n’est pas votre cas, le repli habituel est la galerie Vivienne ou les arcades du Palais-Royal : couvert, lumineux, et pratiquement vide à cette heure-là.</p>

<p>Dans tous les cas, le plan B est décidé au moment de la réservation, pas le matin même dans la panique.</p>',
	),

	array(
		'slug'      => 'seance-couple-paris-cinq-conseils',
		'seo_title' => 'Réussir sa première séance couple à Paris | Enes Dogan',
		'title'     => 'Cinq choses à savoir avant votre première séance couple',
		'category'  => 'Couple',
		'location'  => 'Paris',
		'standfirst'=> 'Personne n’est naturel devant un appareil photo les cinq premières minutes. Voici ce qui se passe pendant les cinquante-cinq suivantes.',
		'thumbnail' => $media['couple:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['couple:1'] ?? 0, $media['couple:2'] ?? 0, $media['couple:4'] ?? 0, $media['couple:5'] ?? 0 ) ) ),
		'date'      => '2026-05-28 09:00:00',
		'content'   => '<p>« Nous ne sommes vraiment pas photogéniques. » C’est la phrase que j’entends le plus souvent, généralement dans le premier e-mail. Elle est presque toujours fausse — ce que les gens décrivent, ce n’est pas un problème de visage, c’est un problème de première minute.</p>

<h2>1. Le début est censé être maladroit</h2>

<p>Les dix premières minutes de toute séance sont mauvaises. Je les fais quand même, et je ne vous montre pas les images. Elles servent à autre chose : à ce que vous vous habituiez au bruit du déclencheur, à ma présence, et au fait que je ne vais pas commenter chacun de vos gestes.</p>

<p>Les images que vous garderez viennent presque toutes du dernier tiers de la séance. C’est mécanique, et c’est pour cela qu’une séance dure une heure et non vingt minutes.</p>

<h2>2. Je vous donne des choses à faire, pas des poses à tenir</h2>

<p>« Marchez vers moi en discutant », « raconte-lui ce que tu as mangé hier midi », « embrasse-la sur la tempe et reste comme ça deux secondes ». Ce sont des actions, pas des postures. Une action produit une expression réelle ; une posture produit une expression que l’on tient.</p>

<h2>3. Ce que vous portez compte plus que le lieu</h2>

<p>Un couple bien habillé devant un mur banal donne de meilleures photos qu’un couple mal habillé devant la tour Eiffel. Quelques principes qui fonctionnent :</p>

<ul>
<li>des couleurs qui se répondent, sans être assorties à l’identique ;</li>
<li>des matières qui bougent — lin, laine légère, soie — plutôt que des matières rigides ;</li>
<li>pas de logos, pas de motifs très serrés qui vibrent à l’image ;</li>
<li>des chaussures dans lesquelles vous pouvez marcher une heure, réellement.</li>
</ul>

<h2>4. L’heure décide de tout</h2>

<p>La lumière de midi est dure, verticale et peu flatteuse. La lumière de l’heure qui précède le coucher du soleil est douce, latérale et rend tout le monde plus beau. Ce n’est pas une préférence esthétique, c’est de la physique.</p>

<p>Le matin très tôt offre la même qualité de lumière, avec en prime des lieux presque vides. Si vous pouvez vous lever, c’est le meilleur choix à Paris.</p>

<h2>5. Vous n’avez pas besoin d’occasion</h2>

<p>La plupart des gens attendent un mariage, une grossesse ou un anniversaire rond pour se faire photographier ensemble. Résultat : il existe des photos de vous à des moments symboliques, et aucune de vous en ce moment, tels que vous êtes maintenant.</p>

<p>C’est précisément ce que je trouve le plus intéressant à photographier.</p>',
	),

	array(
		'slug'      => 'combien-coute-photographe-mariage-paris',
		'seo_title' => 'Prix d’un photographe de mariage à Paris | Enes Dogan',
		'title'     => 'Combien coûte vraiment un photographe de mariage à Paris',
		'category'  => 'Mariage',
		'location'  => 'Paris',
		'standfirst'=> 'Pourquoi les tarifs vont de 1 200 € à 6 000 €, ce que recouvre l’écart, et comment lire un devis sans se tromper.',
		'thumbnail' => $media['wedding:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['wedding:1'] ?? 0, $media['wedding:2'] ?? 0, $media['wedding:3'] ?? 0, $media['wedding:4'] ?? 0 ) ) ),
		'date'      => '2026-05-04 09:00:00',
		'content'   => '<p>C’est la question que personne n’ose poser en premier, et c’est pourtant la seule qui bloque vraiment la décision. Voici une réponse détaillée, sans détour.</p>

<h2>Ce que vous payez réellement</h2>

<p>Une journée de mariage représente dix à douze heures de présence. Elle représente aussi, en moyenne, trois à quatre journées supplémentaires invisibles : le rendez-vous préparatoire, le repérage, le tri de deux à trois mille fichiers, la retouche de six à huit cents images, la préparation de la galerie et les échanges après livraison.</p>

<p>Autrement dit, quand vous réservez « une journée », vous achetez environ une semaine de travail. C’est la première clé de lecture d’un devis.</p>

<h2>Les fourchettes à Paris en 2026</h2>

<ul>
<li><strong>1 200 – 1 800 €</strong> : photographe en début d’activité, couverture partielle (souvent six à huit heures), livraison plus longue. Ce n’est pas un mauvais choix si le portfolio vous plaît vraiment.</li>
<li><strong>2 000 – 3 500 €</strong> : la fourchette la plus courante pour un photographe établi, couverture complète, livraison en quatre à six semaines, contrat et assurance en règle.</li>
<li><strong>4 000 – 6 000 €+</strong> : second photographe systématique, album inclus, lieux multiples, ou photographe très demandé dont les dates partent dix-huit mois à l’avance.</li>
</ul>

<h2>Les lignes qui doivent figurer noir sur blanc</h2>

<p>Un devis honnête précise le nombre d’heures couvertes, le nombre minimum d’images livrées, le délai de livraison, ce qui se passe en cas d’empêchement du photographe, et l’étendue exacte des droits que vous obtenez sur les images.</p>

<p>Si l’un de ces cinq points manque, demandez-le par écrit avant de signer. Un professionnel sérieux vous le fournira sans discuter.</p>

<h2>Pourquoi je ne publie pas de tarif fixe</h2>

<p>Un mariage de trente personnes dans un jardin en juin et un mariage de deux cents invités sur deux lieux avec cérémonie religieuse n’ont rien de comparable. Afficher un « à partir de » aurait un seul effet : donner un chiffre faux aux deux.</p>

<p>Je préfère poser une dizaine de questions et envoyer une proposition qui corresponde à votre journée. Cela prend quarante-huit heures, et vous savez exactement ce que vous achetez.</p>

<h2>Le seul vrai piège</h2>

<p>Ce n’est pas le prix, c’est le décalage entre le portfolio et ce que vous recevrez. Demandez toujours à voir <em>une galerie complète de mariage</em>, pas une sélection de dix images. Un photographe peut réussir dix photos sur n’importe quel mariage ; ce qui compte, c’est ce à quoi ressemblent les six cents autres.</p>',
	),

	array(
		'slug'      => 'photos-famille-enfants-qui-bougent',
		'seo_title' => 'Photos de famille avec de jeunes enfants | Enes Dogan',
		'title'     => 'Photographier une famille dont les enfants ne tiennent pas en place',
		'category'  => 'Famille',
		'location'  => 'Paris, Île de la Cité',
		'standfirst'=> 'Renoncer à la photo où tout le monde regarde l’objectif est la meilleure décision que vous puissiez prendre.',
		'thumbnail' => $media['family:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['family:1'] ?? 0, $media['family:2'] ?? 0, $media['family:3'] ?? 0, $media['family:4'] ?? 0 ) ) ),
		'date'      => '2026-04-16 09:00:00',
		'content'   => '<p>Les parents arrivent souvent avec une image en tête : tout le monde aligné, souriant, en même temps. Cette image existe, on l’obtient en général une fois dans la séance, et ce n’est presque jamais celle qu’ils encadrent ensuite.</p>

<h2>Ce qui se passe réellement pendant une séance famille</h2>

<p>Les enfants de moins de six ans ne coopèrent pas parce qu’on le leur demande. Ils coopèrent parce qu’ils s’amusent. Une séance qui commence par « mettez-vous là et souriez » se termine par des larmes en douze minutes chrono.</p>

<p>Alors nous faisons l’inverse. Nous marchons, on donne quelque chose à faire aux enfants — chercher un pigeon, compter les bateaux, courir jusqu’à l’arbre là-bas — et je photographie les adultes qui les regardent. Ce sont ces images-là qui tiennent vingt ans.</p>

<h2>Le meilleur moment de la journée</h2>

<p>Le matin, après le petit-déjeuner et avant la sieste. Pas en fin d’après-midi, même si la lumière y est plus belle : un enfant fatigué ne donnera rien, quelle que soit la qualité de la lumière.</p>

<p>Entre une lumière parfaite avec des enfants épuisés et une lumière correcte avec des enfants en forme, le second choix gagne à chaque fois.</p>

<h2>Ce que je demande aux parents</h2>

<ul>
<li>Ne dites pas « souris » — cela produit une grimace, systématiquement.</li>
<li>Ne regardez pas l’objectif pour vérifier que l’enfant regarde l’objectif.</li>
<li>Prévoyez un goûter, et acceptez qu’on s’arrête pour le manger.</li>
<li>Laissez le doudou dans le champ. Dans quinze ans, c’est lui que vous chercherez sur les photos.</li>
</ul>

<h2>Les portraits individuels</h2>

<p>Je prends toujours le temps de photographier chaque enfant seul, une ou deux minutes, quand il est absorbé par autre chose. Ce sont souvent les images préférées des grands-parents, et elles sont beaucoup plus faciles à obtenir qu’un portrait de groupe réussi.</p>

<h2>Et la photo alignée ?</h2>

<p>Nous la faisons. En début de séance, quand l’attention est encore disponible, et en une minute maximum. Elle part chez les grands-parents et elle a toute sa place. Simplement, ce n’est pas pour elle que vous faites appel à un photographe.</p>',
	),

	array(
		'slug'      => 'seance-photo-vacances-paris-une-heure',
		'seo_title' => 'Séance photo d’une heure à Paris | Enes Dogan',
		'title'     => 'Une heure à Paris : la séance photo pour les voyageurs de passage',
		'category'  => 'Vacances',
		'location'  => 'Paris, Montmartre',
		'standfirst'=> 'Vous rentrerez avec trois cents photos de monuments et aucune de vous deux ensemble. Il existe une solution simple.',
		'thumbnail' => $media['vacation:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['vacation:1'] ?? 0, $media['vacation:2'] ?? 0, $media['vacation:3'] ?? 0, $media['vacation:4'] ?? 0 ) ) ),
		'date'      => '2026-03-22 09:00:00',
		'content'   => '<p>Faites le test au retour de votre prochain voyage : comptez les photos où vous apparaissez tous les deux, correctement cadrés, sans bras tendu. Le résultat est en général compris entre zéro et deux.</p>

<h2>Pourquoi une heure suffit</h2>

<p>Une séance vacances n’a pas besoin de couvrir Paris. Elle a besoin de couvrir un quartier, correctement, pendant une heure, à la bonne lumière. Trois cents mètres de rue bien choisis donnent plus d’images variées que cinq monuments visités au pas de course.</p>

<h2>Choisir le quartier</h2>

<ul>
<li><strong>Montmartre</strong> — escaliers, ruelles, vue dégagée. Magnifique avant neuf heures, impraticable après onze heures.</li>
<li><strong>Le Marais</strong> — façades colorées, arcades de la place des Vosges, très bien à l’ombre en été.</li>
<li><strong>Île Saint-Louis et quais</strong> — la Seine, les ponts, et beaucoup moins de monde qu’on ne le croit.</li>
<li><strong>Palais-Royal et galerie Vivienne</strong> — le meilleur choix par temps de pluie, entièrement couvert.</li>
</ul>

<p>Si votre hôtel est proche de l’un d’eux, c’est celui-là qu’il faut choisir : vous ne perdez pas trente minutes de votre heure dans le métro.</p>

<h2>Quand décider de l’heure exacte</h2>

<p>Deux à trois jours avant, quand la météo devient fiable. Vous réservez sur une fourchette de dates correspondant à votre séjour, et nous fixons le créneau ensuite. C’est plus souple pour vous, et cela évite d’être coincé un jour de pluie battante.</p>

<h2>La livraison avant le retour</h2>

<p>Les images partent sous cinq jours, avec un aperçu dès le lendemain. Dans la plupart des cas, vous recevez la galerie complète avant d’être rentré chez vous — ce qui, pour une photo de voyage, change tout.</p>

<h2>Et si vous êtes seul</h2>

<p>Cela arrive plus souvent qu’on ne le pense, et les portraits solo en voyage sont parmi les images dont les gens me remercient le plus. Il n’y a aucune raison d’attendre d’être deux.</p>',
	),

	array(
		'slug'      => 'fiancailles-avant-le-mariage-pourquoi',
		'seo_title' => 'Pourquoi faire une séance de fiançailles | Enes Dogan',
		'title'     => 'Pourquoi une séance de fiançailles change votre jour de mariage',
		'category'  => 'Fiançailles',
		'location'  => 'Paris',
		'standfirst'=> 'Ce n’est pas une dépense supplémentaire déguisée : c’est une répétition, et elle se voit dans les photos du jour J.',
		'thumbnail' => $media['engagement:0'] ?? 0,
		'gallery'   => array_values( array_filter( array( $media['engagement:1'] ?? 0, $media['engagement:2'] ?? 0, $media['engagement:3'] ?? 0, $media['engagement:4'] ?? 0 ) ) ),
		'date'      => '2026-02-19 09:00:00',
		'content'   => '<p>Quand je propose une séance de fiançailles, la première réaction est presque toujours la même : est-ce vraiment utile, ou est-ce une manière élégante de vendre une prestation de plus ?</p>

<p>La réponse tient en une observation que je fais depuis des années : les couples qui ont fait une séance avant le mariage sont visiblement plus détendus sur les photos du jour J. Ce n’est pas une impression, cela se voit sur les images.</p>

<h2>Ce qui se joue vraiment</h2>

<p>Le jour du mariage, vous aurez cent choses en tête et un photographe qui tourne autour de vous pendant dix heures. Si c’est la première fois de votre vie que quelqu’un vous photographie sérieusement, une partie de votre attention part là-dedans.</p>

<p>Si vous avez déjà passé une heure et demie avec moi trois mois plus tôt, vous savez comment je travaille, à quelle distance je me tiens, et le fait que je ne vais pas vous demander de poses impossibles. Cette attention-là redevient disponible pour votre journée.</p>

<h2>Le bénéfice pratique</h2>

<p>Une séance de fiançailles produit aussi des images dont vous avez concrètement besoin : le faire-part, le site du mariage, l’annonce aux proches, le livre d’or. Des images de vous deux, récentes, bien cadrées, dans lesquelles vous vous reconnaissez — plutôt qu’une photo recadrée d’un mariage d’ami.</p>

<h2>Quand la programmer</h2>

<p>Trois à six mois avant. Assez tôt pour que les faire-part partent à temps, assez tard pour que vous ayez déjà la bague et l’état d’esprit qui va avec.</p>

<h2>Deux tenues, deux lieux</h2>

<p>Je recommande systématiquement un contraste : un lieu et une tenue décontractés, puis un lieu et une tenue plus habillés. La galerie devient beaucoup plus riche, et vous obtenez à la fois des images pour le faire-part et des images à encadrer.</p>

<h2>Ce que ce n’est pas</h2>

<p>Ce n’est pas une séance mariage en miniature. Il n’y a pas de robe blanche, pas de mise en scène, pas de contrainte de timing. C’est une heure et demie où vous êtes simplement fiancés — un état qui ne dure pas et que presque personne ne pense à photographier.</p>',
	),
);

$count = 0;

foreach ( $articles as $article ) {
	$id = enesdogan_seed_post(
		array(
			'slug'               => $article['slug'],
			'title'              => $article['title'],
			'content'            => $article['content'],
			'category'           => $article['category'],
			'thumbnail'          => $article['thumbnail'],
			'gallery'            => $article['gallery'],
			'date'               => $article['date'],
			'article_standfirst' => $article['standfirst'],
			'article_location'   => $article['location'],
			'seo_title'          => $article['seo_title'] ?? $article['title'],
			'seo_description'    => wp_html_excerpt( $article['standfirst'], 155, '…' ),
		)
	);

	if ( $id ) {
		++$count;
	}
}

WP_CLI::log( sprintf( '  %d articles.', $count ) );
