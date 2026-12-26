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
	const SEED_VERSION = '2';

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
			'progym' => array(
				'name'  => 'Progym',
				'site'  => array( 'url' => 'https://progymorava.sk/', 'label' => 'progymorava.sk' ),
				'tags'  => array( 'Redizajn webu', 'Nové logo', 'E-mailing', 'Push notifikácie' ),
				'card'  => array( 'badge' => 'Web, logo, e-maily', 'line' => 'Newsletter, ktorý otvorí takmer každý tretí človek', 'image' => 'https://jednotka.studio/wp-content/uploads/2026/10/MacBook_Mockup_3-1-scaled-1.webp' ),
				'title' => 'Newsletter, ktorý otvorí takmer každý tretí človek',
				'intro' => 'Progym je fitko v Zákamennom na Orave, otvorené 24 hodín denne. Okrem posilňovne má osobných trénerov, fyzioterapiu a výživové poradenstvo a organizuje podujatia. Prerobili sme mu web aj logo a od marca 2026 mu píšeme newsletter.',
				'cover' => array( 'src' => 'https://jednotka.studio/wp-content/uploads/2026/10/MacBook_Mockup_3-1-scaled-1.webp', 'alt' => 'Nový web Progym na notebooku' ),
				'stats' => array(
					array( '31 %', 'ľudí v priemere otvorí newsletter', 'mail-open' ),
					array( '57,8 %', 'otvorilo najlepší newsletter', 'trophy' ),
					array( '0,3 %', 'sa po jednom e-maile odhlási', 'leave' ),
					array( '99,4 %', 'e-mailov sa doručí', 'check' ),
				),
				'start' => array(
					'title' => 'Ako to vyzeralo na začiatku',
					'text'  => array(
						'Fitko rástlo rýchlejšie ako jeho web. Pribúdali tréneri, služby aj podujatia a v auguste 2026 sa Progym presťahoval do nových priestorov.',
						'Starý web to nestíhal. Na úvode sa striedali tri fotky s heslami ako „Zmeň svoj život“. Kto chcel zistiť, koľko stojí vstup alebo čo sa vo fitku chystá, musel to hľadať v podstránkach.',
					),
				),
				'chapters' => array(
					array(
						'id'      => 'redizajn',
						'title'   => 'Redizajn webu',
						'text'    => array( 'Nový web beží na WordPresse s vlastnou šablónou. Texty, ceny aj podujatia si fitko mení samo v administrácii, bez nás.' ),
						'points'  => array(
							'Cenník permanentiek je na jednej stránke aj s odpoveďami na časté otázky.',
							'Osobní tréneri, fyzioterapia a výživové poradenstvo majú vlastné stránky.',
							'Najbližšie veľké podujatie je hneď na úvode, ostatné sú v sekcii Organizujeme.',
							'Pri prenájme miestností kalkulačka sama spočíta cenu aj zľavy.',
							'Okno na webe pošle návštevníka stiahnuť si aplikáciu ProGym Orava.',
						),
						'compare' => array(
							'before' => array( 'src' => 'progym-before.jpg', 'label' => 'Pôvodný web' ),
							'after'  => array( 'src' => 'progym-after.jpg', 'label' => 'Nový web' ),
						),
					),
					array(
						'id'      => 'logo',
						'title'   => 'Nové logo',
						'text'    => array( 'Pôvodné logo bol len nápis. Do nového sme pridali symbol: písmeno P, z ktorého vychádza šípka hore. Fialovú so zelenou a heslo Become better sme nechali, ľudia ich z fitka poznajú.' ),
						'gallery' => array(
							array( 'src' => 'progym-logo-old.png', 'alt' => 'Pôvodné logo Progym', 'caption' => 'Pôvodné logo' ),
							array( 'src' => 'progym-logo-new.png', 'alt' => 'Nové logo Progym so symbolom', 'caption' => 'Nové logo' ),
						),
					),
					array(
						'id'     => 'emailing',
						'title'  => 'E-mailing a push notifikácie',
						'text'   => array( 'Od marca 2026 sme poslali 47 newsletterov členom aj bývalým členom. Píšeme o novinkách, podujatiach, výžive a tréningu. Keď sa fitko v auguste sťahovalo, ľudia sa to dozvedeli z e-mailu. Novinky chodia aj ako push notifikácie v aplikácii ProGym Orava.' ),
						'points' => array(
							'E-maily chodia z vlastnej domény fitka, aby nekončili v spame.',
							'Skúšame, čo ľudia otvoria radšej. Napríklad či e-mail od „ProGym“, alebo od „Adam z ProGym“.',
							'Pred spustením boxu a Muay Thai sme záujem zisťovali dotazníkom. Kto ho vyplnil, dostal pozvánku na ukážkovú hodinu.',
							'Kto prestal chodiť, dostal e-mail so zľavou 25 % na návrat.',
							'Pripomienku workshopu Feldenkraisovej metódy otvorilo 43 % ľudí.',
						),
						'gallery' => array(
							array( 'src' => 'progym-email.jpg', 'alt' => 'Banner Chceš Muay Thai a K-1 v ProGyme?', 'wide' => true ),
						),
						'after'  => 'Otvorenosť je len približné číslo, niektoré e-mailové aplikácie ju nadsadzujú. Preto sledujeme aj odhlásenia. Po jednom e-maile sa odhlási 0,3 % ľudí, takže newsletter ich neotravuje.',
					),
				),
				'quote' => array(
					'text'   => 'Fantastická spolupráca – promptná komunikácia, rýchle a kvalitné riešenie a hlavne s prínosom objektívnych výsledkov. Odporúčam.',
					'author' => 'Patrik B.',
					'role'   => 'Progym',
				),
				'cta'   => 'Chcete byť so zákazníkmi v kontakte, aj keď práve nie sú u vás?',
			),
			'v-mall' => array(
				'name'  => 'V-mall',
				'site'  => array( 'url' => 'https://www.v-mall.sk/', 'label' => 'v-mall.sk' ),
				'tags'  => array( 'Redizajn e-shopu' ),
				'card'  => array( 'badge' => 'Stránka produktu', 'line' => 'O 37 % viac ľudí pridá tovar do košíka', 'image' => 'vmall-card.jpg' ),
				'title' => 'O 37 % viac ľudí pridá tovar do košíka',
				'intro' => 'V-mall je predajňa náradia v Stupave a autorizovaný distribútor náradia Milwaukee. Cez e-shop predáva aj ručné náradie, dielenské vybavenie a chémiu. Prerobili sme mu stránku produktu, teda miesto, kde sa človek rozhoduje, či nakúpi.',
				'cover' => array( 'src' => 'vmall-cover.jpg', 'alt' => 'Nová stránka produktu na e-shope V-mall' ),
				'stats' => array(
					array( '+37 %', 'viac návštevníkov pridá tovar do košíka', 'cart' ),
					array( '+32 %', 'vyšší konverzný pomer celého e-shopu', 'growth' ),
					array( '3×', 'viac objednávok pri 2,4× vyššej návštevnosti', 'growth' ),
					array( '30 %', 'ľudí dokončí nákup z košíka, rovnako ako predtým', 'check' ),
				),
				'start' => array(
					'title' => 'Ako to vyzeralo na začiatku',
					'text'  => array(
						'E-shop beží na Shoptete a stránka produktu vyzerala tak, ako ju dodala šablóna. Tlačidlo Pridať do košíka bolo malé. O doprave sa človek dozvedel až pod fotkami, zo štyroch ikoniek. Pod názvom produktu svietilo „Neohodnotené“, hoci predajňa má na Googli 5 hviezdičiek.',
						'Pri mnohých produktoch bola v popise len veta „Popis produktu nie je dostupný“. Kto kupuje náradie, chce pred kúpou vedieť, čo dostane a kedy mu to príde.',
					),
				),
				'chapters' => array(
					array(
						'id'      => 'redizajn',
						'title'   => 'Nová stránka produktu',
						'text'    => array( 'Všetko, čo človek potrebuje pred kúpou, sme dali k tlačidlu. Cenu, sklad, doručenie aj dopravu vidí naraz a nemusí nikam rolovať.' ),
						'points'  => array(
							'Cena, sklad, doručenie a tlačidlo Pridať do košíka sú v jednom rámčeku.',
							'Pri zľave stránka napíše, koľko eur človek ušetrí. Keď zostávajú posledné kusy, napíše aj to.',
							'Lišta pod tlačidlom ukazuje, koľko chýba do dopravy zdarma.',
							'Hneď pod ňou je osobný odber v Stupave zadarmo, cena kuriéra a 14 dní na vrátenie.',
							'Namiesto „Neohodnotené“ sú pod produktom recenzie predajne z Googlu.',
						),
						'after'   => 'Keď produkt nemá popis, namiesto prázdnej vety sa ukážu jeho hlavné vlastnosti.',
						'compare' => array(
							'layout' => 'pair',
							'before' => array( 'src' => 'vmall-before.jpg', 'label' => 'Pôvodná stránka produktu' ),
							'after'  => array( 'src' => 'vmall-after.jpg', 'label' => 'Nová stránka produktu' ),
						),
						'gallery' => array(
							array( 'src' => 'vmall-mobile-before.jpg', 'alt' => 'Pôvodná stránka produktu V-mall na mobile', 'caption' => 'Pôvodná stránka na mobile' ),
							array( 'src' => 'vmall-mobile-after.jpg', 'alt' => 'Nová stránka produktu V-mall na mobile', 'caption' => 'Nová stránka na mobile' ),
						),
					),
					array(
						'id'    => 'vysledky',
						'title' => 'Čo ukázali čísla',
						'text'  => array(
							'V Google Analytics sme porovnali dve rovnako dlhé obdobia. Od 10. 5. do 31. 8. 2026 mal e-shop starú stránku produktu, od 1. 9. do 21. 12. 2026 novú.',
							'Do košíka teraz pridá tovar 6,7 % návštevníkov, predtým to bolo 4,9 %. Z košíka potom nákup dokončí asi 30 % z nich, rovnako ako predtým. Nová stránka teda neláka do košíka zvedavcov, ktorí nakoniec odídu. Konverzný pomer celého e-shopu stúpol z 1,55 % na 2,04 %.',
							'Pomohli aj iné veci. V druhom období bol Black Friday a predvianočné nakupovanie. Reklama sa navyše presunula z Google Ads na Facebook a Instagram a na web prišlo 2,4-krát viac ľudí. Ľudia z Facebooku pritom zvyčajne nakupujú menej ako tí, ktorí náradie práve hľadajú v Googli. Konverzný pomer napriek tomu stúpol.',
						),
					),
				),
				'quote' => array(),
				'cta'   => 'Prezerajú si ľudia vaše produkty, ale nekupujú?',
			),
			'loft-sport' => array(
				'name'  => 'LOFT Sport',
				'site'  => array(),
				'tags'  => array( 'Logo', 'Vizuálna identita', 'Reklamy' ),
				'card'  => array( 'badge' => 'Logo a reklamy', 'line' => 'Logo, ktoré už nosia na tričkách', 'image' => 'loft-card.jpg' ),
				'title' => 'Logo, ktoré už nosia na tričkách',
				'intro' => 'LOFT Sport je fitness a športové centrum s detským kútikom. Navrhli sme mu logo a vizuálnu identitu a potom aj reklamy na sociálne siete.',
				'cover' => array( 'src' => 'loft-cover.jpg', 'alt' => 'Logo LOFT Sport v priestore posilňovne' ),
				'stats' => array(),
				'start' => array(
					'title' => 'Zadanie',
					'text'  => array( 'Centrum potrebovalo značku, ktorá bude dobre vyzerať na tričku, na Instagrame aj na stene posilňovne. A ktorá obstojí, aj keď z nej zostane len malý štvorček na profilovej fotke.' ),
				),
				'chapters' => array(
					array(
						'id'      => 'logo',
						'title'   => 'Logo a symbol',
						'text'    => array( 'Základom je hrubé šikmé písmo, ktoré vyzerá, akoby bežalo. V písmene O je šípka smerom hore a dopredu. Tam chce ísť každý, kto chodí cvičiť.' ),
						'points'  => array(
							'Samostatný symbol so šípkou na malé plochy: profilovú fotku, nálepku, výšivku.',
							'Štyri farby, čierna, tmavomodrá, mätová a ružová, a k nim farebný prechod na pozadia.',
							'Verzia s nápisom LOFT Sport a obrysová verzia na jednofarebnú tlač.',
							'Logo sme ukázali na tričku, nálepke aj v priestore centra, aby si ho klient vedel predstaviť skôr, než ho dal vyrobiť.',
						),
						'after'   => 'Klient dostal všetky verzie v SVG aj PNG. Logo dnes nosí na firemnom oblečení.',
						'gallery' => array(
							array( 'src' => 'loft-logo.jpg', 'alt' => 'Logo LOFT na tmavom pozadí', 'wide' => true ),
							array( 'src' => 'loft-tshirt.jpg', 'alt' => 'Logo LOFT na čiernom tričku' ),
							array( 'src' => 'loft-sticker.jpg', 'alt' => 'Nálepka so symbolom LOFT' ),
							array( 'src' => 'loft-colors.jpg', 'alt' => 'Symbol LOFT v štyroch farbách', 'wide' => true ),
						),
					),
					array(
						'id'      => 'reklamy',
						'title'   => 'Reklamy',
						'text'    => array( 'Kto má malé deti, často necvičí, lebo ich nemá kde nechať. V LOFTe je detský kútik hneď vedľa, a na tom sme postavili reklamy: vy cvičíte, vaše dieťa sa hrá.' ),
						'points'  => array(
							'Samostatná séria pozýva na detské oslavy, ktoré sa v LOFTe dajú usporiadať.',
							'Každá grafika je v troch formátoch: banner, štvorec a stories.',
						),
						'gallery' => array(
							array( 'src' => 'loft-ad-1.jpg', 'alt' => 'Reklama Tréning, kde sa budete cítiť skvelo' ),
							array( 'src' => 'loft-ad-2.jpg', 'alt' => 'Reklama Vy cvičíte, vaše dieťa sa hrá' ),
						),
					),
				),
				'quote' => array(
					'text'   => 'Cením osobný prístup, záujem a veľmi ústretovú komunikáciu, logo mi dodali vo viacerých verziách a už teraz sa nachádza na firemnom oblečení. Som veľmi spokojný s výsledkom, ďakujem.',
					'author' => 'Roman Buckulčík',
					'role'   => 'LOFT Sport',
				),
				'cta'   => 'Potrebujete logo, ktoré obstojí na tričku aj na Instagrame?',
			),
		);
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
