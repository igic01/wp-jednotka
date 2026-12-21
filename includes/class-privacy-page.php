<?php
/** Creates the privacy page the contact form links to. Afterwards it is a normal page, editable in Elementor. */
namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Privacy_Page {
	const SLUG = 'ochrana-osobnych-udajov';
	const OPTION = 'jednotka_privacy_page_created';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'create' ), 30 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'style' ), 20 );
	}

	public static function style() {
		if ( is_page( self::SLUG ) ) {
			wp_enqueue_style( 'jednotka-legal', JEDNOTKA_ELEMENTOR_URL . 'assets/css/legal.css', array( 'jednotka-common' ), JEDNOTKA_ELEMENTOR_VERSION );
		}
	}

	/** Runs once. add_option() is atomic, so two visitors at the same time cannot create two pages. */
	public static function create() {
		if ( get_option( self::OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::OPTION, '1', '', false ) ) {
			return;
		}
		$existing = get_page_by_path( self::SLUG );
		// Only WordPress's own untouched draft may be replaced; anything else is someone's work.
		if ( $existing && ( 'draft' !== $existing->post_status || false === strpos( $existing->post_content, 'privacy-policy-tutorial' ) ) ) {
			return;
		}
		$text = (string) file_get_contents( JEDNOTKA_ELEMENTOR_PATH . 'includes/privacy-policy.html' );
		$id = wp_insert_post(
			array(
				'ID'           => $existing ? $existing->ID : 0,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Ochrana osobných údajov',
				'post_name'    => self::SLUG,
				'post_content' => $text,
			)
		);
		if ( ! $id ) {
			delete_option( self::OPTION );
			return;
		}
		$data = array( self::part( 'jednotka-header' ), self::container( 'text-editor', array( 'editor' => $text ) ), self::part( 'jednotka-footer' ) );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
		update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	}

	/** Header or footer as saved on the Kariéra page, so its menu and links match the site. */
	private static function part( $type ) {
		$page = get_page_by_path( 'kariera' );
		$data = $page ? json_decode( (string) get_post_meta( $page->ID, '_elementor_data', true ), true ) : array();
		foreach ( (array) $data as $element ) {
			if ( false !== strpos( (string) wp_json_encode( $element ), '"widgetType":"' . $type . '"' ) ) {
				return $element;
			}
		}
		return self::container( $type, array() );
	}

	private static function container( $type, $settings ) {
		$widget = array( 'id' => self::id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => (object) $settings, 'elements' => array() );
		return array( 'id' => self::id(), 'elType' => 'container', 'isInner' => false, 'settings' => (object) array( 'content_width' => 'full' ), 'elements' => array( $widget ) );
	}

	private static function id() {
		return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
	}
}
