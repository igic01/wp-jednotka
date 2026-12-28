<?php
/** Standalone checks of the Kontakt block changes; no WordPress required. */
define( 'ABSPATH', __DIR__ );
define( 'JEDNOTKA_ELEMENTOR_URL', '/' );
define( 'JEDNOTKA_ELEMENTOR_PATH', __DIR__ . '/../' );
function home_url( $path ) { return 'https://example.com' . $path; }
function esc_url( $s ) { return $s; }
function esc_attr( $s ) { return htmlspecialchars( $s ); }
function esc_html( $s ) { return htmlspecialchars( $s ); }
require __DIR__ . '/../includes/class-contact-page.php';
use Jednotka\Elementor\Contact_Page;
function check( $ok, $message ) { if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); } }

$block = '<h1 id="jdn-contact-title">Spravme aj z&nbsp;vášho biznisu <span>Jednotku</span></h1><p><strong>Povedzte nám, kam chcete posunúť svoj biznis.</strong> Pozrieme sa</p><ul class="jdn-contact__points"><li>Nezáväzná konzultácia zdarma</li></ul><p class="jdn-contact__card-title">Napíšte nám. <span>Odpovieme</span></p><form class="jdn-form" action="#"><select name="oblast"></select></form><script>var keep;</script><script>document.querySelectorAll(".jdn-form")</script>';
$html = Contact_Page::update( $block );
check( false !== strpos( $html, '<h1 id="jdn-contact-title">Kontakt</h1><p>Povedzte nám, kam chcete posunúť svoj biznis.</p><ul class="jdn-contact__points"><li>Nezáväzná konzultácia zdarma</li><li>Konkrétny plán a cena na mieru</li>' ) && false !== strpos( $html, '</ul><form' ), 'title, one sentence, the points and the form' );
check( 1 === substr_count( $html, '<h1' ), 'one main heading' );
check( 1 === substr_count( $html, 'Napíšte nám.' ), 'the form title is there once' );
check( 1 === substr_count( $html, '<form' ) && false !== strpos( $html, 'jn-steps' ) && false === strpos( $html, 'oblast' ), 'the two-step form replaces the pasted one' );
check( false === strpos( $html, 'querySelectorAll' ) && false !== strpos( $html, 'var keep;' ), 'only the old form script is removed' );
check( false === strpos( $html, 'checked' ), 'nothing is ticked in advance' );
check( $html === Contact_Page::update( $html ), 'running twice changes nothing more' );
$edited = '<h1 id="jdn-contact-title">Iný nadpis</h1><li>Iný bod</li>';
check( $edited === Contact_Page::update( $edited ), 'edited copy is left alone' );
echo "Contact page render checks passed.\n";
