<?php
/**
 * Case studies: project data, the /projekty/ pages and links from the home page cards.
 * Texts live here so every page keeps one source; the pages hold only the widget that shows them.
 */

namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Case_Studies {
	const PARENT = 'projekty';
	const SEED_OPTION = 'jednotka_case_studies_version';
	/** Raise after adding a project, so its page gets created. */
	const SEED_VERSION = '1';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'seed' ), 30 );
		add_action( 'wp_head', array( __CLASS__, 'meta_description' ), 1 );
		add_filter( 'document_title_parts', array( __CLASS__, 'title_parts' ), 20 );
	}

	/** Image URL inside the plugin, or an absolute URL as given. */
	public static function image( $file ) {
		if ( '' === $file || preg_match( '#^https?://#', $file ) ) {
			return $file;
		}
		return JEDNOTKA_ELEMENTOR_URL . 'assets/images/case-studies/' . $file;
	}

	public static function all() {
		$projects = array(
			'stylova-a-krasna' => array(
				'name'  => 'Štýlová a krásna',
				'site'  => array( 'url' => 'https://www.stylovaakrasna.sk/', 'label' => 'stylovaakrasna.sk' ),
				'tags'  => array( 'Redizajn e-shopu', 'E-mailing', 'Meta reklamy' ),
				'card'  => array( 'badge' => 'E-shop, e-maily, reklamy', 'line' => 'Trikrát viac objednávok za jeden mesiac', 'image' => 'https://jednotka.studio/wp-content/uploads/2026/10/MacBook_Mockup_2-scaled-1.webp' ),
				'title' => 'Trikrát viac objednávok za jeden mesiac',
				'intro' => 'Štýlová a krásna je e-shop s farbami na vlasy a profesionálnou kozmetikou. Na Slovensku a v Česku výhradne zastupuje značku Nirvel. Prerobili sme mu vzhľad, rozbehli e-maily a staráme sa o reklamy na Facebooku a Instagrame.',
				'cover' => array( 'src' => 'https://jednotka.studio/wp-content/uploads/2026/10/MacBook_Mockup_2-scaled-1.webp', 'alt' => 'Nový e-shop Štýlová a krásna na notebooku' ),
				'stats' => array(
					array( '3×', 'viac objednávok v novembri než v októbri 2026', 'growth' ),
					array( '56 %', 'novembrových objednávok prišlo z Meta reklám', 'cart' ),
					array( '453 %', 'návratnosť Meta reklám v novembri', 'growth' ),
					array( '30 %', 'objednávok z e-mailov príde automaticky', 'auto' ),
				),
				'results' => array(
					'title'   => 'Objednávky v roku 2026',
					'text'    => array(
						'Od februára do októbra objednávky postupne klesali. V novembri ich prišlo trikrát viac než v októbri a bol z toho druhý najsilnejší mesiac roka.',
						'Pomohol aj Black Friday, prvý, ktorý e-shop robil. December ešte neskončil a už má viac než dvojnásobok októbra.',
					),
					// Orders divided by October, read from the shop's own chart. Never publish the counts.
					'caption' => 'Koľkokrát viac objednávok prišlo v porovnaní s októbrom. December je do 21. 12.',
					'months'  => array( 2.8, 3.3, 2.8, 2.5, 1.9, 1.7, 1.4, 1.5, 1.3, 1, 3.1, 2.4 ),
					'marked'  => array( 10 => '', 11 => 'is-up', 12 => 'is-up is-open' ),
					'events'  => array(
						array( 'September', 'Prvé e-maily a vyčistená databáza' ),
						array( 'Október', 'Nový vzhľad e-shopu' ),
						array( 'November', 'Tri kampane na Facebooku a Instagrame, Black Friday' ),
					),
				),
				'start' => array(
					'title' => 'Ako to vyzeralo na začiatku',
					'text'  => array(
						'E-shop beží na platforme Webareal a dlho vyzeral presne tak, ako ho platforma vytvorila. Ružové pozadie, vľavo dlhý zoznam kategórií a bannery, ktoré si navzájom brali pozornosť. Produkty boli dobré, stránka im však nepomáhala.',
						'Mal aj veľkú databázu zákazníčok, no časť adries už nefungovala. Prvé e-maily, ktoré sme do nej poslali, otvoril len každý piaty človek.',
					),
				),
				'chapters' => array(
					array(
						'id'      => 'redizajn',
						'title'   => 'Redizajn e-shopu',
						'text'    => array( 'Sťahovať e-shop na inú platformu by bolo drahé a trvalo by to mesiace. Prerobili sme ho preto tam, kde je. Webareal nedovoľuje vlastné skripty, takže nový vzhľad vznikol cez vlastné štýly, súbory šablóny a dáta produktov.' ),
						'points'  => array(
							'Dlhý zoznam kategórií nahradilo päť kategórií s fotkami.',
							'Hodnotenie z Heureky a informácie o doručení sú hneď pod úvodnou fotkou.',
							'Celé menu je v jednom riadku a na úvode je jedno výrazné tlačidlo.',
						),
						'compare' => array(
							'layout' => 'pair',
							'before' => array( 'src' => 'stylova-before.jpg', 'label' => 'Pôvodný e-shop' ),
							'after'  => array( 'src' => 'stylova-after.jpg', 'label' => 'Po redizajne' ),
						),
					),
					array(
						'id'     => 'emailing',
						'title'  => 'E-mailing',
						'text'   => array(
							'Začali sme upratovaním. Vyradili sme adresy, ktoré nefungovali, a ľudí, ktorí e-maily neotvárali. Otvorenosť odvtedy stúpla z 20 % na 32 %.',
							'Blondínka a brunetka si nekúpia rovnakú farbu, preto dostávajú aj iný e-mail. Kampane posielame vo viacerých verziách, každú s inými produktmi.',
						),
						'points' => array(
							'Uvítací e-mail so zľavou 10 % na prvý nákup.',
							'Pripomienka, keď niekto nechá tovar v košíku.',
							'Sezónne kampane. E-mail na Black Friday otvorilo 58 % ľudí.',
						),
						'stats'  => array(
							array( '70 %', 'objednávok z e-mailov priniesli kampane', 'send' ),
							array( '18 %', 'priniesol uvítací e-mail', 'welcome' ),
							array( '12 %', 'priniesla pripomienka košíka', 'cart' ),
						),
					),
					array(
						'id'      => 'reklamy',
						'title'   => 'Meta reklamy',
						'text'    => array(
							'Podľa merania Meta prišlo v novembri z reklám 56 % všetkých objednávok e-shopu. Najlepšie predávajú obrázky pred a po. Zákazníčka vidí vlasy pred farbením a po ňom a hneď vedľa produkt, ktorý to spravil.',
							'Jedna taká grafika s blond vlasmi priniesla viac ako polovicu všetkých nákupov z reklám. Každé euro v nej sa vrátilo viac ako päťkrát.',
						),
						'points'  => array(
							'Blond a ryšavé odtiene majú samostatné kampane s vlastným cielením.',
							'Keď sa vypredala farba L\'eriny, kampaň prešla na Florex 8.4 a predaje neklesli.',
							'Na Black Week bola zľava 20 %. Zákazníčky v tejto kampani míňali na jeden nákup najviac.',
						),
						'stats'   => array(
							array( '63 %', 'nákupov z reklám priniesli blond odtiene, návratnosť 492 %', 'cart' ),
							array( '27 %', 'priniesli ryšavé odtiene, návratnosť 422 %', 'cart' ),
							array( '10 %', 'priniesol Black Week, návratnosť 396 %', 'cart' ),
						),
						'gallery' => array(
							array( 'src' => 'stylova-ad-blond.jpg', 'alt' => 'Reklama pred a po: zo žltej na ľadovú blond' ),
							array( 'src' => 'stylova-ad-1.jpg', 'alt' => 'Reklama pred a po: z tmavej blond na ryšavú' ),
							array( 'src' => 'stylova-ad-studena.jpg', 'alt' => 'Reklama Dokonalá studená blond' ),
						),
					),
				),
				'quote' => array(),
				'cta'   => 'Máte e-shop, ktorý by mohol predávať viac?',
			),
		);
		// Projects still waiting for approval are added here only in local previews.
		return apply_filters( 'jednotka_case_studies', $projects );
	}

	public static function get( $slug ) {
		$all = self::all();
		return $all[ $slug ] ?? null;
	}

	/** Slug of the project whose name matches a card title, or ''. */
	public static function match( $name ) {
		$name = self::normalize( $name );
		if ( '' === $name ) {
			return '';
		}
		foreach ( self::all() as $slug => $project ) {
			$own = self::normalize( $project['name'] );
			if ( $name === $own || 0 === strpos( $name, $own . ' ' ) || ( 'loft-sport' === $slug && 0 === strpos( $name, 'loft' ) ) ) {
				return $slug;
			}
		}
		return '';
	}

	private static function normalize( $text ) {
		$text = function_exists( 'mb_strtolower' ) ? mb_strtolower( (string) $text, 'UTF-8' ) : strtolower( (string) $text );
		return trim( preg_replace( '/\s+/u', ' ', $text ) );
	}

	/** Public URL of a project page, or '' when the page does not exist yet. */
	public static function url( $slug = '' ) {
		$path = '' === $slug ? self::PARENT : self::PARENT . '/' . $slug;
		$page = get_page_by_path( $path );
		if ( ! $page || 'publish' !== $page->post_status ) {
			return '';
		}
		return get_permalink( $page );
	}

	/**
	 * Home page project cards: one card per client, linked to its case study,
	 * with cards for case studies that are not on the page yet.
	 */
	public static function results_cards( $projects ) {
		$cases = array();
		$others = array();
		$seen = array();
		foreach ( (array) $projects as $project ) {
			$slug = self::match( $project['name'] ?? '' );
			$key = '' !== $slug ? $slug : self::normalize( $project['name'] ?? '' );
			if ( '' === $key || isset( $seen[ $key ] ) ) {
				continue;
			}
			$seen[ $key ] = true;
			if ( '' === $slug ) {
				$others[] = $project;
				continue;
			}
			$cases[ $slug ] = self::card( $project, $slug );
		}
		$ordered = array();
		foreach ( array_keys( self::all() ) as $slug ) {
			$ordered[] = $cases[ $slug ] ?? self::card( array( '_id' => 'case-' . $slug ), $slug );
		}
		$cards = array_merge( $ordered, $others );
		// The left column also holds the heading, so it gets the smaller half.
		foreach ( $cards as $index => $card ) {
			$cards[ $index ]['column'] = 0 === $index % 2 ? 'right' : 'left';
		}
		return $cards;
	}

	private static function card( $project, $slug ) {
		$data = self::get( $slug );
		$image = $project['image']['url'] ?? '';
		if ( '' === $image || false !== strpos( $image, 'projects/placeholder' ) ) {
			$image = self::image( $data['card']['image'] );
		}
		$url = self::url( $slug );
		return array_replace(
			array(
				'media_type' => 'image',
				'alt'        => '',
				'show_badge' => 'yes',
				'icon_type'  => 'none',
				'video'      => array( 'url' => '' ),
				'poster'     => array( 'url' => '' ),
				'icon_image' => array( 'url' => '' ),
				'icon_video' => array( 'url' => '' ),
				'icon_poster' => array( 'url' => '' ),
			),
			$project,
			array(
				'name'        => $data['name'],
				'description' => $data['card']['line'],
				'badge'       => $data['card']['badge'],
				'media_type'  => 'image',
				'image'       => array( 'url' => $image ),
				'link'        => array( 'url' => '' !== $url ? $url : '#', 'is_external' => '', 'nofollow' => '' ),
			)
		);
	}

	/** "Client: result" as the browser and search title of a project page. */
	public static function title_parts( $parts ) {
		$page = is_page() ? get_queried_object() : null;
		if ( $page && $page->post_parent && self::PARENT === get_post_field( 'post_name', $page->post_parent ) ) {
			$project = self::get( $page->post_name );
			if ( $project ) { $parts['title'] = $project['name'] . ': ' . $project['title']; }
		}
		return $parts;
	}

	public static function meta_description() {
		if ( ! function_exists( 'is_page' ) || ! is_page() ) {
			return;
		}
		$page = get_queried_object();
		if ( ! $page || empty( $page->post_name ) ) {
			return;
		}
		$description = '';
		if ( self::PARENT === $page->post_name && 0 === (int) $page->post_parent ) {
			$description = 'Projekty Jednotky: e-shopy, weby, e-mailing, reklamy a logá. Čo sme robili a aké čísla to klientom prinieslo.';
		} elseif ( $page->post_parent && self::PARENT === get_post_field( 'post_name', $page->post_parent ) ) {
			$project = self::get( $page->post_name );
			$description = $project ? $project['intro'] : '';
		}
		if ( '' !== $description ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . "\n";
		}
	}

	/**
	 * Creates the Projekty page and one child page per project, once.
	 * Each page reuses the header and footer saved on the Kariéra page, so menus and links match the site.
	 */
	public static function seed() {
		if ( self::SEED_VERSION === get_option( self::SEED_OPTION ) || ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		if ( get_transient( 'jednotka_case_studies_seeding' ) ) {
			return;
		}
		set_transient( 'jednotka_case_studies_seeding', 1, MINUTE_IN_SECONDS );

		list( $header, $footer ) = self::chrome();
		$parent = get_page_by_path( self::PARENT );
		// With a single project the list stays a draft; the project page works under it all the same.
		$status = count( self::all() ) > 1 ? 'publish' : 'draft';
		$parent_id = $parent ? (int) $parent->ID : self::create_page( 'Projekty', self::PARENT, 0, $header, $footer, array( 'mode' => 'list' ), 0, $status );
		if ( $parent && 'publish' === $status && 'draft' === $parent->post_status ) {
			wp_update_post( array( 'ID' => $parent_id, 'post_status' => 'publish' ) );
		}
		$ok = $parent_id > 0;
		if ( $ok ) {
			$order = 0;
			foreach ( self::all() as $slug => $project ) {
				$order++;
				if ( get_page_by_path( self::PARENT . '/' . $slug ) ) {
					continue;
				}
				$ok = self::create_page( $project['name'], $slug, $parent_id, $header, $footer, array( 'mode' => 'project', 'project' => $slug ), $order ) > 0 && $ok;
			}
		}
		if ( $ok ) {
			update_option( self::SEED_OPTION, self::SEED_VERSION, false );
		}
		delete_transient( 'jednotka_case_studies_seeding' );
	}

	/** Header and footer top-level elements from an existing page, or plain widgets. */
	public static function chrome() {
		$header = null;
		$footer = null;
		foreach ( array( 'kariera', 'kontakt', 'blog' ) as $path ) {
			$page = get_page_by_path( $path );
			if ( ! $page ) {
				continue;
			}
			$data = json_decode( (string) get_post_meta( $page->ID, '_elementor_data', true ), true );
			if ( ! is_array( $data ) ) {
				continue;
			}
			foreach ( $data as $element ) {
				if ( ! $header && self::contains_widget( $element, 'jednotka-header' ) ) {
					$header = $element;
				}
				if ( ! $footer && self::contains_widget( $element, 'jednotka-footer' ) ) {
					$footer = $element;
				}
			}
			if ( $header && $footer ) {
				break;
			}
		}
		return array(
			$header ? $header : self::container( self::widget( 'jednotka-header', array() ) ),
			$footer ? $footer : self::container( self::widget( 'jednotka-footer', array() ) ),
		);
	}

	private static function contains_widget( $element, $type ) {
		if ( ! is_array( $element ) ) {
			return false;
		}
		if ( 'widget' === ( $element['elType'] ?? '' ) && $type === ( $element['widgetType'] ?? '' ) ) {
			return true;
		}
		foreach ( (array) ( $element['elements'] ?? array() ) as $child ) {
			if ( self::contains_widget( $child, $type ) ) {
				return true;
			}
		}
		return false;
	}

	private static function element_id() {
		return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
	}

	private static function widget( $type, $settings ) {
		return array( 'id' => self::element_id(), 'elType' => 'widget', 'settings' => (object) $settings, 'elements' => array(), 'widgetType' => $type );
	}

	private static function container( $widget ) {
		return array( 'id' => self::element_id(), 'elType' => 'container', 'settings' => (object) array( 'content_width' => 'full' ), 'elements' => array( $widget ), 'isInner' => false );
	}

	private static function create_page( $title, $slug, $parent_id, $header, $footer, $settings, $order = 0, $status = 'publish' ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => $status,
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_parent' => $parent_id,
				'menu_order'  => $order,
			),
			true
		);
		if ( is_wp_error( $id ) || ! $id ) {
			return 0;
		}
		$data = array( $header, self::container( self::widget( 'jednotka-case-study', $settings ) ), $footer );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
		}
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		return (int) $id;
	}
}
