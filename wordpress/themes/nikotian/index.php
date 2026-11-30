<?php
/**
 * Fallback template. In stage 1 every page uses it: header + footer of the demo around a short placeholder.
 * Each page gets its own template from the demo in stages 2–3 (front-page.php, page-about.php, …).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'wp' ); // placeholder styles, only here
get_header();
?>
	<main id="main" class="wp-placeholder">
		<div class="wrap">
			<p class="eyebrow"><?php echo esc_html( nk_t( 'Staging · σε μεταφορά από το demo', 'Staging · being ported from the demo' ) ); ?></p>
			<h1 class="title">
				<?php
				if ( is_404() ) {
					echo esc_html( nk_t( 'Η σελίδα δεν βρέθηκε', 'Page not found' ) );
				} elseif ( is_front_page() ) {
					echo esc_html( nk_t( 'Μουσικός Οίκος Νικοτιάν', 'Nikotian Music House' ) );
				} else {
					echo esc_html( nk_page_title() );
				}
				?>
			</h1>
			<p class="t-body wp-placeholder__text"><?php echo esc_html( nk_t( 'Κεφαλίδα, υποσέλιδο, πλοήγηση και γραμματοσειρές είναι του demo. Το περιεχόμενο αυτής της σελίδας μεταφέρεται στο επόμενο στάδιο.', 'Header, footer, navigation and fonts come from the demo. The content of this page is ported in the next stage.' ) ); ?></p>
		</div>
	</main>
<?php
get_footer();
