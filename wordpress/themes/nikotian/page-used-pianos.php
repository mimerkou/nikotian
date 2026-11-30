<?php
/**
 * used-pianos — the collection page of the demo (used-pianos.html / en/used-pianos.html), markup as approved in Phase 05.
 * The cards are rendered by js/new-pianos.js (as in the demo) from the instruments of the «used» collection,
 * printed inline by nk_collection_script(). Generated from the demo by tools/convert_pages.py.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'new-pianos', true );
nk_page_assets( 'used-pianos', false );
nk_collection_script( 'used' );
nk_preload( static function ( string $nk_a ): void {
	?>
<link rel="preload" as="image" type="image/webp" imagesrcset="<?php echo $nk_a; ?>photos/pianos/used-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-960.webp 960w" imagesizes="(max-width: 47.9375rem) 113vw, (max-width: 67.5rem) 78vw, 60vw" fetchpriority="high">
	<?php
} );

get_header();
$nk_a = esc_url( NK_URI . '/assets/' );

if ( nk_is_en() ) :
	?>
<main id="main">
    <section class="np-hero up-hero" id="top" aria-labelledby="up-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Breadcrumb">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Home</a></li>
            <li><span class="crumbs__label">Pianos</span></li>
            <li><span aria-current="page">Pre-owned pianos</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Our collection</p>
            <h1 class="title title--stack" id="up-hero-title">Pre-owned <em>pianos.</em></h1>
            <p class="t-body np-hero__lead">The Nikotian Music House has the largest department of pre-owned pianos in Greece. Visit our showroom to see in person and play the finest pianos in our collection, rebuilt by the best technicians.</p>
          </div>

          <figure class="np-hero__media up-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/used-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-960.webp 960w" sizes="(max-width: 47.9375rem) 113vw, (max-width: 67.5rem) 78vw, 60vw"><img src="<?php echo $nk_a; ?>photos/pianos/used-pianos-hero.jpg" alt="The Nikotian showroom: rows of upright and grand pianos in warm light" width="960" height="640" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection up-collection section" id="syllogi" aria-labelledby="up-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Our pianos</p>
          <h2 class="title title--stack" id="up-collection-title">Every piano, <em>a journey of its own.</em></h2>
        </header>

        <form class="filters" id="np-filters" aria-label="Collection filters" data-reveal hidden>
          <div class="filters__controls">
            <div class="filters__field">
              <label class="t-meta filters__label" for="np-brand">Maker</label>
              <div class="select">
                <select class="select__control" id="np-brand" name="brand">
                  <option value="all">All makers</option>
                </select>
                <svg class="select__icon" width="10" height="6" viewBox="0 0 10 6" aria-hidden="true" focusable="false"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
              </div>
            </div>
            <div class="filters__field filters__field--type" role="radiogroup" aria-labelledby="np-type-label">
              <p class="t-meta filters__label" id="np-type-label">Piano type</p>
              <div class="segmented">
                <label class="segmented__option"><input type="radio" name="type" value="all" checked><span>All</span></label>
                <label class="segmented__option"><input type="radio" name="type" value="upright"><span>Upright</span></label>
                <label class="segmented__option"><input type="radio" name="type" value="grand"><span>Grand</span></label>
              </div>
            </div>
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Clear filters</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" data-source="NIKOTIAN_USED_PIANOS" aria-label="Pre-owned pianos"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">No piano matches this combination.</p>
          <p class="t-body np-empty__text">Try another maker or piano type, or see the whole collection.</p>
          <button class="link-arrow np-empty__reset" type="button">All pianos <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">To see the collection, please enable JavaScript in your browser or call us on <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="up-story surface-dark" id="diadromi" aria-labelledby="up-story-title">
      <div class="wrap up-story__grid">
        <div class="up-story__text" data-reveal>
          <p class="eyebrow eyebrow--light">A second journey</p>
          <h2 class="title title--stack title--light" id="up-story-title">Every instrument has <em>its own story.</em></h2>
          <p class="t-body up-story__body">A pre-owned piano can be a special musical choice. Beyond its appearance and technical specifications, every instrument has its own sound, its own feel and its own character. Trying it in person helps you discover the piano that suits you.</p>
        </div>
        <figure class="up-story__figure" data-reveal style="--d: 160ms">
          <div class="frame up-story__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/used-second-life-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/used-second-life-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/used-second-life-960.webp 960w" sizes="(max-width: 47.9375rem) 90vw, (max-width: 67.5rem) 65vw, 708px"><img src="<?php echo $nk_a; ?>photos/pianos/used-second-life.jpg" alt="Walnut grand pianos and upright pianos in the Nikotian showroom" width="960" height="640" loading="lazy"></picture>
          </div>
          <figcaption class="t-caption up-story__caption">The Nikotian showroom, 105 Solonos Street.</figcaption>
        </figure>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="up-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">The showroom</p>
          <h2 class="title title--stack" id="up-visit-title">Meet them <em>up close.</em></h2>
          <p class="t-body np-visit__text">Every pre-owned piano has its own feel and its own sound. At the Nikotian showroom, 105 Solonos Street, you can get to know the instruments in person and choose the one that suits you.</p>
          <div class="actions np-visit__actions">
            <a class="btn btn--primary" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>">Visit the showroom</a>
            <a class="link-arrow" href="tel:+302103808836">Call us on 210 380 8836 <span class="link-arrow__icon" aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </section>


</main>
	<?php
else :
	?>
<main id="main">
    <section class="np-hero up-hero" id="top" aria-labelledby="up-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Διαδρομή πλοήγησης">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Αρχική</a></li>
            <li><span class="crumbs__label">Πιάνα</span></li>
            <li><span aria-current="page">Μεταχειρισμένα πιάνα</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Η συλλογή μας</p>
            <h1 class="title title--stack" id="up-hero-title">Μεταχειρισμένα <em>πιάνα.</em></h1>
            <p class="t-body np-hero__lead">Ο Μουσικός Οίκος Νικοτιάν διαθέτει το μεγαλύτερο τμήμα μεταχειρισμένων πιάνων στην Ελλάδα. Επισκεφθείτε την έκθεσή μας για να δείτε από κοντά και να παίξετε τα κορυφαία πιάνα της συλλογής μας, ανακατασκευασμένα από τους καλύτερους τεχνικούς.</p>
          </div>

          <figure class="np-hero__media up-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/used-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/used-pianos-hero-960.webp 960w" sizes="(max-width: 47.9375rem) 113vw, (max-width: 67.5rem) 78vw, 60vw"><img src="<?php echo $nk_a; ?>photos/pianos/used-pianos-hero.jpg" alt="Η έκθεση Νικοτιάν: σειρές από όρθια πιάνα και πιάνα με ουρά σε ζεστό φως" width="960" height="640" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection up-collection section" id="syllogi" aria-labelledby="up-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Τα πιάνα μας</p>
          <h2 class="title title--stack" id="up-collection-title">Κάθε πιάνο, μια <em>ξεχωριστή διαδρομή.</em></h2>
        </header>

        <form class="filters" id="np-filters" aria-label="Φίλτρα συλλογής" data-reveal hidden>
          <div class="filters__controls">
            <div class="filters__field">
              <label class="t-meta filters__label" for="np-brand">Κατασκευαστής</label>
              <div class="select">
                <select class="select__control" id="np-brand" name="brand">
                  <option value="all">Όλοι οι κατασκευαστές</option>
                </select>
                <svg class="select__icon" width="10" height="6" viewBox="0 0 10 6" aria-hidden="true" focusable="false"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
              </div>
            </div>
            <div class="filters__field filters__field--type" role="radiogroup" aria-labelledby="np-type-label">
              <p class="t-meta filters__label" id="np-type-label">Τύπος πιάνου</p>
              <div class="segmented">
                <label class="segmented__option"><input type="radio" name="type" value="all" checked><span>Όλα</span></label>
                <label class="segmented__option"><input type="radio" name="type" value="upright"><span>Όρθια</span></label>
                <label class="segmented__option"><input type="radio" name="type" value="grand"><span>Με ουρά</span></label>
              </div>
            </div>
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Καθαρισμός φίλτρων</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" data-source="NIKOTIAN_USED_PIANOS" aria-label="Μεταχειρισμένα πιάνα"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">Κανένα πιάνο με αυτόν τον συνδυασμό.</p>
          <p class="t-body np-empty__text">Δοκιμάστε άλλον κατασκευαστή ή άλλο τύπο πιάνου, ή δείτε ολόκληρη τη συλλογή.</p>
          <button class="link-arrow np-empty__reset" type="button">Όλα τα πιάνα <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">Για να δείτε τη συλλογή, ενεργοποιήστε τη JavaScript στον browser σας ή καλέστε μας στο <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="up-story surface-dark" id="diadromi" aria-labelledby="up-story-title">
      <div class="wrap up-story__grid">
        <div class="up-story__text" data-reveal>
          <p class="eyebrow eyebrow--light">Μια δεύτερη διαδρομή</p>
          <h2 class="title title--stack title--light" id="up-story-title">Κάθε όργανο έχει <em>τη δική του ιστορία.</em></h2>
          <p class="t-body up-story__body">Ένα μεταχειρισμένο πιάνο μπορεί να αποτελέσει μια ξεχωριστή μουσική επιλογή. Πέρα από την εμφάνιση και τα τεχνικά χαρακτηριστικά, κάθε όργανο διαθέτει τον δικό του ήχο, τη δική του αίσθηση και τον δικό του χαρακτήρα. Η προσωπική δοκιμή βοηθά να ανακαλύψει κανείς το πιάνο που του ταιριάζει.</p>
        </div>
        <figure class="up-story__figure" data-reveal style="--d: 160ms">
          <div class="frame up-story__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/used-second-life-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/used-second-life-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/used-second-life-960.webp 960w" sizes="(max-width: 47.9375rem) 90vw, (max-width: 67.5rem) 65vw, 708px"><img src="<?php echo $nk_a; ?>photos/pianos/used-second-life.jpg" alt="Πιάνα με ουρά από ξύλο καρυδιάς και όρθια πιάνα στην έκθεση Νικοτιάν" width="960" height="640" loading="lazy"></picture>
          </div>
          <figcaption class="t-caption up-story__caption">Η έκθεση Νικοτιάν, Σόλωνος&nbsp;105.</figcaption>
        </figure>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="up-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">Η έκθεση</p>
          <h2 class="title title--stack" id="up-visit-title">Γνωρίστε τα <em>από κοντά.</em></h2>
          <p class="t-body np-visit__text">Κάθε μεταχειρισμένο πιάνο έχει τη δική του αίσθηση και τον δικό του ήχο. Στην έκθεση Νικοτιάν, στη Σόλωνος&nbsp;105, υπάρχει η δυνατότητα να γνωρίσει κανείς τα όργανα από κοντά και να επιλέξει εκείνο που του ταιριάζει.</p>
          <div class="actions np-visit__actions">
            <a class="btn btn--primary" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>">Επισκεφθείτε την έκθεση</a>
            <a class="link-arrow" href="tel:+302103808836">Καλέστε μας στο 210 380 8836 <span class="link-arrow__icon" aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </section>


</main>
	<?php
endif;

get_footer();
