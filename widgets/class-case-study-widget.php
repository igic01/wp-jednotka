<?php
/** One case study page, or the list of all of them. Texts and numbers live in includes/class-case-studies.php. */
namespace Jednotka\Elementor\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Jednotka\Elementor\Case_Studies;
use Jednotka\Elementor\Google_Rating;
defined( 'ABSPATH' ) || exit;

class Case_Study_Widget extends Widget_Base {
	public function get_name() { return 'jednotka-case-study'; }
	public function get_title() { return esc_html__( 'Jednotka Case Study', 'jednotka-elementor' ); }
	public function get_icon() { return 'eicon-document-file'; }
	public function get_categories() { return array( 'jednotka' ); }
	public function get_style_depends() { return array( 'jednotka-case-study' ); }
	public function get_script_depends() { return array( 'jednotka-case-study' ); }

	protected function register_controls() {
		$options = array();
		foreach ( Case_Studies::all() as $slug => $project ) {
			$options[ $slug ] = $project['name'];
		}
		$this->start_controls_section( 'content', array( 'label' => 'Case study' ) );
		$this->add_control( 'mode', array( 'label' => 'Show', 'type' => Controls_Manager::SELECT, 'default' => 'project', 'options' => array( 'project' => 'One project', 'list' => 'All projects' ) ) );
		$this->add_control( 'project', array( 'label' => 'Project', 'type' => Controls_Manager::SELECT, 'default' => (string) key( $options ), 'options' => $options, 'condition' => array( 'mode' => 'project' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'list' === $s['mode'] ) {
			$this->render_list();
			return;
		}
		$project = Case_Studies::get( $s['project'] );
		if ( $project ) {
			$this->render_project( $s['project'], $project );
		}
	}

	private function image( $image, $class = '', $lazy = true ) {
		printf( '<img%s src="%s" alt="%s" decoding="async"%s />', $class ? ' class="' . esc_attr( $class ) . '"' : '', esc_url( Case_Studies::image( $image['src'] ) ), esc_attr( $image['alt'] ?? '' ), $lazy ? ' loading="lazy"' : '' );
	}

	/** The same icons as the service badges in the home hero. */
	private function tag_icon( $tag ) {
		$icons = array( 'e-shop' => 'services-eshop.svg', 'web' => 'web.png', 'mail' => 'email.png', 'log' => 'grafika.png', 'identita' => 'grafika.png' );
		foreach ( $icons as $word => $icon ) {
			if ( false !== stripos( $tag, $word ) ) { return $icon; }
		}
		return 'ppc.png'; // Ads and push notifications.
	}

	/** Line icons for the number tiles, drawn on a 24 × 24 grid. */
	const STAT_ICONS = array(
		'growth'    => '<path d="m3 17 6-6 4 4 8-8" /><path d="M15 7h6v6" />',
		'trophy'    => '<path d="M7 4h10v6a5 5 0 0 1-10 0Z" /><path d="M7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3M12 15v5M8 20h8" />',
		'mail-open' => '<path d="M3 10v9a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1v-9l-9-6Z" /><path d="m3 10 9 6 9-6" />',
		'auto'      => '<path d="M13 2 4 14h7l-1 8 9-12h-7Z" />',
		'send'      => '<path d="M21 3 10 14M21 3l-7 18-4-7-7-4Z" />',
		'welcome'   => '<circle cx="12" cy="12" r="9" /><path d="M8 14a4.5 4.5 0 0 0 8 0M9 9h.01M15 9h.01" />',
		'cart'      => '<path d="M2 3h3l2.6 12h10.8L21 7H6" /><circle cx="9" cy="20" r="1.2" /><circle cx="17" cy="20" r="1.2" />',
		'check'     => '<circle cx="12" cy="12" r="9" /><path d="m8 12 3 3 5-6" />',
		'leave'     => '<circle cx="9" cy="8" r="4" /><path d="M2 21a7 7 0 0 1 14 0M16 11h6" />',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5Z" /><path d="m3 13 9 5 9-5" />',
		'palette'   => '<path d="M12 3a9 9 0 0 0 0 18c1.500 0 2-1 1.500-2.200-.6-1.500.3-2.800 2-2.800H18a3 3 0 0 0 3-3c0-5.500-4-10-9-10Z" /><path d="M7.500 12h.01M9.500 8h.01M14.500 8h.01" />',
		'arrow'     => '<path d="M6 18 18 6M8 6h10v10" />',
	);

	/** Escaped text without lines ending in "v" or "s" and without a break inside "e-mail". */
	private function text( $text ) {
		$text = preg_replace( '/(?<![^\s])([vszkoauiVSZKOAUI]) /u', "$1\u{00A0}", $text );
		return esc_html( preg_replace( '/\b([Ee])-(?=mail|shop)/u', "$1-\u{2060}", $text ) );
	}

	private function stats( $stats, $class ) {
		if ( ! $stats ) { return; }
		echo '<dl class="' . esc_attr( $class ) . '">';
		foreach ( $stats as $stat ) {
			echo '<div><dt>' . $this->text( $stat[1] ) . '</dt><dd><svg viewBox="0 0 24 24" aria-hidden="true">' . ( self::STAT_ICONS[ $stat[2] ?? '' ] ?? '' ) . '</svg>' . esc_html( $stat[0] ) . '</dd></div>';
		}
		echo '</dl>';
	}

	private function paragraphs( $texts ) {
		foreach ( $texts as $text ) {
			echo '<p>' . $this->text( $text ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in text().
		}
	}

	private function cards( $projects, $level ) {
		?>
		<div class="jn-case__cards">
			<?php foreach ( $projects as $slug => $project ) : $url = Case_Studies::url( $slug ); $tag = $url ? 'a' : 'div'; ?>
				<<?php echo $tag; ?> class="jn-case__card"<?php if ( $url ) : ?> href="<?php echo esc_url( $url ); ?>"<?php endif; ?>>
					<figure><?php $this->image( array( 'src' => $project['card']['image'] ) ); ?></figure>
					<<?php echo $level; ?>><?php echo esc_html( $project['name'] ); ?></<?php echo $level; ?>>
					<p><?php echo esc_html( $project['card']['line'] ); ?></p>
					<ul class="jn-case__card-tags"><?php foreach ( $project['tags'] as $service ) : ?><li><?php echo esc_html( $service ); ?></li><?php endforeach; ?></ul>
				</<?php echo $tag; ?>>
			<?php endforeach; ?>
		</div>
		<?php
	}

	private function cta( $title ) {
		?>
		<div class="jn-case__cta">
			<h2><?php echo esc_html( $title ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Napíšte nám <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7" /><path d="M8 7h9v9" /></svg></a>
		</div>
		<?php
	}

	private function render_list() {
		?>
		<div class="jn-case">
			<header class="jn-case__hero">
				<h1>Projekty</h1>
				<p class="jn-case__intro">Weby, logá, e-maily a reklamy. Pri každom projekte nájdete aj to, čo klientovi priniesol.</p>
			</header>
			<?php $this->cards( Case_Studies::all(), 'h2' ); $this->cta( 'Chcete byť ďalší?' ); ?>
		</div>
		<?php
	}

	private function render_project( $slug, $project ) {
		$others = Case_Studies::all();
		unset( $others[ $slug ] );
		?>
		<article class="jn-case">
			<header class="jn-case__hero">
				<h1><?php echo esc_html( $project['title'] ); ?></h1>
				<div class="jn-case__lead">
					<p class="jn-case__intro"><?php echo $this->text( $project['intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in text(). ?></p>
					<div>
						<ul class="jn-case__tags"><?php foreach ( $project['tags'] as $tag ) : ?><li><img src="<?php echo esc_url( JEDNOTKA_ELEMENTOR_URL . 'assets/images/hero/' . $this->tag_icon( $tag ) ); ?>" alt="" /><?php echo esc_html( $tag ); ?></li><?php endforeach; ?></ul>
						<?php if ( ! empty( $project['site']['url'] ) ) : ?><a class="jn-case__site" href="<?php echo esc_url( $project['site']['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Pozrieť web ' . $project['site']['label'] ); ?>">Pozrieť web <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7" /><path d="M8 7h9v9" /></svg></a><?php endif; ?>
					</div>
				</div>
			</header>
			<figure class="jn-case__cover"><?php $this->image( $project['cover'], '', false ); ?></figure>
			<?php $this->stats( $project['stats'], 'jn-case__stats' ); ?>
			<?php if ( ! empty( $project['results'] ) ) { $this->render_results( $project['results'] ); } ?>
			<section class="jn-case__row">
				<h2><?php echo esc_html( $project['start']['title'] ); ?></h2>
				<div class="jn-case__text"><?php $this->paragraphs( $project['start']['text'] ); ?></div>
			</section>
			<?php foreach ( $project['chapters'] as $chapter ) { $this->render_chapter( $chapter ); } ?>
			<?php if ( ! empty( $project['quote'] ) ) : ?>
				<section class="jn-case__review" aria-label="Recenzia klienta"><?php echo Google_Rating::review_card( $project['quote'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in review_card(). ?></section>
			<?php endif; ?>
			<?php $this->cta( $project['cta'] ); ?>
			<?php if ( $others ) : ?>
				<section class="jn-case__more">
					<h2>Ďalšie projekty</h2>
					<?php $this->cards( $others, 'h3' ); ?>
				</section>
			<?php endif; ?>
		</article>
		<?php
	}

	/** Orders by month as columns, relative to one month so the real counts stay private. */
	private function render_results( $results ) {
		$names = array( 'jan', 'feb', 'mar', 'apr', 'máj', 'jún', 'júl', 'aug', 'sep', 'okt', 'nov', 'dec' );
		$max = max( $results['months'] );
		?>
		<section class="jn-case__chapter" id="vysledky">
			<div class="jn-case__row">
				<h2><?php echo esc_html( $results['title'] ); ?></h2>
				<div class="jn-case__text"><?php $this->paragraphs( $results['text'] ); ?></div>
			</div>
			<figure class="jn-case__chart">
				<figcaption><?php echo esc_html( $results['caption'] ); ?></figcaption>
				<ol class="jn-case__months">
					<?php foreach ( $results['months'] as $index => $value ) : $marked = isset( $results['marked'][ $index + 1 ] ); ?>
						<li class="<?php echo esc_attr( $marked ? trim( 'is-marked ' . $results['marked'][ $index + 1 ] ) : '' ); ?>" style="--h:<?php echo esc_attr( round( $value / $max * 100, 1 ) ); ?>%">
							<span class="jn-case__month"><?php echo esc_html( $names[ $index ] ); ?></span>
							<span class="jn-case__column"><b><?php echo esc_html( str_replace( '.', ',', (string) $value ) ); ?>×</b></span>
						</li>
					<?php endforeach; ?>
				</ol>
				<ul class="jn-case__events"><?php foreach ( $results['events'] as $event ) : ?><li><strong><?php echo esc_html( $event[0] ); ?></strong> <?php echo esc_html( $event[1] ); ?></li><?php endforeach; ?></ul>
			</figure>
		</section>
		<?php
	}

	private function render_chapter( $chapter ) {
		?>
		<section class="jn-case__chapter" id="<?php echo esc_attr( $chapter['id'] ); ?>">
			<div class="jn-case__row">
				<h2><?php echo esc_html( $chapter['title'] ); ?></h2>
				<div class="jn-case__text">
					<?php $this->paragraphs( $chapter['text'] ); ?>
					<?php if ( ! empty( $chapter['points'] ) ) : ?><ul><?php foreach ( $chapter['points'] as $point ) : ?><li><?php echo $this->text( $point ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped in text(). ?></li><?php endforeach; ?></ul><?php endif; ?>
					<?php if ( ! empty( $chapter['after'] ) ) { $this->paragraphs( array( $chapter['after'] ) ); } ?>
				</div>
			</div>
			<?php if ( ! empty( $chapter['compare'] ) ) : $before = $chapter['compare']['before']; $after = $chapter['compare']['after']; ?>
				<?php if ( 'pair' === ( $chapter['compare']['layout'] ?? '' ) ) : ?>
				<div class="jn-case__pair">
					<?php foreach ( array( $before, $after ) as $image ) : ?><figure><figcaption><?php echo esc_html( $image['label'] ); ?></figcaption><?php $this->image( array( 'src' => $image['src'], 'alt' => $image['label'] ) ); ?></figure><?php endforeach; ?>
				</div>
				<?php else : ?>
				<div class="jn-case__compare" data-compare>
					<?php $this->image( array( 'src' => $after['src'], 'alt' => $after['label'] ) ); ?>
					<?php $this->image( array( 'src' => $before['src'], 'alt' => $before['label'] ), 'jn-case__before' ); ?>
					<span class="jn-case__label jn-case__label--before" aria-hidden="true"><?php echo esc_html( $before['label'] ); ?></span>
					<span class="jn-case__label jn-case__label--after" aria-hidden="true"><?php echo esc_html( $after['label'] ); ?></span>
					<span class="jn-case__handle" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m9 6-6 6 6 6M15 6l6 6-6 6" /></svg></span>
					<input type="range" min="0" max="100" value="50" aria-label="Porovnať pred a po" />
				</div>
				<?php endif; ?>
			<?php endif; ?>
			<?php $this->stats( $chapter['stats'] ?? array(), 'jn-case__stats' ); ?>
			<?php if ( ! empty( $chapter['gallery'] ) ) : ?>
				<div class="jn-case__gallery">
					<?php foreach ( $chapter['gallery'] as $image ) : ?><figure<?php if ( ! empty( $image['wide'] ) ) : ?> class="is-wide"<?php endif; ?>><?php $this->image( $image ); ?><?php if ( ! empty( $image['caption'] ) ) : ?><figcaption><?php echo esc_html( $image['caption'] ); ?></figcaption><?php endif; ?></figure><?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
