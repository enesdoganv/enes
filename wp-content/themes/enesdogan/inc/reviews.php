<?php
/**
 * Client reviews: the Avis clients page, the homepage strip and the quotes
 * shown above the booking button on service pages.
 *
 * The words are copied from the Google Business Profile exactly as each client
 * wrote them, in their own language, typos included. Nothing here may be
 * reworded or translated: the page promises the reader verbatim text, and
 * French consumer law (Code de la consommation L111-7-2) treats an altered or
 * invented review as a misleading practice. Every client agreed to being
 * quoted by name (Enes, 2026-10-23).
 *
 * Deliberately not the enesdogan_kudos post type: filling it would switch on
 * the old rotating homepage spotlight, the About page block whose button
 * points at Contact, and Review nodes in the front page schema. The reviews
 * are not marked up as Review at all — Google ignores self-serving reviews of
 * a LocalBusiness, and the markup would only carry policy risk.
 *
 * A photo appears beside a review only when it comes from that client's own
 * session, and each session is used once.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

const ENESDOGAN_REVIEWS_GOOGLE_URL = 'https://www.google.com/maps/place/Enes+Dogan+Photography/@48.858285,2.2970383,556m/data=!3m2!1e3!4b1!4m6!3m5!1s0x47e66fba6b50bdd9:0x9b76f6385552f54e!8m2!3d48.8582815!4d2.2996132!16s%2Fg%2F11ntzltn42';

// Opens the "write a review" box of the Google Business Profile directly.
const ENESDOGAN_REVIEWS_WRITE_URL = 'https://g.page/r/CU71UlU49nabEBM/review';

// What the Google profile showed when the reviews were copied. Update all
// three together, or the page states a rating that is no longer true.
const ENESDOGAN_REVIEWS_RATING   = '5,0';
const ENESDOGAN_REVIEWS_TOTAL    = 17;
const ENESDOGAN_REVIEWS_READ_ON  = '2026-10-23';

/**
 * The reviews, verbatim.
 *
 * `excerpt` is a sentence lifted word for word from `text`; a leading "…"
 * marks one that starts mid-sentence.
 *
 * @return array<string,array{name:string,lang:string,service:string,text:string,excerpt:string,photo:int}>
 */
function enesdogan_reviews(): array {
	return array(
		'ali'      => array(
			'name'    => 'Ali Ozan Başoğul',
			'lang'    => 'en',
			'service' => 'proposal_eiffel',
			'text'    => 'Enes was amazing during our surprise proposal in Paris! He made us feel comfortable from the very beginning and captured every moment so beautifully. The photos around the Eiffel Tower are absolutely stunning, and we couldn’t be happier with the results. If you’re looking for a proposal photographer in Paris, I couldn’t recommend him enough!!',
			'excerpt' => 'He made us feel comfortable from the very beginning and captured every moment so beautifully.',
			'photo'   => 0,
		),
		'jonathan' => array(
			'name'    => 'Jonathan Mareval Coppet',
			'lang'    => 'fr',
			'service' => 'branding_sport',
			'text'    => 'Enes est très talentueux. Le thème du shooting était sur le sport et il a su faire preuve d’ingéniosité sur chaque cliché. Ce que je retiens le plus : son professionnalisme et sa passion du métier.',
			'excerpt' => '…il a su faire preuve d’ingéniosité sur chaque cliché.',
			'photo'   => 3334,
		),
		'tania'    => array(
			'name'    => 'tania iovine',
			'lang'    => 'fr',
			'service' => 'running',
			'text'    => 'Enes nous a accompagné sur une séance photo de groupe au sein d\'un club de running. Il a photographié toute la séance avec des photos de jour et de nuit. Il fait preuve d\'un grand professionnalisme et m\'a envoyé les photos très rapidement ! Le rendu est top, les photos sont de très bonne qualité ! je vous le recommande :)',
			'excerpt' => 'Le rendu est top, les photos sont de très bonne qualité !',
			'photo'   => 3335,
		),
		'sinan'    => array(
			'name'    => 'Sinan Bulgay',
			'lang'    => 'fr',
			'service' => 'couple_morning',
			'text'    => 'On a fait une séance photo de couple à Paris tôt le matin avec Enes, et le résultat a largement dépassé nos attentes. Les photos sont magnifiques. Enes a également livré plus de photos que prévu, ce qui était une très belle surprise. Nous recommandons vivement ce photographe pour une séance photo à Paris! Merci encore',
			'excerpt' => '…le résultat a largement dépassé nos attentes.',
			'photo'   => 0,
		),
		'berk'     => array(
			'name'    => 'Berk Can Gelir',
			'lang'    => 'tr',
			'service' => 'proposal_turkey',
			'text'    => 'Türkiye’den Paris’te sürpriz evlilik teklifi çekimi için geldik. Gelmeden önce Instagram’da Enes Bey ile irtibata geçmiştim. Türkçe iletişim kurmak bizim için çok önemliydi. Fotoğraflar gerçekten beklediğimden çok daha güzel oldular. Paris’te fotoğrafçı arıyorsanız kesinlikle tavsiye ediyorum. Tekrardan teşekkür ederiz 😊',
			'excerpt' => 'Türkçe iletişim kurmak bizim için çok önemliydi. Fotoğraflar gerçekten beklediğimden çok daha güzel oldular.',
			'photo'   => 0,
		),
		'goknur'   => array(
			'name'    => 'Göknur Hendekci',
			'lang'    => 'en',
			'service' => 'couple',
			'text'    => 'We had a wonderful couple photoshoot in Paris with Enes🎈. He was really prepared about every détail and made the whole experience very easy and relaxed. We wanted natural but elegant photos, and he really understood what we were looking for. The final photos are amazing, with great light and attention to detail. We highly recommend Enes if you’re looking for a photographer in Paris for a couple photoshoot. 🤍',
			'excerpt' => 'We wanted natural but elegant photos, and he really understood what we were looking for.',
			'photo'   => 0,
		),
		'nguyen'   => array(
			'name'    => 'Nguyen Hong',
			'lang'    => 'fr',
			'service' => 'family_home',
			'text'    => "J’ai réservé une séance de photo en famille avec Enes, directement à domicile dans un parc fleuri en Île-de-France. Cette formule m’a vraiment facilité la vie et m’a permis d’éviter du stress et des déplacements.\n\nEnes a su rapidement comprendre mes attentes et nous mettre à l’aise tout en restant professionnel. Il nous a très bien guidés pour les poses tout au long de la séance, avec beaucoup de naturel et de bienveillance.\n\nLe rendu des photos est magnifique, il a su capter les émotions et les bons angles. Je trouve que le rendu est très authentique.\n\nUne très belle expérience, je recommande vivement !",
			'excerpt' => 'Le rendu des photos est magnifique, il a su capter les émotions et les bons angles.',
			'photo'   => 0,
		),
	);
}

/**
 * Interface copy, per language. The reviews themselves are never translated.
 *
 * @param string $key Copy key.
 */
function enesdogan_reviews_copy( string $key ): string {
	static $copy = array(
		'fr' => array(
			'title'          => 'Ce qu’ils en disent',
			'read_all'       => 'Lire tous les avis',
			'original'       => 'Avis original sur Google',
			'google_all'     => 'Tous les avis sur Google',
			'leave'          => 'Laisser un avis',
			'rating'         => 'Note Google',
			'count'          => 'Avis Google',
			'languages'      => 'Langues : FR · EN · TR',
			'photo_own'      => 'Photo issue de cette séance',
			'more'           => 'Lire la suite',
			'others'         => 'D’autres voix',
			'note'           => 'Sélection de %1$d avis parmi les %2$d publiés sur ma fiche Google (note moyenne %3$s, relevée le %4$s). Ils sont reproduits sans modification, dans la langue de leur auteur, et n’ont pas été vérifiés par un tiers. Tous les avis, y compris ceux qui ne figurent pas ici, sont consultables sur Google.',
			'date'           => '23 octobre 2026',
			'proposal_eiffel' => 'Demande en mariage surprise · Tour Eiffel',
			'branding_sport'  => 'Personal branding · Sport',
			'running'         => 'Club de running · Jour et nuit',
			'couple_morning'  => 'Séance couple · Tôt le matin',
			'proposal_turkey' => 'Demande en mariage surprise · Venus de Turquie',
			'couple'          => 'Séance couple',
			'family_home'     => 'Séance famille · À domicile, Île-de-France',
		),
		'en' => array(
			'title'          => 'In their own words',
			'read_all'       => 'Read all reviews',
			'original'       => 'Original review on Google',
			'google_all'     => 'All reviews on Google',
			'leave'          => 'Leave a review',
			'rating'         => 'Google rating',
			'count'          => 'Google reviews',
			'languages'      => 'Languages: FR · EN · TR',
			'photo_own'      => 'Photo from this session',
			'more'           => 'Read more',
			'others'         => 'More voices',
			'note'           => 'A selection of %1$d of the %2$d reviews on my Google Business Profile (average rating %3$s, as of %4$s). They are reproduced unedited, in the language their author wrote them in, and have not been verified by a third party. Every review, including those not shown here, can be read on Google.',
			'date'           => '23 October 2026',
			'proposal_eiffel' => 'Surprise proposal · Eiffel Tower',
			'branding_sport'  => 'Personal branding · Sport',
			'running'         => 'Running club · Day and night',
			'couple_morning'  => 'Couple session · Early morning',
			'proposal_turkey' => 'Surprise proposal · Travelled from Turkey',
			'couple'          => 'Couple session',
			'family_home'     => 'Family session · At home, Île-de-France',
		),
		'tr' => array(
			'title'          => 'Onların sözleriyle',
			'read_all'       => 'Tüm yorumları okuyun',
			'original'       => 'Google’daki orijinal yorum',
			'google_all'     => 'Google’daki tüm yorumlar',
			'leave'          => 'Yorum bırakın',
			'rating'         => 'Google puanı',
			'count'          => 'Google yorumu',
			'languages'      => 'Diller: FR · EN · TR',
			'photo_own'      => 'Fotoğraf bu çekimden',
			'more'           => 'Devamını okuyun',
			'others'         => 'Diğer sesler',
			'note'           => 'Google İşletme Profilimdeki %2$d yorumdan seçilmiş %1$d yorum (ortalama puan %3$s, %4$s tarihinde alındı). Yorumlar hiç değiştirilmeden, yazarının dilinde aktarılıyor ve üçüncü bir tarafça doğrulanmadı. Burada yer almayanlar dahil tüm yorumlar Google’da okunabilir.',
			'date'           => '23 Ekim 2026',
			'proposal_eiffel' => 'Sürpriz evlilik teklifi · Eyfel Kulesi',
			'branding_sport'  => 'Kişisel marka · Spor',
			'running'         => 'Koşu kulübü · Gündüz ve gece',
			'couple_morning'  => 'Çift çekimi · Sabah erken',
			'proposal_turkey' => 'Sürpriz evlilik teklifi · Türkiye’den geldiler',
			'couple'          => 'Çift çekimi',
			'family_home'     => 'Aile çekimi · Evde, Île-de-France',
		),
		'es' => array(
			'title'          => 'En sus propias palabras',
			'read_all'       => 'Leer todas las opiniones',
			'original'       => 'Opinión original en Google',
			'google_all'     => 'Todas las opiniones en Google',
			'leave'          => 'Dejar una opinión',
			'rating'         => 'Nota en Google',
			'count'          => 'Opiniones en Google',
			'languages'      => 'Idiomas: FR · EN · TR',
			'photo_own'      => 'Foto de esta sesión',
			'more'           => 'Leer más',
			'others'         => 'Más voces',
			'note'           => 'Selección de %1$d de las %2$d opiniones publicadas en mi ficha de Google (nota media %3$s, consultada el %4$s). Se reproducen sin modificar, en el idioma de su autor, y no han sido verificadas por un tercero. Todas las opiniones, también las que no aparecen aquí, pueden leerse en Google.',
			'date'           => '23 de octubre de 2026',
			'proposal_eiffel' => 'Pedida de mano sorpresa · Torre Eiffel',
			'branding_sport'  => 'Marca personal · Deporte',
			'running'         => 'Club de running · Día y noche',
			'couple_morning'  => 'Sesión de pareja · A primera hora',
			'proposal_turkey' => 'Pedida de mano sorpresa · Llegados desde Turquía',
			'couple'          => 'Sesión de pareja',
			'family_home'     => 'Sesión de familia · En casa, Île-de-France',
		),
	);

	$lang = enesdogan_current_language();
	$set  = $copy[ $lang ] ?? $copy['fr'];

	return $set[ $key ] ?? ( $copy['fr'][ $key ] ?? '' );
}

/**
 * Which reviews each placement shows.
 *
 * Service pages are keyed by the French page ID; every translation of that
 * page resolves to it.
 *
 * @return array{home:array<string,string[]>,service:array<int,string[]>}
 */
function enesdogan_reviews_placements(): array {
	return array(
		'home'    => array(
			'fr' => array( 'sinan', 'ali', 'berk' ),
			'en' => array( 'ali', 'goknur', 'sinan' ),
			'tr' => array( 'berk', 'ali', 'nguyen' ),
			'es' => array( 'ali', 'sinan', 'berk' ),
		),
		'service' => array(
			86 => array( 'ali', 'berk' ),        // Demande en mariage.
			87 => array( 'sinan', 'goknur' ),    // Séance couple.
			90 => array( 'nguyen' ),             // Famille.
			92 => array( 'jonathan' ),           // Personal branding.
		),
	);
}

/**
 * Permalink of the Avis clients page in the current language.
 */
function enesdogan_reviews_page_url(): string {
	return enesdogan_page_url_by_template( 'templates/page-reviews.php' );
}

/**
 * Name, language badge and context line under a quote.
 *
 * @param array<string,mixed> $review Review row.
 * @param bool                $link   Whether to link to the original on Google.
 */
function enesdogan_reviews_byline( array $review, bool $link = true ): void {
	?>
	<footer class="reviews-byline">
		<p class="reviews-byline__who">
			<cite class="reviews-byline__name"><?php echo esc_html( $review['name'] ); ?></cite>
			<span class="reviews-byline__lang"><?php echo esc_html( strtoupper( $review['lang'] ) ); ?></span>
		</p>
		<p class="reviews-byline__context"><?php echo esc_html( enesdogan_reviews_copy( $review['service'] ) ); ?></p>
		<?php if ( $link ) : ?>
			<p class="reviews-byline__source">
				<a href="<?php echo esc_url( ENESDOGAN_REVIEWS_GOOGLE_URL ); ?>" target="_blank" rel="noopener"><?php echo esc_html( enesdogan_reviews_copy( 'original' ) ); ?> ↗</a>
			</p>
		<?php endif; ?>
	</footer>
	<?php
}

/**
 * Row of short quotes: the homepage strip, the service-page block and the
 * "D'autres voix" band. Three columns on desktop, a swipeable row on phones.
 *
 * @param string[] $ids     Review keys, in display order.
 * @param string   $title   Section heading.
 * @param string   $variant Modifier class suffix.
 * @param bool     $more    Whether to link to the Avis clients page.
 */
function enesdogan_reviews_quotes( array $ids, string $title, string $variant = '', bool $more = true ): void {
	$all     = enesdogan_reviews();
	$reviews = array();

	foreach ( $ids as $id ) {
		if ( isset( $all[ $id ] ) ) {
			$reviews[] = $all[ $id ];
		}
	}

	if ( empty( $reviews ) ) {
		return;
	}

	$classes = 'reviews-quotes' . ( '' !== $variant ? ' reviews-quotes--' . $variant : '' );
	?>
	<section class="<?php echo esc_attr( $classes ); ?>">
		<div class="container">
			<h2 class="reviews-quotes__title" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $title ); ?></h2>

			<ul class="reviews-quotes__list reviews-quotes__list--<?php echo esc_attr( (string) count( $reviews ) ); ?>">
				<?php foreach ( $reviews as $review ) : ?>
					<li class="reviews-quotes__item">
						<blockquote class="reviews-quotes__quote">
							<p lang="<?php echo esc_attr( $review['lang'] ); ?>">“<?php echo esc_html( $review['excerpt'] ); ?>”</p>
							<?php enesdogan_reviews_byline( $review, false ); ?>
						</blockquote>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( $more ) : ?>
				<p class="reviews-quotes__more">
					<a href="<?php echo esc_url( enesdogan_reviews_page_url() ); ?>"><?php echo esc_html( enesdogan_reviews_copy( 'read_all' ) ); ?> →</a>
				</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Homepage strip, between the About block and the journal button.
 */
function enesdogan_reviews_home_strip(): void {
	$placements = enesdogan_reviews_placements()['home'];
	$ids        = $placements[ enesdogan_current_language() ] ?? $placements['fr'];

	enesdogan_reviews_quotes( $ids, enesdogan_reviews_copy( 'title' ), 'home' );
}

/**
 * Quotes above the price and booking button of a service page.
 *
 * @param int $post_id Service page in any language.
 */
function enesdogan_reviews_service_block( int $post_id ): void {
	$fr_id = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $post_id, 'fr' ) : $post_id;
	$map   = enesdogan_reviews_placements()['service'];

	if ( empty( $map[ $fr_id ] ) ) {
		return;
	}

	enesdogan_reviews_quotes( $map[ $fr_id ], enesdogan_reviews_copy( 'title' ), 'service' );
}

/**
 * The stylesheet, only where reviews render. Kept out of the esbuild bundle
 * so adding it needed no rebuild of main.css.
 */
function enesdogan_reviews_enqueue(): void {
	$needed = is_page_template( 'templates/page-reviews.php' )
		|| is_page_template( 'templates/page-home.php' );

	if ( ! $needed && is_page() ) {
		$id     = (int) get_queried_object_id();
		$fr_id  = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, 'fr' ) : $id;
		$needed = isset( enesdogan_reviews_placements()['service'][ $fr_id ] );
	}

	if ( ! $needed ) {
		return;
	}

	wp_enqueue_style(
		'enesdogan-reviews',
		enesdogan_asset_uri( 'assets/css/19-reviews.css' ),
		array( 'enesdogan' ),
		enesdogan_asset_version( 'assets/css/19-reviews.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'enesdogan_reviews_enqueue' );

/**
 * Banner slide for the Avis clients page, so it gets the same banner, and
 * the same transparent header over it, as a service page.
 */
function enesdogan_reviews_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_reviews',
			'title'    => __( 'Contenu de la page', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-reviews.php' ),
				),
			),
			'fields'   => array( enesdogan_field_slides( 'page_slides', 1 ) ),
		)
	);
}
add_action( 'acf/init', 'enesdogan_reviews_fields' );
