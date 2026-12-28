<?php
/** Public contact form delivery. The recipient is always set by WordPress. */
namespace Jednotka\Elementor;
defined( 'ABSPATH' ) || exit;

final class Contact_Form {
	const MAX_ATTACHMENT_BYTES = 10485760;
	/** An unfinished enquiry waits this long, then goes to the site's inbox and is deleted. */
	const DRAFT_WAIT = 3600;
	const DRAFT_MAX_AGE = 604800;
	const DRAFTS_PER_HOUR = 10;
	const DRAFT_EVENT = 'jednotka_contact_draft_due';
	const ATTACHMENT_TYPES = array(
		'pdf' => 'application/pdf',
		'doc' => 'application/msword',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'xls' => 'application/vnd.ms-excel',
		'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		'jpg|jpeg' => 'image/jpeg',
		'png' => 'image/png',
	);

	public static function init() {
		add_action( 'wp_ajax_jednotka_contact', array( __CLASS__, 'submit' ) );
		add_action( 'wp_ajax_nopriv_jednotka_contact', array( __CLASS__, 'submit' ) );
		add_action( 'wp_ajax_jednotka_contact_draft', array( __CLASS__, 'save_draft' ) );
		add_action( 'wp_ajax_nopriv_jednotka_contact_draft', array( __CLASS__, 'save_draft' ) );
		add_action( self::DRAFT_EVENT, array( __CLASS__, 'send_draft' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_page_script' ) );
	}

	public static function enqueue_page_script() {
		if ( ! is_page( 'kontakt' ) ) {
			return;
		}
		wp_enqueue_style( 'jednotka-contact-page', JEDNOTKA_ELEMENTOR_URL . 'assets/css/contact-page.css', array( 'jednotka-common' ), JEDNOTKA_ELEMENTOR_VERSION );
		wp_enqueue_script( 'jednotka-contact-page', JEDNOTKA_ELEMENTOR_URL . 'assets/js/contact-page.js', array(), JEDNOTKA_ELEMENTOR_VERSION, true );
		wp_localize_script( 'jednotka-contact-page', 'jednotkaContact', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'jednotka_contact' ) ) );
	}

	/** Validates the optional upload. Returns attachments for wp_mail, keyed by file name. */
	private static function attachment() {
		$file = $_FILES['attachment'] ?? null;
		if ( ! is_array( $file ) || UPLOAD_ERR_NO_FILE === ( $file['error'] ?? UPLOAD_ERR_NO_FILE ) ) {
			return array();
		}
		if ( UPLOAD_ERR_OK !== $file['error'] || ! is_string( $file['name'] ?? null ) || ! is_string( $file['tmp_name'] ?? null ) || (int) $file['size'] > self::MAX_ATTACHMENT_BYTES || ! is_uploaded_file( $file['tmp_name'] ) ) {
			wp_send_json_error( array( 'message' => 'Súbor sa nepodarilo nahrať. Môže mať najviac 10 MB.' ), 400 );
		}
		$name = sanitize_file_name( wp_unslash( $file['name'] ) );
		$type = wp_check_filetype_and_ext( $file['tmp_name'], $name, self::ATTACHMENT_TYPES );
		if ( empty( $type['ext'] ) ) {
			wp_send_json_error( array( 'message' => 'Tento typ súboru nie je podporovaný. Použite pdf, word, excel, jpg alebo png.' ), 400 );
		}
		return array( $name => $file['tmp_name'] );
	}

	/** The option holding one unfinished enquiry, or '' when the visitor's token is not valid. */
	private static function draft_key() {
		$token = $_POST['token'] ?? '';
		return is_string( $token ) && preg_match( '/^[a-f0-9]{32}$/D', $token ) ? 'jn_draft_' . $token : '';
	}

	private static function delete_draft( $key ) {
		if ( '' !== $key ) {
			delete_option( $key );
			wp_clear_scheduled_hook( self::DRAFT_EVENT, array( $key ) );
		}
	}

	/** Step 1 of the form: keeps the contact details, only with consent. Without it any earlier copy is deleted. */
	public static function save_draft() {
		self::check_request();
		$key = self::draft_key();
		$fields = self::fields( array( 'name' => 200, 'email' => 254, 'phone' => 80, 'website' => 200, 'consent' => 1 ) );
		if ( '' === $key || '' !== $fields['website'] || '' === $fields['name'] || ! is_email( $fields['email'] ) ) {
			wp_send_json_error( array( 'message' => 'Vyplňte meno a platnú emailovú adresu.' ), 400 );
		}
		if ( '1' !== $fields['consent'] ) {
			self::delete_draft( $key );
			wp_send_json_success( array( 'saved' => false ) );
		}
		$rate_key = 'jn_drafts_' . self::visitor();
		$count = (int) get_transient( $rate_key );
		if ( $count >= self::DRAFTS_PER_HOUR ) {
			wp_send_json_error( array( 'message' => 'Skúste to neskôr.' ), 429 );
		}
		set_transient( $rate_key, $count + 1, 3600 );
		update_option( $key, array( 'name' => $fields['name'], 'email' => $fields['email'], 'phone' => $fields['phone'], 'time' => time() ), false );
		wp_clear_scheduled_hook( self::DRAFT_EVENT, array( $key ) );
		wp_schedule_single_event( time() + self::DRAFT_WAIT, self::DRAFT_EVENT, array( $key ) );
		wp_send_json_success( array( 'saved' => true ) );
	}

	/** Sends an unfinished enquiry to the site's inbox and deletes it. A failed e-mail is retried hourly for a week. */
	public static function send_draft( $key ) {
		$draft = get_option( $key );
		if ( ! is_array( $draft ) ) {
			return;
		}
		$recipient = get_option( 'admin_email' );
		$body = "Návštevník vyplnil prvý krok formulára, ale dopyt nedokončil.\nSúhlasil so spracovaním osobných údajov. Ozvite sa mu len k tomuto dopytu, súhlas neplatí pre newsletter ani iný marketing.\n\n"
			. 'Meno: ' . $draft['name'] . "\nEmail: " . $draft['email'] . "\nTelefón: " . $draft['phone'] . "\nSúhlas udelený: " . wp_date( 'j. n. Y H:i', $draft['time'] ) . "\n";
		$sent = is_email( $recipient ) && wp_mail( $recipient, 'Nedokončený dopyt – Jednotka', $body, array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $draft['email'] ) );
		if ( $sent || time() - $draft['time'] > self::DRAFT_MAX_AGE ) {
			delete_option( $key );
			return;
		}
		wp_schedule_single_event( time() + self::DRAFT_WAIT, self::DRAFT_EVENT, array( $key ) );
	}

	private static function visitor() {
		return hash_hmac( 'sha256', (string) ( $_SERVER['REMOTE_ADDR'] ?? 'unknown' ), wp_salt( 'nonce' ) );
	}

	private static function check_request() {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			wp_send_json_error( array( 'message' => 'Použite kontaktný formulár.' ), 405 );
		}
		$nonce = isset( $_POST['nonce'] ) && is_string( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'jednotka_contact' ) ) {
			wp_send_json_error( array( 'message' => 'Platnosť formulára vypršala. Obnovte stránku a skúste znova.' ), 403 );
		}
	}

	/** Cleaned text fields; $limits holds the longest allowed text of each. */
	private static function fields( array $limits ) {
		$fields = array();
		foreach ( $limits as $key => $limit ) {
			$value = $_POST[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > $limit * 4 ) {
				wp_send_json_error( array( 'message' => 'Skontrolujte vyplnené údaje. Text je príliš dlhý.' ), 400 );
			}
			$fields[ $key ] = 'message' === $key ? sanitize_textarea_field( wp_unslash( $value ) ) : sanitize_text_field( wp_unslash( $value ) );
		}
		return $fields;
	}

	public static function submit() {
		self::check_request();
		$fields = self::fields( array( 'name' => 200, 'email' => 254, 'phone' => 80, 'interest' => 200, 'budget' => 80, 'message' => 5000, 'website' => 200 ) );
		if ( '' !== $fields['website'] || '' === trim( $fields['name'] ) || ! is_email( $fields['email'] ) ) {
			wp_send_json_error( array( 'message' => 'Vyplňte meno a platnú emailovú adresu.' ), 400 );
		}
		$rate_key = 'jn_contact_' . self::visitor();
		if ( get_transient( $rate_key ) ) {
			wp_send_json_error( array( 'message' => 'Pred ďalším odoslaním počkajte jednu minútu.' ), 429 );
		}
		$attachments = self::attachment();
		$recipient = get_option( 'admin_email' );
		if ( ! is_email( $recipient ) ) {
			wp_send_json_error( array( 'message' => 'Formulár momentálne nie je dostupný. Skúste nás kontaktovať telefonicky.' ), 503 );
		}
		set_transient( $rate_key, 1, 60 );
		$body = "Nový dopyt z kontaktného formulára\n\n";
		foreach ( array( 'name' => 'Meno', 'email' => 'Email', 'phone' => 'Telefón', 'interest' => 'Záujem', 'budget' => 'Rozpočet', 'message' => 'Správa' ) as $key => $label ) {
			$body .= $label . ': ' . $fields[ $key ] . "\n";
		}
		$sent = wp_mail( $recipient, 'Nový dopyt – Jednotka', $body, array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $fields['email'] ), $attachments );
		if ( ! $sent ) {
			wp_send_json_error( array( 'message' => 'Správu sa nepodarilo odoslať. Skúste to neskôr alebo nám zavolajte.' ), 500 );
		}
		self::delete_draft( self::draft_key() );
		wp_send_json_success( array( 'message' => 'Ďakujeme! Vaša správa bola odoslaná. Čoskoro sa vám ozveme.' ) );
	}
}
