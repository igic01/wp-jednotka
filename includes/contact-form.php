<?php
/** The two-step form on the Kontakt page. Printed by Contact_Page in place of the pasted one. */
defined( 'ABSPATH' ) || exit;

// The names match the services on the Služby page, whose buttons link here with ?oblast=….
$jn_interests = array( 'Web / e-shop', 'Email marketing', 'PPC reklamy', 'Grafika', 'Branding', 'Komplexný online marketing', 'Iné', 'Neviem, poraďte mi' );
$jn_budgets = array( 'Do 500 €', '500 až 1 500 €', '1 500 až 5 000 €', 'Nad 5 000 €', 'Ešte neviem' );
$jn_privacy = home_url( '/ochrana-osobnych-udajov/' );
$jn_arrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>';
$jn_button = function ( $label ) use ( $jn_arrow ) {
	return '<button class="jdn-button" type="submit"><span class="jdn-button__label"><span class="jdn-button__track"><span>' . $label . '</span><span aria-hidden="true">' . $label . '</span></span></span>' . $jn_arrow . '</button>';
};
?>
<form class="jdn-form jn-steps" action="#" method="post" enctype="multipart/form-data" novalidate>
	<p class="jn-steps__progress" tabindex="-1" data-step="1"><span>Krok 1 z 2</span></p>
	<div class="jn-steps__trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off" /></label></div>

	<div class="jn-steps__step" data-step="1">
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-name">Meno a priezvisko</label>
			<input class="jdn-input" id="jn-name" type="text" name="name" maxlength="200" autocomplete="name" aria-describedby="jn-name-error" required />
			<p class="jdn-error" id="jn-name-error">Napíšte nám, ako sa voláte.</p>
		</div>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-email">E-mail</label>
			<input class="jdn-input" id="jn-email" type="email" name="email" maxlength="254" autocomplete="email" aria-describedby="jn-email-error" required />
			<p class="jdn-error" id="jn-email-error">Skontrolujte e-mail, má mať tvar meno@firma.sk.</p>
		</div>
		<div class="jdn-field jdn-consent">
			<label>
				<input type="checkbox" name="consent" value="1" />
				<span>Ak formulár nedokončím, uložte si moje meno a e-mail a ozvite sa mi k tomuto dopytu. Súhlas je nepovinný a môžem ho kedykoľvek odvolať. <a href="<?php echo esc_url( $jn_privacy ); ?>" target="_blank" rel="noopener">Ochrana osobných údajov</a></span>
			</label>
		</div>
		<div class="jn-steps__actions"><?php echo $jn_button( 'Pokračovať' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>

	<div class="jn-steps__step" data-step="2" hidden>
		<fieldset class="jdn-field jn-steps__choices" data-required>
			<legend class="jn-steps__label">S čím vám môžeme pomôcť? <span>Môžete vybrať aj viac možností.</span></legend>
			<div><?php foreach ( $jn_interests as $jn_item ) : ?><label><input type="checkbox" name="interest" value="<?php echo esc_attr( $jn_item ); ?>" /><span><?php echo esc_html( $jn_item ); ?></span></label><?php endforeach; ?></div>
			<p class="jdn-error">Vyberte aspoň jednu možnosť.</p>
		</fieldset>
		<fieldset class="jdn-field jn-steps__choices">
			<legend class="jn-steps__label">Orientačný rozpočet <span>nepovinné</span></legend>
			<div><?php foreach ( $jn_budgets as $jn_item ) : ?><label><input type="radio" name="budget" value="<?php echo esc_attr( $jn_item ); ?>" /><span><?php echo esc_html( $jn_item ); ?></span></label><?php endforeach; ?></div>
		</fieldset>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-message">O čo ide? <span>nepovinné</span></label>
			<textarea class="jdn-input" id="jn-message" name="message" maxlength="5000" placeholder="Stačí pár viet o projekte alebo cieli"></textarea>
		</div>
		<div class="jdn-field">
			<label class="jn-steps__label" for="jn-phone">Telefón <span>nepovinné, ak chcete, aby sme zavolali</span></label>
			<input class="jdn-input" id="jn-phone" type="tel" name="phone" maxlength="80" autocomplete="tel" />
		</div>
		<div class="jdn-field">
			<label class="jdn-file">
				<input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" />
				<span class="jdn-file__text">Priložiť súbor (max 10 MB)</span>
				<span class="jdn-file__btn">Vybrať súbor</span>
			</label>
			<p class="jdn-error">Súbor je väčší ako 10 MB.</p>
		</div>
		<p class="jn-steps__note">Údaje použijeme len na odpoveď a prípravu nezáväznej ponuky. <a href="<?php echo esc_url( $jn_privacy ); ?>" target="_blank" rel="noopener">Ochrana osobných údajov</a></p>
		<div class="jn-steps__actions"><button class="jn-steps__back" type="button">Späť</button><?php echo $jn_button( 'Odoslať' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
	<p class="jn-steps__status" role="status" hidden></p>
</form>
