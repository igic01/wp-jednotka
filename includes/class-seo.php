<?php
/** Titles, descriptions, sharing previews and structured data for the site's own pages. */
namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Seo {
	const BRAND = 'Jednotka Creative';
	const DEMO_PAGE = 'ukazkova-stranka';

	public static function init() {
		// Elementor's canvas template prints a second <title> when the theme does not declare support.
		add_action( 'after_setup_theme', array( __CLASS__, 'title_support' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'title' ) );
		add_action( 'wp_head', array( __CLASS__, 'head' ), 1 );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( __CLASS__, 'sitemap' ), 10, 2 );
		add_filter( 'elementor/widget/render_content', array( __CLASS__, 'contact_heading' ), 10, 2 );
	}

	public static function title_support() {
		add_theme_support( 'title-tag' );
	}

	/** Title and description by page slug; the front page uses ''. */
	public static function pages() {
		return array(
			''                         => array( 'Weby, e-shopy, e-maily a reklamy | ' . self::BRAND, 'Weby, e-shopy, e-mailing, reklamy aj grafika od jedného tímu. Pozrieme sa, čo vám dnes prináša zákazníkov, a podľa toho navrhneme, kde začať.' ),
			'o-nas'                    => array( 'O nás | ' . self::BRAND, 'Sme menší tím a každý projekt poznáme zblízka. Pozrite si, kto má u nás čo na starosti a podľa akých zásad pracujeme s klientmi.' ),
			'sluzby'                   => array( 'Služby: weby, e-shopy, e-mailing a reklamy | ' . self::BRAND, 'Tvoríme weby a e-shopy, píšeme e-maily, spravujeme reklamy na Googli a Mete a robíme grafiku aj branding. Pozrite si, ako prebieha spolupráca.' ),
			'kariera'                  => array( 'Kariéra | ' . self::BRAND, 'Pracujeme na diaľku a čas si plánujeme sami. Pozrite si otvorené pozície v Jednotke a pošlite nám pár viet o sebe.' ),
			'blog'                     => array( 'Blog | ' . self::BRAND, 'Články o weboch, e-shopoch, e-mailingu a reklame od tímu Jednotka Creative.' ),
			'kontakt'                  => array( 'Kontakt | ' . self::BRAND, 'Napíšte nám, s čím potrebujete pomôcť, alebo zavolajte na +421 915 435 770. Ozveme sa do 24 hodín a prvá konzultácia je zadarmo.' ),
			'ochrana-osobnych-udajov' => array( 'Ochrana osobných údajov | ' . self::BRAND, 'Aké osobné údaje zbierame cez web jednotka.studio, prečo ich potrebujeme, ako dlho ich uchovávame a aké máte práva.' ),
		);
	}

	private static function current() {
		if ( is_front_page() ) {
			return self::pages()[''];
		}
		$page = is_page() ? get_queried_object() : null;
		return $page && 0 === (int) $page->post_parent ? ( self::pages()[ $page->post_name ] ?? null ) : null;
	}

	public static function title( $title ) {
		$page = self::current();
		return $page ? $page[0] : $title;
	}

	public static function head() {
		if ( is_404() || is_search() ) {
			return;
		}
		$page = self::current();
		$url = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' );
		$tags = array(
			'og:locale'       => 'sk_SK',
			'og:site_name'    => self::BRAND,
			'og:type'         => is_single() ? 'article' : 'website',
			'og:title'        => wp_get_document_title(),
			'og:description'  => $page ? $page[1] : '',
			'og:url'          => $url,
			'og:image'        => JEDNOTKA_ELEMENTOR_URL . 'assets/images/seo/og-jednotka.jpg',
			'og:image:width'  => '1200',
			'og:image:height' => '630',
			'og:image:alt'    => 'Marketing na Jednotku',
		);
		if ( $page ) {
			echo '<meta name="description" content="' . esc_attr( $page[1] ) . '" />' . "\n";
		}
		foreach ( $tags as $name => $value ) {
			if ( '' !== (string) $value ) {
				echo '<meta property="' . esc_attr( $name ) . '" content="' . esc_attr( $value ) . '" />' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
		if ( is_front_page() ) {
			echo '<script type="application/ld+json">' . wp_json_encode( self::schema(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
		}
	}

	/** Ratings are left out on purpose: Google does not show stars for reviews a business marks up about itself. */
	public static function schema() {
		$home = home_url( '/' );
		return array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array(
					'@type'      => 'ProfessionalService',
					'@id'        => $home . '#firma',
					'name'       => self::BRAND,
					'legalName'  => Company::NAME,
					'url'        => $home,
					'logo'       => JEDNOTKA_ELEMENTOR_URL . 'assets/images/jednotka-logo.svg',
					'image'      => JEDNOTKA_ELEMENTOR_URL . 'assets/images/seo/og-jednotka.jpg',
					'email'      => Company::EMAIL,
					'telephone'  => Company::PHONE,
					'identifier' => array( '@type' => 'PropertyValue', 'name' => 'IČO', 'value' => str_replace( ' ', '', Company::ICO ) ),
					'address'    => array( '@type' => 'PostalAddress', 'streetAddress' => Company::STREET, 'postalCode' => Company::ZIP, 'addressLocality' => Company::CITY, 'addressCountry' => 'SK' ),
					'areaServed' => array( '@type' => 'Country', 'name' => 'Slovensko' ),
					'sameAs'     => Company::PROFILES,
				),
				array( '@type' => 'WebSite', '@id' => $home . '#web', 'url' => $home, 'name' => self::BRAND, 'inLanguage' => 'sk-SK', 'publisher' => array( '@id' => $home . '#firma' ) ),
			),
		);
	}

	public static function robots( $robots ) {
		if ( is_page( self::DEMO_PAGE ) || is_single( Blog_Visibility::DEMO_POSTS ) || ( is_page( 'blog' ) && ! Blog_Visibility::ready() ) ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}

	public static function sitemap( $args, $post_type ) {
		$slugs = array( 'post' => Blog_Visibility::DEMO_POSTS, 'page' => array( self::DEMO_PAGE ) );
		if ( ! Blog_Visibility::ready() ) {
			$slugs['page'][] = 'blog';
		}
		foreach ( $slugs[ $post_type ] ?? array() as $slug ) {
			$post = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $post ) {
				$args['post__not_in'][] = $post->ID;
			}
		}
		return $args;
	}

	/** The contact block is pasted HTML with an h2, and the page has no other main heading. */
	public static function contact_heading( $content, $widget ) {
		if ( 'html' !== $widget->get_name() || false === strpos( $content, 'id="jdn-contact-title"' ) ) {
			return $content;
		}
		$content = preg_replace( '#<h2(\s+id="jdn-contact-title"[^>]*)>(.*?)</h2>#s', '<h1$1>$2</h1>', $content );
		return str_replace( '.jdn-contact__intro h2', '.jdn-contact__intro h1', $content );
	}
}
