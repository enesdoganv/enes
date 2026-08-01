<?php
/**
 * Navigation walker with accessible dropdowns.
 *
 * The reference exposes its Services and Business submenus on hover only.
 * We keep the hover behaviour and add a real button + aria-expanded so the
 * submenus are reachable by keyboard and announced by screen readers.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Primary menu walker.
 */
class Enesdogan_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start a submenu level.
	 *
	 * @param string   $output Menu HTML, by reference.
	 * @param int      $depth  Current depth.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n{$indent}<ul class=\"sub-menu\">\n";
	}

	/**
	 * Start an element.
	 *
	 * @param string   $output            Menu HTML, by reference.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Current depth.
	 * @param stdClass $args              Menu args.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		$has_children = in_array( 'menu-item-has-children', $classes, true );

		$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

		$output .= sprintf( '<li class="%s">', esc_attr( $class_names ) );

		$atts = array(
			'title'  => $item->attr_title ?: '',
			'target' => $item->target ?: '',
			'rel'    => $item->xfn ?: '',
			'href'   => $item->url ?: '',
		);

		if ( '_blank' === $atts['target'] && ! $atts['rel'] ) {
			$atts['rel'] = 'noopener';
		}

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( '' === $value ) {
				continue;
			}
			$attributes .= sprintf(
				' %s="%s"',
				$name,
				'href' === $name ? esc_url( $value ) : esc_attr( $value )
			);
		}

		$output .= sprintf(
			'<a%s>%s</a>',
			$attributes,
			esc_html( $item->title )
		);

		if ( $has_children && 0 === $depth ) {
			$output .= sprintf(
				'<button class="nav-primary__submenu-toggle" type="button" aria-expanded="false"><span class="screen-reader-text">%s</span></button>',
				/* translators: %s: parent menu item title. */
				esc_html( sprintf( __( 'Afficher le sous-menu de %s', 'enesdogan' ), $item->title ) )
			);
		}
	}

	/**
	 * End an element.
	 *
	 * @param string   $output      Menu HTML, by reference.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Current depth.
	 * @param stdClass $args        Menu args.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
