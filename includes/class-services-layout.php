<?php
/**
 * One-time rearrangement of the saved Služby page, so it reads like the home page:
 * hero without the card carousel, the services list right under it, then the statement,
 * the process, the home page's projects section, the FAQ and the home page's closing call
 * to action with the footer. The page stays a normal Elementor page afterwards.
 * The previous page data is kept in the jednotka_services_layout_backup option.
 */

namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Services_Layout {
	const SLUG = 'sluzby';
	const OPTION = 'jednotka_services_layout';
	const BACKUP = 'jednotka_services_layout_backup';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'apply' ), 40 );
	}

	/** Runs once. add_option() is atomic, so two visitors at the same time cannot both run it. */
	public static function apply() {
		if ( get_option( self::OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$home_id = (int) get_option( 'page_on_front' );
		if ( ! $page || ! $home_id ) {
			update_option( self::OPTION, 'skipped: page not found', false );
			return;
		}
		$raw = (string) get_post_meta( $page->ID, '_elementor_data', true );
		// Objects, not arrays, so empty settings stay {} as Elementor saved them.
		$data = json_decode( $raw );
		$home = json_decode( (string) get_post_meta( $home_id, '_elementor_data', true ) );
		$layout = is_array( $data ) ? self::layout( $data, is_array( $home ) ? $home : array() ) : null;
		if ( null === $layout ) {
			update_option( self::OPTION, 'skipped: unexpected page structure', false );
			return;
		}
		add_option( self::BACKUP, $raw, '', false );
		update_post_meta( $page->ID, '_elementor_data', wp_slash( wp_json_encode( $layout ) ) );
		foreach ( array( '_elementor_css', '_elementor_element_cache', '_elementor_page_assets' ) as $key ) {
			delete_post_meta( $page->ID, $key );
		}
		clean_post_cache( $page->ID );
		if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		update_option( self::OPTION, 'done', false );
	}

	/**
	 * The new order of the page's top-level elements (decoded as objects), or null when the page
	 * does not hold the expected sections. Sections it does not know stay in place, before the FAQ.
	 */
	public static function layout( array $page, array $home ) {
		$hero = self::top_index( $page, 'jednotka-services-hero' );
		$services = self::top_index( $page, 'jednotka-services' );
		$faq = self::top_index( $page, 'jednotka-faq' );
		if ( null === $hero || null === $services || null === $faq || count( array_unique( array( $hero, $services, $faq ) ) ) < 3 ) {
			return null;
		}
		$story = self::top_index( $page, 'jednotka-our-story' );
		$work = self::top_index( $page, 'jednotka-work' );
		$footer = self::top_index( $page, 'jednotka-footer' );
		$projects = self::copy_section( $home, 'jednotka-results' );
		$closing = self::copy_section( $home, 'jednotka-clients-footer' );

		$hero_element = self::copy( $page[ $hero ] );
		foreach ( self::widgets( $hero_element, 'jednotka-services-hero' ) as $widget ) {
			if ( ! isset( $widget->settings ) || ! is_object( $widget->settings ) ) {
				$widget->settings = new \stdClass();
			}
			$widget->settings->cards = array();
		}
		// The landscape gallery gives way to the home page's projects, when that section exists.
		$services_element = self::copy( $page[ $services ] );
		if ( $projects ) {
			self::remove_widgets( $services_element, 'jednotka-projects' );
		}

		$used = array_filter( array( $hero, $services, $story, $work, $faq, $footer ), 'is_int' );
		$rest = array();
		foreach ( $page as $index => $element ) {
			if ( in_array( $index, $used, true ) ) {
				continue;
			}
			// A section holding only the gallery goes too, once the projects section replaces it.
			if ( $projects && self::only_widget( $element, 'jednotka-projects' ) ) {
				continue;
			}
			$rest[] = $element;
		}

		$layout = array( $hero_element, $services_element );
		foreach ( array( $story, $work ) as $index ) {
			if ( null !== $index ) {
				$layout[] = $page[ $index ];
			}
		}
		if ( $projects ) {
			$layout[] = $projects;
		}
		$layout = array_merge( $layout, $rest, array( $page[ $faq ] ) );
		if ( $closing ) {
			$layout[] = $closing;
		} elseif ( null !== $footer ) {
			$layout[] = $page[ $footer ];
		}
		return $layout;
	}

	/** Index of the top-level element that holds a widget of this type. */
	private static function top_index( array $data, $type ) {
		foreach ( $data as $index => $element ) {
			if ( self::widgets( $element, $type ) ) {
				return $index;
			}
		}
		return null;
	}

	/** Every widget of this type inside an element (any type when $type is null). */
	private static function widgets( $element, $type = null ) {
		if ( ! is_object( $element ) ) {
			return array();
		}
		if ( 'widget' === ( $element->elType ?? '' ) ) {
			return ( null === $type || $type === ( $element->widgetType ?? '' ) ) ? array( $element ) : array();
		}
		$found = array();
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			$found = array_merge( $found, self::widgets( $child, $type ) );
		}
		return $found;
	}

	private static function only_widget( $element, $type ) {
		$all = self::widgets( $element );
		return 1 === count( $all ) && $type === ( $all[0]->widgetType ?? '' );
	}

	/** A home page section with new ids: the whole section when it holds only this widget. */
	private static function copy_section( array $data, $type ) {
		$index = self::top_index( $data, $type );
		if ( null === $index ) {
			return null;
		}
		$element = self::copy( $data[ $index ] );
		if ( ! self::only_widget( $element, $type ) ) {
			$element = (object) array( 'id' => '', 'elType' => 'container', 'isInner' => false, 'settings' => (object) array( 'content_width' => 'full' ), 'elements' => array( self::widgets( $element, $type )[0] ) );
		}
		self::new_ids( $element );
		return $element;
	}

	private static function copy( $element ) {
		return json_decode( wp_json_encode( $element ) );
	}

	private static function new_ids( $element ) {
		$element->id = substr( md5( uniqid( '', true ) . mt_rand() ), 0, 7 );
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			if ( is_object( $child ) ) {
				self::new_ids( $child );
			}
		}
	}

	private static function remove_widgets( $element, $type ) {
		$children = array();
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			if ( ! is_object( $child ) ) {
				continue;
			}
			if ( 'widget' === ( $child->elType ?? '' ) ) {
				if ( $type !== ( $child->widgetType ?? '' ) ) {
					$children[] = $child;
				}
				continue;
			}
			self::remove_widgets( $child, $type );
			$children[] = $child;
		}
		$element->elements = $children;
	}
}
