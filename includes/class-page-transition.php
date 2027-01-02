<?php
/**
 * Page transition between the site's pages: a circle in the hero gradient grows from the
 * clicked point and the next page opens from it. See assets/js/page-transition.js.
 */

namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Page_Transition {

	/**
	 * Runs in <head> before the first paint. When the previous page started the transition,
	 * the new page starts covered and remembers where the click was. The light on the logo
	 * carries on from the same moment (280 is half of COVER_MS in page-transition.js). If the main script
	 * never runs, the cover is removed after three seconds.
	 */
	const HEAD_SCRIPT = <<<'JS'
(function(){try{var d=document.documentElement,s=window.sessionStorage,v=JSON.parse(s.getItem('jn-pt')||'null');s.removeItem('jn-pt');if(!v||!(Date.now()-v.t<15000)||!window.CSS||!CSS.registerProperty||window.self!==window.top||window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;d.className+=' jn-pt-in';d.setAttribute('data-jn-pt',(+v.x||0.5)+','+(+v.y||0.5)+','+(+v.t||0));requestAnimationFrame(function(){d.style.setProperty('--jn-pt-delay',(v.t-280-Date.now())+'ms')});setTimeout(function(){d.classList.remove('jn-pt-in')},3000)}catch(e){}})();
JS;

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_head', array( __CLASS__, 'head' ), 1 );
	}

	private static function enabled() {
		if ( is_admin() || is_customize_preview() ) {
			return false;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check for Elementor's preview frame.
		if ( isset( $_GET['elementor-preview'] ) ) {
			return false;
		}
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			return false;
		}
		return true;
	}

	public static function enqueue() {
		if ( ! self::enabled() ) {
			return;
		}
		wp_enqueue_style( 'jednotka-page-transition', JEDNOTKA_ELEMENTOR_URL . 'assets/css/page-transition.css', array(), JEDNOTKA_ELEMENTOR_VERSION );
		wp_enqueue_script( 'jednotka-page-transition', JEDNOTKA_ELEMENTOR_URL . 'assets/js/page-transition.js', array(), JEDNOTKA_ELEMENTOR_VERSION, true );
	}

	public static function head() {
		if ( ! self::enabled() ) {
			return;
		}
		echo '<script>' . self::HEAD_SCRIPT . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed script.
	}
}
