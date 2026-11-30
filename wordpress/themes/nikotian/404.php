<?php
/**
 * 404 — the demo's page-not-found (404.html / en/404.html). Also answers 410 for the spam of the old site.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( '404' );
get_header();

if ( nk_is_en() ) :
	?>
<main id="main">
    <section class="nf" id="top" aria-labelledby="nf-title">
      <div class="wrap nf__wrap">
        <div class="nf__text">
          <p class="eyebrow">Error 404</p>
          <h1 class="title" id="nf-title">This page <em>could not be found.</em></h1>
          <p class="t-body nf__lead">The address may have changed, or the page may no longer exist. Continue from the home page or get in touch with us.</p>
          <div class="nf__actions">
            <a class="btn btn--primary" href="<?php echo esc_url( nk_url( '' ) ); ?>">Back to the home page</a>
            <a class="link-arrow" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>">Contact <span class="link-arrow__icon" aria-hidden="true">→</span></a>
          </div>
        </div>
        <div class="nf__mark" aria-hidden="true">
          <span class="nf__num">404</span>
          <div class="staff nf__staff"><span></span><span></span><span></span><span></span><span></span></div>
        </div>
      </div>
    </section>


</main>
	<?php
else :
	?>
<main id="main">
    <section class="nf" id="top" aria-labelledby="nf-title">
      <div class="wrap nf__wrap">
        <div class="nf__text">
          <p class="eyebrow">Σφάλμα 404</p>
          <h1 class="title" id="nf-title">Η σελίδα <em>δεν βρέθηκε.</em></h1>
          <p class="t-body nf__lead">Η διεύθυνση μπορεί να έχει αλλάξει ή η σελίδα να μην υπάρχει πια. Συνεχίστε από την αρχική σελίδα ή επικοινωνήστε μαζί μας.</p>
          <div class="nf__actions">
            <a class="btn btn--primary" href="<?php echo esc_url( nk_url( '' ) ); ?>">Επιστροφή στην αρχική</a>
            <a class="link-arrow" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>">Επικοινωνία <span class="link-arrow__icon" aria-hidden="true">→</span></a>
          </div>
        </div>
        <div class="nf__mark" aria-hidden="true">
          <span class="nf__num">404</span>
          <div class="staff nf__staff"><span></span><span></span><span></span><span></span><span></span></div>
        </div>
      </div>
    </section>


</main>
	<?php
endif;

get_footer();
