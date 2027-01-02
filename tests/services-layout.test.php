<?php
/** Standalone checks of the one-time Služby page rearrangement; no WordPress required. */
define( 'ABSPATH', __DIR__ );
function wp_json_encode( $data ) { return json_encode( $data ); }
require __DIR__ . '/../includes/class-services-layout.php';
use Jednotka\Elementor\Services_Layout;

function section( $id, ...$widgets ) {
	return array( 'id' => $id, 'elType' => 'container', 'isInner' => false, 'settings' => new stdClass(), 'elements' => $widgets );
}
function widget( $id, $type, $settings = array() ) {
	return array( 'id' => $id, 'elType' => 'widget', 'widgetType' => 'jednotka-' . $type, 'settings' => (object) $settings, 'elements' => array() );
}
function decode( $data ) { return json_decode( json_encode( $data ) ); }
function types( $layout ) {
	return array_map( function ( $section ) { return implode( '+', array_map( function ( $w ) { return str_replace( 'jednotka-', '', $w->widgetType ); }, $section->elements ) ); }, $layout );
}
function check( $ok, $message ) { if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); } }

// The live structure: the services list and the gallery share one section.
$page = decode( array(
	section( 'ef94474', widget( '8eb96bd', 'services-hero', array( 'heading' => 'Naše služby sú na mieru' ) ) ),
	section( '5648270', widget( 'c1bc7bd', 'our-story' ) ),
	section( '9463119', widget( '8e613db', 'work' ) ),
	section( 'ccaaa33', widget( 'd2c1a30', 'services' ), widget( 'e527f05', 'projects' ) ),
	section( 'eaf0510', widget( 'bb71406', 'faq' ) ),
	section( '74bde2e', widget( '836da2d', 'footer' ) ),
) );
$home = decode( array(
	section( 'a949bc0', widget( 'dd9294d', 'hero' ) ),
	section( '956cac7', widget( '6ce7716', 'focus' ), widget( 'd284216', 'stats' ) ),
	section( 'ad71032', widget( '23330be', 'results', array( 'title' => 'Naše projekty' ) ) ),
	section( 'e01d739', widget( '671ef6c', 'services' ) ),
	section( 'c00cd5a', widget( 'f2a7d56', 'clients-footer' ) ),
) );

$layout = Services_Layout::layout( $page, $home );
check( types( $layout ) === array( 'services-hero', 'services', 'our-story', 'work', 'results', 'faq', 'clients-footer' ), 'order is ' . implode( ', ', types( $layout ) ) );
check( array() === $layout[0]->elements[0]->settings->cards, 'the hero has no cards' );
check( 'Naše služby sú na mieru' === $layout[0]->elements[0]->settings->heading, 'the hero keeps its other settings' );
check( 'ccaaa33' === $layout[1]->id && 'd2c1a30' === $layout[1]->elements[0]->id, 'the services list keeps its section and ids' );
check( 'ad71032' !== $layout[4]->id && '23330be' !== $layout[4]->elements[0]->id, 'copied sections get new ids' );
check( 'Naše projekty' === $layout[4]->elements[0]->settings->title, 'copied sections keep their settings' );
check( isset( $page[0]->elements[0]->settings ) && ! isset( $page[0]->elements[0]->settings->cards ), 'the original data is not changed' );
$json = json_encode( Services_Layout::layout( decode( array( section( 'a', widget( 'b', 'services-hero' ) ), section( 'c', widget( 'd', 'services' ) ), section( 'e', widget( 'f', 'faq' ) ) ) ), array() ) );
check( false !== strpos( $json, '"settings":{}' ), 'empty settings stay JSON objects' );
check( false !== strpos( $json, '"cards":[]' ), 'an empty card list is saved' );
check( null === Services_Layout::layout( decode( array( section( 'x', widget( 'y', 'faq' ) ) ) ), $home ), 'an unexpected page is left alone' );

// Without the home sections the gallery and the plain footer stay.
$layout = Services_Layout::layout( $page, array() );
check( types( $layout ) === array( 'services-hero', 'services+projects', 'our-story', 'work', 'faq', 'footer' ), 'fallback order is ' . implode( ', ', types( $layout ) ) );

// The statement step: the Our Story widget gives way to a copy of the home Focus widget.
$home[1]->elements[0]->settings = (object) array( 'text' => 'Home text', 'animate' => 'yes' );
$arranged = Services_Layout::layout( $page, $home );
$swapped = Services_Layout::focus( $arranged, $home, "Prvý riadok\nDruhý", 'Kde začať' );
check( types( $swapped ) === array( 'services-hero', 'services', 'focus', 'work', 'results', 'faq', 'clients-footer' ), 'statement order is ' . implode( ', ', types( $swapped ) ) );
check( '5648270' === $swapped[2]->id, 'the statement keeps its section' );
check( '6ce7716' !== $swapped[2]->elements[0]->id, 'the copied widget gets a new id' );
check( "Prvý riadok\nDruhý" === $swapped[2]->elements[0]->settings->text && 'Kde začať' === $swapped[2]->elements[0]->settings->section_label, 'the new text is set' );
check( 'yes' === $swapped[2]->elements[0]->settings->animate, 'the other home settings stay' );
check( 'Home text' === $home[1]->elements[0]->settings->text && 'jednotka-our-story' === $arranged[2]->elements[0]->widgetType, 'the inputs are not changed' );
check( null === Services_Layout::focus( $swapped, $home, 'x', 'y' ), 'a page without the statement is left alone' );
check( null === Services_Layout::focus( $arranged, array(), 'x', 'y' ), 'nothing changes without the home widget' );

// The text step changes only the first saved text.
$first = Services_Layout::focus( $arranged, $home, Services_Layout::OLD_FOCUS_TEXT, 'Kde začať' );
$retexted = Services_Layout::set_text( $first, Services_Layout::OLD_FOCUS_TEXT, Services_Layout::FOCUS_TEXT, Services_Layout::FOCUS_LABEL );
check( Services_Layout::FOCUS_TEXT === $retexted[2]->elements[0]->settings->text && Services_Layout::FOCUS_LABEL === $retexted[2]->elements[0]->settings->section_label, 'the chosen text is set' );
check( Services_Layout::OLD_FOCUS_TEXT === $first[2]->elements[0]->settings->text, 'the input is not changed' );
check( null === Services_Layout::set_text( $retexted, Services_Layout::OLD_FOCUS_TEXT, 'x', 'y' ), 'an edited text is left alone' );

// The process heading changes only while it is the long one, even with other spacing.
$long = decode( array( section( 'w', widget( 'x', 'work', array( 'heading' => "Od prvého rozhovoru\npo výsledky,\u{00A0}ktoré vidíte" ) ) ) ) );
$short = Services_Layout::set_setting( $long, 'jednotka-work', 'heading', Services_Layout::OLD_WORK_HEADING, Services_Layout::WORK_HEADING );
check( 'Ako pracujeme' === $short[0]->elements[0]->settings->heading, 'the process heading is shortened' );
check( null === Services_Layout::set_setting( $short, 'jednotka-work', 'heading', Services_Layout::OLD_WORK_HEADING, 'x' ), 'an edited heading is left alone' );
check( null === Services_Layout::set_setting( decode( array( section( 'w', widget( 'x', 'work' ) ) ) ), 'jednotka-work', 'heading', Services_Layout::OLD_WORK_HEADING, 'x' ), 'a default heading is left alone' );

// The FAQ step replaces the original four questions only.
$old = array( array( 'question' => 'Koľko to stojí?' ), array( 'question' => 'b' ), array( 'question' => 'c' ), array( 'question' => "Budem mať prehl'ad o tom, čo sa deje?" ) );
$faq = decode( array( section( 'q', widget( 'r', 'faq', array( 'heading' => 'Časté otázky', 'questions' => $old ) ) ) ) );
$asked = Services_Layout::set_faq( $faq );
$items = $asked[0]->elements[0]->settings->questions;
check( array_column( Services_Layout::FAQ, 'answer' ) === array_column( $items, 'answer' ), 'the new answers are set' );
check( count( $items ) === count( array_unique( array_column( $items, '_id' ) ) ), 'every question has its own id' );
check( 'Časté otázky' === $asked[0]->elements[0]->settings->heading && 4 === count( $faq[0]->elements[0]->settings->questions ), 'other settings and the input stay' );
check( null === Services_Layout::set_faq( $asked ), 'new or edited questions are left alone' );
check( null === Services_Layout::set_faq( decode( array( section( 'q', widget( 'r', 'faq' ) ) ) ) ), 'default questions are left alone' );

// The review step replaces the unconfirmed review only.
$cards = array( array( '_id' => 'a', 'name' => 'Patrik B.', 'quote' => 'p' ), array( '_id' => 'b', 'name' => 'Lucia Benková', 'quote' => 'l', 'avatar_type' => 'image', 'avatar_image' => array( 'url' => 'x.jpg' ) ) );
$home = decode( array( section( 's', widget( 't', 'stats', array( 'heading' => 'H', 'testimonials' => $cards ) ) ) ) );
$reviewed = Services_Layout::set_review( $home );
$settings = $reviewed[0]->elements[0]->settings;
check( array( '_id' => 'b', 'name' => 'Zuzana Tisoňová', 'quote' => Services_Layout::REVIEW['quote'], 'avatar_type' => 'reference', 'role' => 'Web a videá' ) === (array) $settings->testimonials[1], 'the review is replaced in place, without the old picture' );
check( 'H' === $settings->heading && 'p' === $settings->testimonials[0]->quote && 'Lucia Benková' === $home[0]->elements[0]->settings->testimonials[1]->name, 'other reviews, settings and the input stay' );
check( null === Services_Layout::set_review( $reviewed ), 'a replaced review is left alone' );
echo "Services layout checks passed.\n";
