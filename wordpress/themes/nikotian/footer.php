<?php
/**
 * Shared footer — the demo's markup (Phase 05), in both languages.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

$nk_biz      = nk_business();
$nk_new_tab  = nk_t( '(ανοίγει σε νέα καρτέλα)', '(opens in a new tab)' );
$nk_brand    = nk_t( 'Νικοτιάν', 'Nikotian' );
?>
	<footer class="site-footer">
		<div class="wrap site-footer__top">
			<div class="site-footer__brand">
				<a class="site-footer__logo" href="<?php echo esc_url( nk_url( '' ) ); ?>" aria-label="<?php echo esc_attr( nk_t( 'Νικοτιάν, αρχική σελίδα', 'Nikotian, home page' ) ); ?>"><img src="<?php echo esc_url( nk_asset( 'logo/nikotian-C-heritage-refined-on-dark.svg' ) ); ?>" alt="" width="170" height="47" loading="lazy"></a>
				<p><?php echo esc_html( nk_t( 'Μουσικός Οίκος Νικοτιάν.', 'Nikotian Music House.' ) ); ?><br><?php echo esc_html( nk_t( 'Πιάνα στην Αθήνα, από το 1929.', 'Pianos in Athens, since 1929.' ) ); ?></p>
				<ul class="site-footer__social" aria-label="<?php echo esc_attr( nk_t( 'Ο Οίκος στα social media', 'Nikotian on social media' ) ); ?>">
					<?php if ( ! empty( $nk_biz['social']['facebook'] ) ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $nk_biz['social']['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( nk_t( '%s στο Facebook %s', '%s on Facebook %s' ), $nk_brand, $nk_new_tab ) ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.5 21.95V14h2.66l.4-3.1H13.5V8.92c0-.9.25-1.5 1.54-1.5h1.64V4.65a22 22 0 0 0-2.4-.12c-2.37 0-4 1.45-4 4.11v2.27H7.6V14h2.68v7.95A10 10 0 1 1 13.5 21.95z"/></svg></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $nk_biz['social']['instagram'] ) ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $nk_biz['social']['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( nk_t( '%s στο Instagram %s', '%s on Instagram %s' ), $nk_brand, $nk_new_tab ) ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5.25"/><circle cx="12" cy="12" r="4.1"/></g><circle cx="17.4" cy="6.6" r="1.15" fill="currentColor"/></svg></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<nav class="site-footer__col" aria-labelledby="f-oikos">
				<h2 id="f-oikos"><?php echo esc_html( nk_label( 'about' ) ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( nk_url( 'about' ) ); ?>"><?php echo esc_html( nk_t( 'Η ιστορία μας', 'Our story' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( nk_url( 'services' ) ); ?>"<?php echo nk_current( 'services' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'services' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( nk_url( 'contact' ) ); ?>"<?php echo nk_current( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'contact' ) ); ?></a></li>
				</ul>
			</nav>
			<nav class="site-footer__col" aria-labelledby="f-organa">
				<h2 id="f-organa"><?php echo esc_html( nk_t( 'Όργανα', 'Instruments' ) ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( nk_url( 'new-pianos' ) ); ?>"<?php echo nk_current( 'new-pianos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_t( 'Καινούργια πιάνα', 'New pianos' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( nk_url( 'used-pianos' ) ); ?>"<?php echo nk_current( 'used-pianos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_t( 'Μεταχειρισμένα πιάνα', 'Pre-owned pianos' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( nk_url( 'electric-pianos' ) ); ?>"<?php echo nk_current( 'electric-pianos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_t( 'Ηλεκτρικά πιάνα', 'Electric pianos' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( nk_url( 'guitars' ) ); ?>"<?php echo nk_current( 'guitars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_t( 'Κλασικές κιθάρες', 'Classical guitars' ) ); ?></a></li>
				</ul>
			</nav>
			<div class="site-footer__col">
				<h2><?php echo esc_html( nk_t( 'Έκθεση', 'Showroom' ) ); ?></h2>
				<address>
					<ul>
						<li><?php echo esc_html( nk_t( $nk_biz['address']['el'], $nk_biz['address']['en'] ) ); ?></li>
						<li><?php echo nk_phone_link( 'landline-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
						<li><?php echo nk_phone_link( 'mobile-karolos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
						<?php foreach ( $nk_biz['emails'] as $nk_email ) : ?>
							<li><a href="<?php echo esc_url( 'mailto:' . $nk_email ); ?>"><?php echo esc_html( $nk_email ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</address>
			</div>
		</div>
		<div class="wrap site-footer__bottom">
			<p class="site-footer__copy">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $nk_brand ); ?>. <?php echo esc_html( nk_t( 'Με επιφύλαξη παντός δικαιώματος.', 'All rights reserved.' ) ); ?><span class="site-footer__dot" aria-hidden="true">•</span><a href="<?php echo esc_url( nk_url( 'privacy' ) ); ?>"><?php echo esc_html( nk_label( 'privacy' ) ); ?></a></p>
			<p class="site-footer__credit"><?php echo esc_html( nk_t( 'Δημιουργία ιστοσελίδας:', 'Website by' ) ); ?> <a href="https://michalismerkouris.com/" target="_blank" rel="noopener noreferrer"><?php echo esc_html( nk_t( 'Μιχάλης Μερκούρης', 'Michalis Merkouris' ) ); ?><span class="visually-hidden"> <?php echo esc_html( $nk_new_tab ); ?></span></a></p>
		</div>
	</footer>

	<div class="toast" role="status" aria-live="polite" data-toast></div>
<?php wp_footer(); ?>
</body>
</html>
