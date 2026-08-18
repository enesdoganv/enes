<?php
/**
 * "Most read" sidebar widget — top Journal posts by real view count.
 *
 * Shared between the Journal listing (heading "Les plus lus") and the FAQ
 * page (heading "Journal"), the latter a deliberate internal link from a
 * high-intent support page into editorial content.
 *
 * @package EnesDogan
 *
 * @var array{heading?:string,exclude_id?:int} $args
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();

$enesdogan_heading = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'Les plus lus', 'enesdogan' );
$enesdogan_exclude = isset( $args['exclude_id'] ) ? (int) $args['exclude_id'] : 0;
$enesdogan_posts   = enesdogan_get_most_read_posts( 5, $enesdogan_exclude );

if ( empty( $enesdogan_posts ) ) {
	return;
}
?>
<aside class="sidebar-widget most-read" aria-labelledby="most-read-title">
	<h2 class="sidebar-widget__heading" id="most-read-title"><?php echo esc_html( $enesdogan_heading ); ?></h2>
	<ol class="most-read__list">
		<?php foreach ( $enesdogan_posts as $enesdogan_post ) : ?>
			<li>
				<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_post ) ); ?>">
					<?php echo esc_html( get_the_title( $enesdogan_post ) ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
</aside>
