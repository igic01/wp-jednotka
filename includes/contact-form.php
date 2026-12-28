<?php
/** The two-step form on the Kontakt page. Printed by Contact_Page in place of the pasted one. */
defined( 'ABSPATH' ) || exit;

$jn_images = JEDNOTKA_ELEMENTOR_URL . 'assets/images/';
// Label, icon, and the ?oblast=… value of the Služby button that picks it.
$jn_interests = array(
	array( 'Web', 'hero/web.png', 'web-e-shop' ),
	array( 'E-shopy', 'hero/services-eshop.svg', 'web-e-shop' ),
	array( 'Emaily', 'hero/email.png', 'email-marketing' ),
	array( 'Reklamy', 'hero/ppc.png', 'ppc-reklamy' ),
	array( 'Grafika', 'hero/grafika.png', 'grafika' ),
	array( 'Branding', 'services/branding.png', 'branding' ),
	array( 'Všetko', 'contact/all.svg', 'komplexny-online-marketing' ),
	array( 'Poraďte mi', 'contact/advice.svg', '' ),
);
$jn_budgets = array( 'ešte neviem', 'do 500 €', 'do 1 000 €', 'do 2 000 €', 'do 5 000 €', 'do 10 000 €', 'nad 10 000 €' );
$jn_button = function ( $label ) {
	return '<button class="jdn-button" type="submit"><span class="jdn-button__label"><span class="jdn-button__track"><span>' . $label . '</span><span aria-hidden="true">' . $label . '</span></span></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></button>';
};
?>
<form class="jdn-form jn-steps" action="#" method="post" enctype="multipart/form-data" aria-label="Napíšte nám" novalidate>
	<div class="jn-steps__progress" role="img" tabindex="-1" aria-label="Krok 1 z 2" data-step="1"><i></i><i></i></div>
	<div class="jn-steps__trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off" /></label></div>

	<div class="jn-steps__step" data-step="1">
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-name">Meno a priezvisko</label>
			<input class="jdn-input" id="jn-name" type="text" name="name" maxlength="200" autocomplete="name" placeholder="Jana Nováková" aria-describedby="jn-name-error" required />
			<p class="jdn-error" id="jn-name-error">Napíšte nám, ako sa voláte.</p>
		</div>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-email">E-mail</label>
			<input class="jdn-input" id="jn-email" type="email" name="email" maxlength="254" autocomplete="email" placeholder="jana@firma.sk" aria-describedby="jn-email-error" required />
			<p class="jdn-error" id="jn-email-error">Skontrolujte e-mail.</p>
		</div>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-phone">Telefón</label>
			<input class="jdn-input" id="jn-phone" type="tel" name="phone" maxlength="80" autocomplete="tel" placeholder="+421 900 000 000" />
		</div>
		<div class="jn-steps__actions">
			<div class="jdn-field jdn-consent">
				<label>
					<input type="checkbox" name="consent" value="1" aria-describedby="jn-consent-error" required />
					<span>Súhlasím so <a href="<?php echo esc_url( home_url( '/ochrana-osobnych-udajov/' ) ); ?>" target="_blank" rel="noopener">spracovaním osobných údajov</a>.</span>
				</label>
				<p class="jdn-error" id="jn-consent-error">Bez súhlasu vás nemôžeme kontaktovať.</p>
			</div>
			<?php echo $jn_button( 'Pokračovať' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>

	<div class="jn-steps__step" data-step="2" hidden>
		<fieldset class="jdn-field jn-steps__choices" data-required>
			<legend class="jn-steps__label">Služby</legend>
			<div><?php foreach ( $jn_interests as $jn_item ) : ?><label><input type="checkbox" name="interest" value="<?php echo esc_attr( $jn_item[0] ); ?>" data-service="<?php echo esc_attr( $jn_item[2] ); ?>" /><span><img src="<?php echo esc_url( $jn_images . $jn_item[1] ); ?>" alt="" /><?php echo esc_html( $jn_item[0] ); ?></span></label><?php endforeach; ?></div>
			<p class="jdn-error">Vyberte aspoň jednu možnosť.</p>
		</fieldset>
		<div class="jdn-field jn-steps__budget">
			<label class="jn-steps__label" for="jn-budget">Rozpočet <span><?php echo esc_html( $jn_budgets[0] ); ?></span></label>
			<input id="jn-budget" type="range" min="0" max="<?php echo esc_attr( count( $jn_budgets ) - 1 ); ?>" value="0" step="1" autocomplete="off" aria-valuetext="<?php echo esc_attr( $jn_budgets[0] ); ?>" data-labels="<?php echo esc_attr( implode( '|', $jn_budgets ) ); ?>" />
		</div>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-message">Správa</label>
			<textarea class="jdn-input" id="jn-message" name="message" maxlength="5000" placeholder="S čím potrebujete pomôcť?"></textarea>
		</div>
		<div class="jdn-field">
			<span class="jn-steps__label" id="jn-file-label">Príloha</span>
			<label class="jdn-file">
				<input type="file" aria-labelledby="jn-file-label" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" />
				<span class="jdn-file__text">PDF, Word, Excel alebo obrázok</span>
				<span class="jdn-file__btn">Vybrať</span>
			</label>
			<p class="jdn-error">Súbor môže mať najviac 10 MB.</p>
		</div>
		<div class="jn-steps__actions"><button class="jn-steps__back" type="button">Späť</button><?php echo $jn_button( 'Odoslať' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
	<p class="jn-steps__status" role="status" hidden></p>
</form>
