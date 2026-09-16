<?php
/**
 * Primary navigation walker.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the primary menu to match the source header markup.
 */
class Blackgold_Walker_Nav extends Walker_Nav_Menu {

	/**
	 * Number of top-level items in the menu.
	 */
	protected $top_level_count = 0;

	/**
	 * Index of the top-level item currently being rendered.
	 */
	protected $top_level_index = 0;

	/**
	 * Whether this instance renders the mobile panel.
	 */
	protected $is_mobile = false;

	/**
	 * Constructor.
	 */
	public function __construct( $top_level_count = 0, $is_mobile = false ) {
		$this->top_level_count = (int) $top_level_count;
		$this->is_mobile       = (bool) $is_mobile;
	}

	/**
	 * Open a submenu list.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		unset( $args );

		if ( $this->is_mobile ) {
			$output .= '<ul class="ml-4 border-l border-white/10 pl-3">';

			return;
		}

		$indent  = str_repeat( "\t", $depth );
		$output .= "\n" . $indent;
		$output .= '<ul class="invisible absolute left-0 top-full z-50 mt-2 min-w-[12rem] rounded-xl border border-white/10 bg-panel p-2 opacity-0 shadow-xl group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">';
	}

	/**
	 * Close a submenu list.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		unset( $depth, $args );

		$output .= '</ul>';
	}

	/**
	 * Render a single menu item.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		unset( $args, $id );

		$classes    = empty( $item->classes ) ? [] : (array) $item->classes;
		$is_current = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current-menu-ancestor', $classes, true )
			|| in_array( 'current_page_item', $classes, true );

		$has_children = in_array( 'menu-item-has-children', $classes, true );

		if ( 0 === $depth ) {
			++$this->top_level_index;
		}

		$is_last_top = ( 0 === $depth && $this->top_level_index === $this->top_level_count );

		$item_classes = 'relative';

		if ( $has_children ) {
			$item_classes .= ' menu-item-has-children';
		}

		if ( $has_children && ! $this->is_mobile ) {
			$item_classes .= ' group';
		}

		$link_classes = $this->link_classes( $depth, $is_last_top, $is_current );

		$output .= '<li class="' . esc_attr( $item_classes ) . '">';

		$attributes = '';

		if ( ! empty( $item->url ) ) {
			$attributes .= ' href="' . esc_url( $item->url ) . '"';
		}

		if ( ! empty( $item->target ) ) {
			$attributes .= ' target="' . esc_attr( $item->target ) . '"';
			$attributes .= ' rel="noopener noreferrer"';
		}

		if ( ! empty( $item->attr_title ) ) {
			$attributes .= ' title="' . esc_attr( $item->attr_title ) . '"';
		}

		if ( $is_current ) {
			$attributes .= ' aria-current="page"';
		}

		$output .= '<a' . $attributes . ' class="' . esc_attr( $link_classes ) . '">';
		$output .= esc_html( $item->title );

		if ( $has_children && ! $this->is_mobile ) {
			$output .= '<span class="ml-1" aria-hidden="true">▾</span>';
		}

		$output .= '</a>';
	}

	/**
	 * Close a menu item.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		unset( $item, $depth, $args );

		$output .= '</li>';
	}

	/**
	 * Build the anchor class string for an item.
	 */
	protected function link_classes( $depth, $is_last_top, $is_current ) {
		if ( $this->is_mobile ) {
			if ( $is_last_top ) {
				return 'block py-2 text-accent';
			}

			return $is_current ? 'block py-2 text-accent' : 'block py-2 hover:text-accent';
		}

		if ( $depth > 0 ) {
			$base = 'block rounded-lg px-3 py-2 text-sm hover:bg-white/5 hover:text-accent';

			return $is_current ? $base . ' text-accent' : $base;
		}

		if ( $is_last_top ) {
			return 'inline-flex items-center rounded-full bg-accent px-5 py-2 font-semibold text-ink hover:bg-yellow-300';
		}

		return $is_current ? 'inline-flex items-center text-accent' : 'inline-flex items-center hover:text-accent';
	}
}

/**
 * Count the top-level items in a menu location.
 */
function blackgold_top_level_count( $location ) {
	static $counts = [];

	if ( isset( $counts[ $location ] ) ) {
		return $counts[ $location ];
	}

	$counts[ $location ] = 0;

	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return 0;
	}

	$items = wp_get_nav_menu_items( $locations[ $location ] );

	if ( empty( $items ) ) {
		return 0;
	}

	$count = 0;

	foreach ( $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent ) {
			++$count;
		}
	}

	$counts[ $location ] = $count;

	return $count;
}

/**
 * Print the primary navigation menu.
 */
function blackgold_nav_menu( $is_mobile = false ) {
	$count = blackgold_top_level_count( 'primary' );

	if ( ! $count ) {
		blackgold_nav_fallback( $is_mobile );

		return;
	}

	wp_nav_menu(
		[
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => $is_mobile
				? 'flex flex-col text-sm'
				: 'flex items-center gap-8 text-sm',
			'depth'          => 2,
			'fallback_cb'    => false,
			'walker'         => new Blackgold_Walker_Nav( $count, $is_mobile ),
		]
	);
}

/**
 * Print a minimal menu when no menu is assigned to the primary location.
 */
function blackgold_nav_fallback( $is_mobile = false ) {
	$classes = $is_mobile
		? 'flex flex-col text-sm'
		: 'flex items-center gap-8 text-sm';

	printf( '<ul class="%s">', esc_attr( $classes ) );

	printf(
		'<li><a href="%1$s" class="%2$s">%3$s</a></li>',
		esc_url( blackgold_index_url() ),
		esc_attr( $is_mobile ? 'block py-2 hover:text-accent' : 'inline-flex items-center hover:text-accent' ),
		esc_html__( 'Products', 'wp-blackgold' )
	);

	if ( current_user_can( 'edit_theme_options' ) ) {
		printf(
			'<li><a href="%1$s" class="%2$s">%3$s</a></li>',
			esc_url( admin_url( 'nav-menus.php' ) ),
			esc_attr( $is_mobile ? 'block py-2 text-accent' : 'inline-flex items-center rounded-full bg-accent px-5 py-2 font-semibold text-ink hover:bg-yellow-300' ),
			esc_html__( 'Add a menu', 'wp-blackgold' )
		);
	}

	echo '</ul>';
}
