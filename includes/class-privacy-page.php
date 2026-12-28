<?php
/** Creates the privacy page the contact form links to. Afterwards it is a normal page, editable in Elementor. */
namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Privacy_Page {
	const SLUG = 'ochrana-osobnych-udajov';
	const OPTION = 'jednotka_privacy_page_created';
	const FORM_OPTION = 'jednotka_privacy_two_step_form';
	const FORM_BACKUP = 'jednotka_privacy_two_step_form_backup';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'create' ), 30 );
		add_action( 'init', array( __CLASS__, 'describe_form' ), 40 );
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

	/** Runs once: adds the two-step contact form to the saved page. The text before it is kept in FORM_BACKUP. */
	public static function describe_form() {
		if ( get_option( self::FORM_OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::FORM_OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$raw = $page ? (string) get_post_meta( $page->ID, '_elementor_data', true ) : '';
		$data = json_decode( $raw );
		if ( ! is_array( $data ) || ! self::update_editors( $data ) ) {
			update_option( self::FORM_OPTION, 'skipped: text not found', false );
			return;
		}
		add_option( self::FORM_BACKUP, $raw, '', false );
		update_post_meta( $page->ID, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		delete_post_meta( $page->ID, '_elementor_element_cache' );
		wp_update_post( array( 'ID' => $page->ID, 'post_content' => wp_slash( self::form_text( $page->post_content ) ) ) );
		update_option( self::FORM_OPTION, 'done', false );
	}

	/** Updates every text editor widget; true when any text changed. */
	public static function update_editors( array $elements ) {
		$changed = false;
		foreach ( $elements as $element ) {
			if ( isset( $element->settings->editor ) && is_string( $element->settings->editor ) ) {
				$text = self::form_text( $element->settings->editor );
				$changed = $changed || $text !== $element->settings->editor;
				$element->settings->editor = $text;
			}
			$changed = self::update_editors( (array) ( $element->elements ?? array() ) ) || $changed;
		}
		return $changed;
	}

	public static function form_text( $text ) {
		return strtr( $text, array(
			'<li>oblasť, s ktorou potrebujete pomôcť,</li>' => '<li>oblasť, s ktorou potrebujete pomôcť,</li>
<li>orientačný rozpočet, ak ho uvediete,</li>',
			'<p>Formulár údaje neukladá do databázy webu. Správa aj príloha nám prídu e-mailom do našej schránky. Na ochranu pred spamom si web na jednu minútu zapamätá' => '<p>Odoslaný dopyt sa do databázy webu neukladá. Správa aj príloha nám prídu e-mailom do našej schránky.</p>
<p>Formulár má dva kroky. Ak v prvom kroku zaškrtnete súhlas a formulár nedokončíte, web si uloží vaše meno, e-mail a telefón, ak ho vyplníte. Asi po hodine nám ich pošle e-mailom a zo svojej databázy ich vymaže. Ak e-mail neodíde, skúša to znova najviac týždeň. Potom sa vám môžeme ozvať k rozpracovanému dopytu, na nič iné tieto údaje nepoužijeme. Právnym základom je váš súhlas (čl. 6 ods. 1 písm. a) GDPR). Bez súhlasu sa formulár nedá odoslať, vždy nám však môžete napísať alebo zavolať priamo. Súhlas môžete odvolať kedykoľvek e-mailom na info@jednotka.studio.</p>
<p>Na ochranu pred spamom si web najviac na hodinu zapamätá',
			'<li>Životopisy: do skončenia' => '<li>Nedokončené formuláre: najviac 3 mesiace, ak sa s vami medzitým nedohodneme na spolupráci.</li>
<li>Životopisy: do skončenia',
			'<p>Platné od 21. 12. 2026.</p>' => '<p>Platné od 28. 12. 2026.</p>',
		) );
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
