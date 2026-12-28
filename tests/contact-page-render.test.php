<?php
/** Standalone checks of the Kontakt block changes; no WordPress required. */
define( 'ABSPATH', __DIR__ );
require __DIR__ . '/../includes/class-contact-page.php';
use Jednotka\Elementor\Contact_Page;
function check( $ok, $message ) { if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); } }

$block = '<h1 id="jdn-contact-title">Spravme aj z&nbsp;vášho biznisu <span>Jednotku</span></h1><li>Ozveme sa vám do 24 hodín</li><span>Priložiť súbor (pdf, word, excel, jpg, png – max 10 MB)</span>';
$html = Contact_Page::update( $block );
check( false !== strpos( $html, '<h1 id="jdn-contact-title">Kontakt</h1><h2 class="jdn-contact__subtitle">Spravme aj z&nbsp;vášho' ), 'the title is Kontakt and the sentence follows it' );
check( 1 === substr_count( $html, '<h1' ), 'one main heading' );
check( false === strpos( $html, '24 hodín' ), 'the reply time is no longer in the list' );
check( false !== strpos( $html, 'Priložiť súbor (max 10 MB)' ), 'the file hint is short' );
check( $html === Contact_Page::update( $html ), 'running twice changes nothing more' );
$edited = '<h1 id="jdn-contact-title">Iný nadpis</h1><li>Iný bod</li>';
check( $edited === Contact_Page::update( $edited ), 'edited copy is left alone' );
echo "Contact page render checks passed.\n";
