<?php
/** Case studies: privacy rules for client numbers, links, images and review cards. */
namespace Elementor {
	class Controls_Manager { const SELECT = 'select'; }
	class Widget_Base {
		public $controls = array(); public $overrides = array();
		function start_controls_section( $key, $args ) {} function end_controls_section() {}
		function add_control( $key, $args ) { $this->controls[ $key ] = $args; }
		function get_settings_for_display() { $s = array(); foreach ( $this->controls as $key => $control ) { $s[ $key ] = $control['default'] ?? ''; } return array_replace( $s, $this->overrides ); }
		function output() { $this->register_controls(); ob_start(); $this->render(); return ob_get_clean(); }
	}
}
namespace {
	define( 'ABSPATH', __DIR__ );
	define( 'JEDNOTKA_ELEMENTOR_URL', 'plugin/' );
	function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
	function esc_attr( $s ) { return esc_html( $s ); }
	function esc_url( $s ) { return esc_html( $s ); }
	function esc_html__( $s, $d ) { return esc_html( $s ); }
	function home_url( $path ) { return 'https://example.test' . $path; }
	function get_option( $key, $default = false ) { return $default; }
	$published = true;
	$extra = array();
	function apply_filters( $name, $value ) { global $extra; return $value + $extra; }
	function get_page_by_path( $path ) { global $published; return $published ? (object) array( 'post_status' => 'publish', 'path' => $path ) : null; }
	function get_permalink( $page ) { return 'https://example.test/' . $page->path . '/'; }
	require __DIR__ . '/../includes/class-google-rating.php';
	require __DIR__ . '/../includes/class-case-studies.php';
	require __DIR__ . '/../widgets/class-case-study-widget.php';
	use Jednotka\Elementor\Case_Studies;
	use Jednotka\Elementor\Widgets\Case_Study_Widget;
	function check( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }
	function show( $settings ) { $widget = new Case_Study_Widget(); $widget->overrides = $settings; return $widget->output(); }

	$all = Case_Studies::all();
	check( array( 'stylova-a-krasna', 'progym', 'v-mall', 'loft-sport' ) === array_keys( $all ), 'Only clients cleared for the site are listed' );
	foreach ( $all as $slug => $project ) {
		$html = show( array( 'mode' => 'project', 'project' => $slug ) );
		check( ! str_contains( $html, '€' ) && ! str_contains( $html, 'Megaled' ), "$slug shows no revenue and no uncleared client" );
		check( 1 === substr_count( $html, '<h1>' ) && str_contains( $html, 'https://example.test/kontakt/' ), "$slug has one title and a contact link" );
		check( ! str_contains( $html, 'projekty/' . $slug . '/"' ), "$slug does not link to itself" );
		preg_match_all( '#plugin/(assets/images/[^"]+)#', $html, $images );
		foreach ( $images[1] as $image ) { check( is_file( __DIR__ . '/../' . $image ), "Image exists: $image" ); }
	}
	check( count( $all ) - 1 === substr_count( show( array( 'mode' => 'project', 'project' => 'stylova-a-krasna' ) ), 'class="jn-case__card"' ), 'A project lists every other project' );
	$extra = array( 'druhy' => array_replace( $all['stylova-a-krasna'], array( 'name' => 'Druhý klient', 'quote' => array( 'text' => 'Veta.', 'author' => 'Jana N.', 'role' => 'Klient' ) ) ) );
	check( str_contains( show( array( 'mode' => 'project', 'project' => 'druhy' ) ), 'Jana N.' ), 'A project shows its review' );
	check( count( $all ) + 1 === substr_count( show( array( 'mode' => 'list' ) ), '<a class="jn-case__card"' ), 'The list links every project' );
	check( str_contains( show( array( 'mode' => 'list' ) ), '<li>Redizajn e-shopu</li>' ), 'List cards name the services' );
	check( str_contains( show( array( 'mode' => 'project', 'project' => 'stylova-a-krasna' ) ), 'projekty/druhy/' ), 'Projects link to each other' );
	$extra = array();

	$html = show( array( 'mode' => 'project', 'project' => 'stylova-a-krasna' ) );
	check( 12 === substr_count( $html, 'class="jn-case__month"' ) && str_contains( $html, '3,1×' ), 'The orders chart shows every month' );
	check( ! preg_match( '/\d (objedn|nákup)/u', $html ), 'Order counts stay private' );

	$cards = Case_Studies::results_cards( array( array( '_id' => 'a', 'name' => 'Štýlová a krásna' ), array( '_id' => 'b', 'name' => 'Iný klient', 'column' => 'left' ), array( '_id' => 'c', 'name' => 'Štýlová a krásna' ), array( '_id' => 'd', 'name' => 'Cammino OZ' ) ) );
	check( array( 'Štýlová a krásna', 'Progym', 'V-mall', 'LOFT Sport', 'Iný klient' ) === array_column( $cards, 'name' ), 'Home shows one card per client, keeps other projects and drops removed ones' );
	$published = false;
	check( '#' === Case_Studies::results_cards( array() )[0]['link']['url'], 'Cards stay unlinked until the page exists' );
	echo "Case study checks passed.\n";
}
