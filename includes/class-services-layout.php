<?php
/**
 * One-time rearrangement of the saved Služby page, so it reads like the home page:
 * hero without the card carousel, the services list right under it, then the statement,
 * the process, the home page's projects section, the FAQ and the home page's closing call
 * to action with the footer. The page stays a normal Elementor page afterwards.
 * The previous page data is kept in the jednotka_services_layout_backup option.
 * A second one-time step swaps the statement under the services list for the home page's
 * statement with service badges, with its own text; the data before it is kept in
 * jednotka_services_focus_backup.
 */

namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Services_Layout {
	const SLUG = 'sluzby';
	const OPTION = 'jednotka_services_layout';
	const BACKUP = 'jednotka_services_layout_backup';
	const FOCUS_OPTION = 'jednotka_services_focus';
	const FOCUS_BACKUP = 'jednotka_services_focus_backup';
	const FOCUS_TEXT = "Nemusíte rozumieť marketingu.\nNechajte to na nás.";
	const FOCUS_LABEL = 'Marketing nechajte na nás';
	// The first text the statement step saved; set_text() replaces it once, unless someone edited it.
	const OLD_FOCUS_TEXT = "Neviete, ktorú službu potrebujete?\nPo prvom rozhovore vám povieme, kde začať.";
	const TEXT_OPTION = 'jednotka_services_focus_text';
	const TEXT_BACKUP = 'jednotka_services_focus_text_backup';
	// The process heading, shortened to match the other section headings.
	const WORK_OPTION = 'jednotka_services_work_heading';
	const WORK_BACKUP = 'jednotka_services_work_heading_backup';
	const OLD_WORK_HEADING = 'Od prvého rozhovoru po výsledky, ktoré vidíte';
	const WORK_HEADING = 'Ako pracujeme';

	const FAQ_OPTION = 'jednotka_services_faq';
	const FAQ_BACKUP = 'jednotka_services_faq_backup';
	/** The FAQ on the Služby page; also the FAQ widget's default questions. */
	const FAQ = array(
		array( 'question' => 'Koľko to stojí?', 'answer' => 'Závisí to od toho, čo potrebujete. Vždy vám nájdeme riešenie na mieru, aby ste zbytočne neplatili za niečo, čo vášmu biznisu nepomôže. Web sa zvyčajne pohybuje od 300 do 1 000 €. Ak vám stačí jednoduchý prezentačný web, nebudeme vás tlačiť do väčšieho.' ),
		array( 'question' => 'Ako dlho to bude trvať?', 'answer' => 'Závisí to od toho, čo pre vás robíme. Bežný web alebo logo zvyčajne do 2 týždňov po dodaní podkladov. Rozbehnúť e-shop alebo marketing trvá dlhšie a výsledky tam uvidíte až neskôr.' ),
		array( 'question' => 'Som viazaný zmluvou?', 'answer' => 'Nie, nie ste viazaní. Snažíme sa urobiť čo najviac, aby sa váš biznis rozbehol, ale nemusíte s nami ďalej spolupracovať, ak nechcete.' ),
		array( 'question' => 'Budem mať prehľad o tom, čo sa deje?', 'answer' => 'Áno. Komunikujeme cez e-mail aj WhatsApp a v tíme máme ľudí priamo na komunikáciu. Ak treba, ozve sa vám priamo grafik alebo technik. Keď vám riešenie odovzdáme, ukážeme vám, ako funguje, cez hovor alebo v dokumentácii. K dispozícii sme aj potom, ak by ste s ním mali problém.' ),
		array( 'question' => 'Čo budete odo mňa potrebovať?', 'answer' => 'Všetky materiály, ktoré k projektu máte. Pri webe sú to napríklad fotografie z vášho biznisu alebo produktov, prípadne texty. Poradíme si s tým, čo nám poskytnete, a chýbajúce texty vieme doplniť. Nemusíte mať teda stres, že nemáte zozbierané všetky podklady.' ),
		array( 'question' => 'Viete upraviť web alebo e-shop, ktorý už mám?', 'answer' => 'Áno, či už beží na Shoptete, Webareali alebo inej platforme. Šablónu vám upravíme na mieru priamo v kóde.' ),
	);

	const REVIEW_OPTION = 'jednotka_home_review';
	const REVIEW_BACKUP = 'jednotka_home_review_backup';
	const OLD_REVIEWER = 'Lucia Benková';
	/** A review from the Google profile, word for word. It replaces the unconfirmed one on the home page. */
	const REVIEW = array(
		'quote' => 'Výborná spolupráca, profesionálny prístup a kvalitne odvedená práca. S webovou stránkou aj videami sme veľmi spokojní. Oceňujeme ochotu, komunikáciu a určite odporúčame ďalej.',
		'name'  => 'Zuzana Tisoňová',
		'role'  => 'Web a videá',
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'apply' ), 40 );
		add_action( 'init', array( __CLASS__, 'apply_focus' ), 41 );
		add_action( 'init', array( __CLASS__, 'apply_text' ), 42 );
		add_action( 'init', array( __CLASS__, 'apply_work_heading' ), 43 );
		add_action( 'init', array( __CLASS__, 'apply_faq' ), 44 );
		add_action( 'init', array( __CLASS__, 'apply_review' ), 45 );
	}

	/** Runs once: the unconfirmed review saved on the home page becomes the one from Google. */
	public static function apply_review() {
		if ( get_option( self::REVIEW_OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::REVIEW_OPTION, 'started', '', false ) ) {
			return;
		}
		$home_id = (int) get_option( 'page_on_front' );
		$raw = $home_id ? (string) get_post_meta( $home_id, '_elementor_data', true ) : '';
		$data = json_decode( $raw );
		$layout = is_array( $data ) ? self::set_review( $data ) : null;
		if ( null === $layout ) {
			update_option( self::REVIEW_OPTION, 'skipped: review not saved or already changed', false );
			return;
		}
		self::save( $home_id, $raw, $layout, self::REVIEW_BACKUP );
		update_option( self::REVIEW_OPTION, 'done', false );
	}

	/** The page with the old review replaced by self::REVIEW; null when it is not there. */
	public static function set_review( array $page ) {
		$layout = self::copy( $page );
		foreach ( $layout as $element ) {
			foreach ( self::widgets( $element, 'jednotka-stats' ) as $widget ) {
				foreach ( (array) ( $widget->settings->testimonials ?? array() ) as $card ) {
					if ( ! is_object( $card ) || self::OLD_REVIEWER !== trim( $card->name ?? '' ) ) {
						continue;
					}
					foreach ( self::REVIEW as $key => $value ) {
						$card->$key = $value;
					}
					// The picture and link belonged to the old review; the card shows the initial instead.
					$card->avatar_type = 'reference';
					unset( $card->avatar_image, $card->avatar_video, $card->avatar_poster, $card->review_link );
					return $layout;
				}
			}
		}
		return null;
	}

	/** Runs once: the first four saved questions, if still there, become the new FAQ. */
	public static function apply_faq() {
		if ( get_option( self::FAQ_OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::FAQ_OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$raw = $page ? (string) get_post_meta( $page->ID, '_elementor_data', true ) : '';
		$data = json_decode( $raw );
		$layout = is_array( $data ) ? self::set_faq( $data ) : null;
		if ( null === $layout ) {
			// Nothing saved means the widget shows its defaults, which are already the new questions.
			update_option( self::FAQ_OPTION, 'skipped: questions not saved or already changed', false );
			return;
		}
		self::save( $page->ID, $raw, $layout, self::FAQ_BACKUP );
		update_option( self::FAQ_OPTION, 'done', false );
	}

	/** The page with the original four FAQ questions replaced by self::FAQ; null when they are not there. */
	public static function set_faq( array $page ) {
		$layout = self::copy( $page );
		foreach ( $layout as $element ) {
			foreach ( self::widgets( $element, 'jednotka-faq' ) as $widget ) {
				$saved = $widget->settings->questions ?? null;
				// Only the start of the last question is compared: its saved text has a typo the site fixes on output.
				if ( ! is_array( $saved ) || 4 !== count( $saved ) || 'Koľko to stojí?' !== trim( $saved[0]->question ?? '' ) || 0 !== strpos( trim( $saved[3]->question ?? '' ), 'Budem mať' ) ) {
					continue;
				}
				$widget->settings->questions = array_map( function ( $item ) {
					return (object) ( array( '_id' => substr( md5( $item['question'] ), 0, 7 ) ) + $item );
				}, self::FAQ );
				return $layout;
			}
		}
		return null;
	}

	/** Runs once: the saved process heading, if it is still the long one, becomes the short one. */
	public static function apply_work_heading() {
		if ( get_option( self::WORK_OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::WORK_OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$raw = $page ? (string) get_post_meta( $page->ID, '_elementor_data', true ) : '';
		$data = json_decode( $raw );
		$layout = is_array( $data ) ? self::set_setting( $data, 'jednotka-work', 'heading', self::OLD_WORK_HEADING, self::WORK_HEADING ) : null;
		if ( null === $layout ) {
			// Nothing saved means the widget shows its default, which is already the short heading.
			update_option( self::WORK_OPTION, 'skipped: heading not saved or already changed', false );
			return;
		}
		self::save( $page->ID, $raw, $layout, self::WORK_BACKUP );
		update_option( self::WORK_OPTION, 'done', false );
	}

	/**
	 * The page with the first $type widget's $key changed from $old to $new (spacing and
	 * line breaks ignored when comparing), plus any $extra settings; null when no widget holds $old.
	 */
	public static function set_setting( array $page, $type, $key, $old, $new, array $extra = array() ) {
		$normal = function ( $text ) { return trim( preg_replace( '/\s+/', ' ', str_replace( "\u{00A0}", ' ', (string) $text ) ) ); };
		$layout = self::copy( $page );
		foreach ( $layout as $element ) {
			foreach ( self::widgets( $element, $type ) as $widget ) {
				if ( isset( $widget->settings->$key ) && $normal( $old ) === $normal( $widget->settings->$key ) ) {
					$widget->settings->$key = $new;
					foreach ( $extra as $name => $value ) {
						$widget->settings->$name = $value;
					}
					return $layout;
				}
			}
		}
		return null;
	}

	/** Runs once, after apply_focus(): puts the chosen statement text in place of the first one. */
	public static function apply_text() {
		if ( get_option( self::TEXT_OPTION ) || 'done' !== get_option( self::FOCUS_OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::TEXT_OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$raw = $page ? (string) get_post_meta( $page->ID, '_elementor_data', true ) : '';
		$data = json_decode( $raw );
		$layout = is_array( $data ) ? self::set_text( $data, self::OLD_FOCUS_TEXT, self::FOCUS_TEXT, self::FOCUS_LABEL ) : null;
		if ( null === $layout ) {
			update_option( self::TEXT_OPTION, 'skipped: text already changed', false );
			return;
		}
		self::save( $page->ID, $raw, $layout, self::TEXT_BACKUP );
		update_option( self::TEXT_OPTION, 'done', false );
	}

	/** The page with the Focus statement's $old text changed to $new; null when it holds something else. */
	public static function set_text( array $page, $old, $new, $label ) {
		return self::set_setting( $page, 'jednotka-focus', 'text', $old, $new, array( 'section_label' => $label ) );
	}

	/** Runs once, after apply(): the statement becomes the home page's one with badges. */
	public static function apply_focus() {
		if ( get_option( self::FOCUS_OPTION ) || 'done' !== get_option( self::OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::FOCUS_OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$home_id = (int) get_option( 'page_on_front' );
		if ( ! $page || ! $home_id ) {
			update_option( self::FOCUS_OPTION, 'skipped: page not found', false );
			return;
		}
		$raw = (string) get_post_meta( $page->ID, '_elementor_data', true );
		$data = json_decode( $raw );
		$home = json_decode( (string) get_post_meta( $home_id, '_elementor_data', true ) );
		$layout = ( is_array( $data ) && is_array( $home ) ) ? self::focus( $data, $home, self::FOCUS_TEXT, self::FOCUS_LABEL ) : null;
		if ( null === $layout ) {
			update_option( self::FOCUS_OPTION, 'skipped: unexpected page structure', false );
			return;
		}
		self::save( $page->ID, $raw, $layout, self::FOCUS_BACKUP );
		update_option( self::FOCUS_OPTION, 'done', false );
	}

	/**
	 * The page with its Our Story statement replaced by a copy of the home page's Focus widget,
	 * carrying the given text; null when either is missing. The section around it stays.
	 */
	public static function focus( array $page, array $home, $text, $label ) {
		$index = self::top_index( $home, 'jednotka-focus' );
		if ( null === $index || null === self::top_index( $page, 'jednotka-our-story' ) ) {
			return null;
		}
		$focus = self::copy( self::widgets( $home[ $index ], 'jednotka-focus' )[0] );
		self::new_ids( $focus );
		if ( ! isset( $focus->settings ) || ! is_object( $focus->settings ) ) {
			$focus->settings = new \stdClass();
		}
		$focus->settings->text = $text;
		$focus->settings->section_label = $label;
		$layout = self::copy( $page );
		foreach ( $layout as $element ) {
			if ( self::replace_widget( $element, 'jednotka-our-story', $focus ) ) {
				return $layout;
			}
		}
		return null;
	}

	/** Puts $widget in place of the first widget of this type inside $element. */
	private static function replace_widget( $element, $type, $widget ) {
		if ( ! is_object( $element ) || ! isset( $element->elements ) || ! is_array( $element->elements ) ) {
			return false;
		}
		foreach ( $element->elements as $i => $child ) {
			if ( is_object( $child ) && 'widget' === ( $child->elType ?? '' ) && $type === ( $child->widgetType ?? '' ) ) {
				$element->elements[ $i ] = $widget;
				return true;
			}
			if ( self::replace_widget( $child, $type, $widget ) ) {
				return true;
			}
		}
		return false;
	}

	/** Saves new page data, keeping the old in $backup and clearing Elementor's caches. */
	private static function save( $page_id, $raw, $layout, $backup ) {
		add_option( $backup, $raw, '', false );
		update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $layout ) ) );
		foreach ( array( '_elementor_css', '_elementor_element_cache', '_elementor_page_assets' ) as $key ) {
			delete_post_meta( $page_id, $key );
		}
		clean_post_cache( $page_id );
		if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	/** Runs once. add_option() is atomic, so two visitors at the same time cannot both run it. */
	public static function apply() {
		if ( get_option( self::OPTION ) || ! did_action( 'elementor/loaded' ) || ! add_option( self::OPTION, 'started', '', false ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		$home_id = (int) get_option( 'page_on_front' );
		if ( ! $page || ! $home_id ) {
			update_option( self::OPTION, 'skipped: page not found', false );
			return;
		}
		$raw = (string) get_post_meta( $page->ID, '_elementor_data', true );
		// Objects, not arrays, so empty settings stay {} as Elementor saved them.
		$data = json_decode( $raw );
		$home = json_decode( (string) get_post_meta( $home_id, '_elementor_data', true ) );
		$layout = is_array( $data ) ? self::layout( $data, is_array( $home ) ? $home : array() ) : null;
		if ( null === $layout ) {
			update_option( self::OPTION, 'skipped: unexpected page structure', false );
			return;
		}
		self::save( $page->ID, $raw, $layout, self::BACKUP );
		update_option( self::OPTION, 'done', false );
	}

	/**
	 * The new order of the page's top-level elements (decoded as objects), or null when the page
	 * does not hold the expected sections. Sections it does not know stay in place, before the FAQ.
	 */
	public static function layout( array $page, array $home ) {
		$hero = self::top_index( $page, 'jednotka-services-hero' );
		$services = self::top_index( $page, 'jednotka-services' );
		$faq = self::top_index( $page, 'jednotka-faq' );
		if ( null === $hero || null === $services || null === $faq || count( array_unique( array( $hero, $services, $faq ) ) ) < 3 ) {
			return null;
		}
		$story = self::top_index( $page, 'jednotka-our-story' );
		$work = self::top_index( $page, 'jednotka-work' );
		$footer = self::top_index( $page, 'jednotka-footer' );
		$projects = self::copy_section( $home, 'jednotka-results' );
		$closing = self::copy_section( $home, 'jednotka-clients-footer' );

		$hero_element = self::copy( $page[ $hero ] );
		foreach ( self::widgets( $hero_element, 'jednotka-services-hero' ) as $widget ) {
			if ( ! isset( $widget->settings ) || ! is_object( $widget->settings ) ) {
				$widget->settings = new \stdClass();
			}
			$widget->settings->cards = array();
		}
		// The landscape gallery gives way to the home page's projects, when that section exists.
		$services_element = self::copy( $page[ $services ] );
		if ( $projects ) {
			self::remove_widgets( $services_element, 'jednotka-projects' );
		}

		$used = array_filter( array( $hero, $services, $story, $work, $faq, $footer ), 'is_int' );
		$rest = array();
		foreach ( $page as $index => $element ) {
			if ( in_array( $index, $used, true ) ) {
				continue;
			}
			// A section holding only the gallery goes too, once the projects section replaces it.
			if ( $projects && self::only_widget( $element, 'jednotka-projects' ) ) {
				continue;
			}
			$rest[] = $element;
		}

		$layout = array( $hero_element, $services_element );
		foreach ( array( $story, $work ) as $index ) {
			if ( null !== $index ) {
				$layout[] = $page[ $index ];
			}
		}
		if ( $projects ) {
			$layout[] = $projects;
		}
		$layout = array_merge( $layout, $rest, array( $page[ $faq ] ) );
		if ( $closing ) {
			$layout[] = $closing;
		} elseif ( null !== $footer ) {
			$layout[] = $page[ $footer ];
		}
		return $layout;
	}

	/** Index of the top-level element that holds a widget of this type. */
	private static function top_index( array $data, $type ) {
		foreach ( $data as $index => $element ) {
			if ( self::widgets( $element, $type ) ) {
				return $index;
			}
		}
		return null;
	}

	/** Every widget of this type inside an element (any type when $type is null). */
	private static function widgets( $element, $type = null ) {
		if ( ! is_object( $element ) ) {
			return array();
		}
		if ( 'widget' === ( $element->elType ?? '' ) ) {
			return ( null === $type || $type === ( $element->widgetType ?? '' ) ) ? array( $element ) : array();
		}
		$found = array();
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			$found = array_merge( $found, self::widgets( $child, $type ) );
		}
		return $found;
	}

	private static function only_widget( $element, $type ) {
		$all = self::widgets( $element );
		return 1 === count( $all ) && $type === ( $all[0]->widgetType ?? '' );
	}

	/** A home page section with new ids: the whole section when it holds only this widget. */
	private static function copy_section( array $data, $type ) {
		$index = self::top_index( $data, $type );
		if ( null === $index ) {
			return null;
		}
		$element = self::copy( $data[ $index ] );
		if ( ! self::only_widget( $element, $type ) ) {
			$element = (object) array( 'id' => '', 'elType' => 'container', 'isInner' => false, 'settings' => (object) array( 'content_width' => 'full' ), 'elements' => array( self::widgets( $element, $type )[0] ) );
		}
		self::new_ids( $element );
		return $element;
	}

	private static function copy( $element ) {
		return json_decode( wp_json_encode( $element ) );
	}

	private static function new_ids( $element ) {
		$element->id = substr( md5( uniqid( '', true ) . mt_rand() ), 0, 7 );
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			if ( is_object( $child ) ) {
				self::new_ids( $child );
			}
		}
	}

	private static function remove_widgets( $element, $type ) {
		$children = array();
		foreach ( (array) ( $element->elements ?? array() ) as $child ) {
			if ( ! is_object( $child ) ) {
				continue;
			}
			if ( 'widget' === ( $child->elType ?? '' ) ) {
				if ( $type !== ( $child->widgetType ?? '' ) ) {
					$children[] = $child;
				}
				continue;
			}
			self::remove_widgets( $child, $type );
			$children[] = $child;
		}
		$element->elements = $children;
	}
}
