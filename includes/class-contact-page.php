<?php
/** Changes the pasted contact block on the Kontakt page while it is rendered. The saved page stays as it is. */
namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Contact_Page {
	/** What a client wants to know before writing. The same promises as in the FAQ on the Služby page. */
	const POINTS = array( 'Odpovieme do 24 hodín', 'Nezáväzná konzultácia zdarma', 'Konkrétny plán a cena na mieru', 'Spolupráca bez viazanosti' );
	const CACHE_OPTION = 'jednotka_contact_page_cache';

	public static function init() {
		// After Seo::contact_heading(), which turns the block's title into the page's h1.
		add_filter( 'elementor/widget/render_content', array( __CLASS__, 'render' ), 20, 2 );
		add_action( 'init', array( __CLASS__, 'clear_cache' ), 40 );
	}

	/** Elementor may keep the rendered block, so each plugin version drops that copy once. */
	public static function clear_cache() {
		if ( JEDNOTKA_ELEMENTOR_VERSION === get_option( self::CACHE_OPTION ) ) {
			return;
		}
		update_option( self::CACHE_OPTION, JEDNOTKA_ELEMENTOR_VERSION, false );
		foreach ( array( 'kontakt', 'o-nas' ) as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				delete_post_meta( $page->ID, '_elementor_element_cache' );
				clean_post_cache( $page->ID );
			}
		}
	}

	public static function render( $content, $widget ) {
		return 'html' === $widget->get_name() && false !== strpos( $content, 'class="jdn-contact"' ) ? self::update( $content ) : $content;
	}

	/** Each change applies only to the original text, so copy edited in Elementor is left alone. */
	public static function update( $content ) {
		$content = preg_replace(
			'~<(h[12]) id="jdn-contact-title">\s*Spravme aj z(?:&nbsp;|\x{00A0}|\s)vášho biznisu <span>Jednotku</span>\s*</\1>~u',
			'<h1 id="jdn-contact-title">Kontakt</h1>',
			$content
		) ?? $content;
		// The two-step form replaces the pasted one together with the script that served it.
		$content = preg_replace_callback(
			'~<form class="jdn-form" .*?</form>~s',
			array( __CLASS__, 'form' ),
			preg_replace( '~<script>(?:(?!</script>).)*?"\.jdn-form"(?:(?!</script>).)*</script>~s', '', $content ) ?? $content
		) ?? $content;
		// One sentence and the points are enough; the reply time is one of them, so the form needs no title.
		return preg_replace(
			array(
				'~<p><strong>(Povedzte nám, kam chcete posunúť svoj biznis\.)</strong>.*?</p>~su',
				'~<ul class="jdn-contact__points">\s*<li>Nezáväzná konzultácia zdarma</li>.*?</ul>~su',
				'~<p class="jdn-contact__card-title">Napíšte nám\..*?</p>~su',
			),
			array( '<p>$1</p>', '<ul class="jdn-contact__points"><li>' . implode( '</li><li>', self::POINTS ) . '</li></ul>', '' ),
			$content
		) ?? $content;
	}

	private static function form() {
		ob_start();
		include JEDNOTKA_ELEMENTOR_PATH . 'includes/contact-form.php';
		return ob_get_clean();
	}
}
