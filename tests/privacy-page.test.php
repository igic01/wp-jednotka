<?php
/** Standalone checks of the one-time privacy text update; no WordPress required. */
define( 'ABSPATH', __DIR__ );
require __DIR__ . '/../includes/class-privacy-page.php';
use Jednotka\Elementor\Privacy_Page;
function check( $ok, $message ) { if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); } }
$old = '<p>Formulár údaje neukladá do databázy webu. Správa aj príloha nám prídu e-mailom do našej schránky. Na ochranu pred spamom si web na jednu minútu zapamätá zašifrovaný odtlačok.</p>';
$data = json_decode( json_encode( array( array( 'settings' => new stdClass(), 'elements' => array( array( 'settings' => array( 'editor' => $old ), 'elements' => array() ) ) ) ) ) );
check( Privacy_Page::update_editors( $data ), 'the saved text changes' );
check( false !== strpos( $data[0]->elements[0]->settings->editor, 'Formulár má dva kroky.' ), 'the two steps are described' );
check( ! Privacy_Page::update_editors( $data ), 'a second run changes nothing' );
$file = file_get_contents( __DIR__ . '/../includes/privacy-policy.html' );
check( false !== strpos( $file, 'Formulár má dva kroky.' ), 'new sites get the same text' );
echo "Privacy page checks passed.\n";
