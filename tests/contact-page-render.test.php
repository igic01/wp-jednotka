<?php
/** Standalone checks of the Kontakt block changes; no WordPress required. */
define( 'ABSPATH', __DIR__ );
define( 'JEDNOTKA_ELEMENTOR_PATH', __DIR__ . '/../' );
function home_url( $path ) { return 'https://example.com' . $path; }
function esc_url( $s ) { return $s; }
function esc_attr( $s ) { return htmlspecialchars( $s ); }
function esc_html( $s ) { return htmlspecialchars( $s ); }
require __DIR__ . '/../includes/class-contact-page.php';
use Jednotka\Elementor\Contact_Page;
function check( $ok, $message ) { if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); } }

$block = '<h1 id="jdn-contact-title">Spravme aj z&nbsp;vášho biznisu <span>Jednotku</span></h1><li>Ozveme sa vám do 24 hodín</li><form class="jdn-form" action="#"><select name="oblast"></select></form><script>var keep;</script><script>document.querySelectorAll(".jdn-form")</script>';
$html = Contact_Page::update( $block );
check( false !== strpos( $html, '<h1 id="jdn-contact-title">Kontakt</h1><h2 class="jdn-contact__subtitle">Spravme aj z&nbsp;vášho' ), 'the title is Kontakt and the sentence follows it' );
check( 1 === substr_count( $html, '<h1' ), 'one main heading' );
check( false === strpos( $html, '24 hodín' ), 'the reply time is no longer in the list' );
check( 1 === substr_count( $html, '<form' ) && false !== strpos( $html, 'jn-steps' ) && false === strpos( $html, 'oblast' ), 'the two-step form replaces the pasted one' );
check( false === strpos( $html, 'querySelectorAll' ) && false !== strpos( $html, 'var keep;' ), 'only the old form script is removed' );
check( false === strpos( $html, 'checked' ), 'nothing is ticked in advance' );
check( $html === Contact_Page::update( $html ), 'running twice changes nothing more' );
$edited = '<h1 id="jdn-contact-title">Iný nadpis</h1><li>Iný bod</li>';
check( $edited === Contact_Page::update( $edited ), 'edited copy is left alone' );
echo "Contact page render checks passed.\n";
