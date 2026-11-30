<?php
/**
 * new-pianos — the collection page of the demo (new-pianos.html / en/new-pianos.html), markup as approved in Phase 05.
 * The cards are rendered by js/new-pianos.js (as in the demo) from the instruments of the «new» collection,
 * printed inline by nk_collection_script(). Generated from the demo by tools/convert_pages.py.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'new-pianos', true );
nk_collection_script( 'new' );
nk_preload( static function ( string $nk_a ): void {
	?>
<link rel="preload" as="image" type="image/webp" imagesrcset="<?php echo $nk_a; ?>photos/pianos/new-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1200.webp 1200w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1600.webp 1600w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1800.webp 1800w" imagesizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 69vw, 56vw" fetchpriority="high">
	<?php
} );

get_header();
$nk_a = esc_url( NK_URI . '/assets/' );

if ( nk_is_en() ) :
	?>
<main id="main">
    <section class="np-hero" id="top" aria-labelledby="np-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Breadcrumb">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Home</a></li>
            <li><span class="crumbs__label">Pianos</span></li>
            <li><span aria-current="page">New pianos</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Our collection</p>
            <h1 class="title title--stack" id="np-hero-title">New <em>pianos.</em></h1>
            <p class="t-body np-hero__lead">A collection of acoustic pianos from makers with a distinctive tradition and musical character. Each instrument is a different choice, depending on the space, your needs and your relationship with music.</p>
          </div>

          <figure class="np-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/new-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1200.webp 1200w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1600.webp 1600w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1800.webp 1800w" sizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 69vw, 56vw"><img src="<?php echo $nk_a; ?>photos/pianos/new-pianos-hero.jpg" alt="A grand piano in a bright, quiet living room with large windows" width="1800" height="1350" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection section" id="syllogi" aria-labelledby="np-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Our pianos</p>
          <h2 class="title title--stack" id="np-collection-title">Discover <em>the collection.</em></h2>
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
            <div class="filters__field filters__field--availability" role="radiogroup" aria-labelledby="np-availability-label">
              <p class="t-meta filters__label" id="np-availability-label">Availability</p>
              <div class="segmented segmented--auto">
                <label class="segmented__option"><input type="radio" name="availability" value="all" checked><span>All</span></label>
                <label class="segmented__option"><input type="radio" name="availability" value="stock"><span>In the showroom</span></label>
                <label class="segmented__option"><input type="radio" name="availability" value="order"><span>To order</span></label>
              </div>
            </div>
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Clear filters</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" aria-label="New pianos"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">No piano matches this combination.</p>
          <p class="t-body np-empty__text">Try another combination of maker, type and availability, or see the whole collection.</p>
          <button class="link-arrow np-empty__reset" type="button">All pianos <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">To see the collection, please enable JavaScript in your browser or call us on <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="np-choice surface-dark" id="epilogi" aria-labelledby="np-choice-title">
      <div class="wrap np-choice__grid">
        <figure class="frame np-choice__media" data-reveal>
          <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/choice-hands-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/choice-hands-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/choice-hands-1200.webp 1200w, <?php echo $nk_a; ?>photos/pianos/choice-hands-1600.webp 1600w" sizes="(max-width: 47.9375rem) 150vw, (max-width: 67.5rem) 122vw, 79vw"><img src="<?php echo $nk_a; ?>photos/pianos/choice-hands.jpg" alt="A pianist’s hand on the keys, in low light" width="1600" height="800" loading="lazy"></picture>
        </figure>
        <div class="np-choice__text" data-reveal style="--d: 120ms">
          <p class="eyebrow eyebrow--light">A personal choice</p>
          <h2 class="title title--md title--stack title--light" id="np-choice-title">The right piano <em>is a personal matter.</em></h2>
          <p class="t-body np-choice__body">Every piano has its own sound, its own feel and its own character. Personal contact with the instrument is an important part of the choice. At the Nikotian House, knowledge and experience can help you find the piano that truly suits each musician.</p>
        </div>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="np-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">The showroom</p>
          <h2 class="title title--stack" id="np-visit-title">Your next piano <em>is waiting for you.</em></h2>
          <p class="t-body np-visit__text">Choosing a piano works best when you can hear it and try it in person. The Nikotian showroom is at 105 Solonos Street, in the centre of Athens.</p>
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
    <section class="np-hero" id="top" aria-labelledby="np-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Διαδρομή πλοήγησης">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Αρχική</a></li>
            <li><span class="crumbs__label">Πιάνα</span></li>
            <li><span aria-current="page">Καινούργια πιάνα</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Η συλλογή μας</p>
            <h1 class="title title--stack" id="np-hero-title">Καινούργια <em>πιάνα.</em></h1>
            <p class="t-body np-hero__lead">Μια συλλογή ακουστικών πιάνων από κατασκευαστές με ξεχωριστή παράδοση και μουσικό χαρακτήρα. Κάθε όργανο αποτελεί μια διαφορετική επιλογή, ανάλογα με τον χώρο, τις ανάγκες και τη σχέση με τη μουσική.</p>
          </div>

          <figure class="np-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/new-pianos-hero-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1200.webp 1200w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1600.webp 1600w, <?php echo $nk_a; ?>photos/pianos/new-pianos-hero-1800.webp 1800w" sizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 69vw, 56vw"><img src="<?php echo $nk_a; ?>photos/pianos/new-pianos-hero.jpg" alt="Πιάνο με ουρά σε φωτεινό, ήσυχο σαλόνι με μεγάλα παράθυρα" width="1800" height="1350" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection section" id="syllogi" aria-labelledby="np-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Τα πιάνα μας</p>
          <h2 class="title title--stack" id="np-collection-title">Ανακαλύψτε <em>τη συλλογή.</em></h2>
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
            <div class="filters__field filters__field--availability" role="radiogroup" aria-labelledby="np-availability-label">
              <p class="t-meta filters__label" id="np-availability-label">Διαθεσιμότητα</p>
              <div class="segmented segmented--auto">
                <label class="segmented__option"><input type="radio" name="availability" value="all" checked><span>Όλα</span></label>
                <label class="segmented__option"><input type="radio" name="availability" value="stock"><span>Στην έκθεση</span></label>
                <label class="segmented__option"><input type="radio" name="availability" value="order"><span>Κατόπιν παραγγελίας</span></label>
              </div>
            </div>
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Καθαρισμός φίλτρων</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" aria-label="Καινούργια πιάνα"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">Κανένα πιάνο με αυτόν τον συνδυασμό.</p>
          <p class="t-body np-empty__text">Δοκιμάστε άλλον συνδυασμό κατασκευαστή, τύπου και διαθεσιμότητας, ή δείτε ολόκληρη τη συλλογή.</p>
          <button class="link-arrow np-empty__reset" type="button">Όλα τα πιάνα <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">Για να δείτε τη συλλογή, ενεργοποιήστε τη JavaScript στον browser σας ή καλέστε μας στο <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="np-choice surface-dark" id="epilogi" aria-labelledby="np-choice-title">
      <div class="wrap np-choice__grid">
        <figure class="frame np-choice__media" data-reveal>
          <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/pianos/choice-hands-480.webp 480w, <?php echo $nk_a; ?>photos/pianos/choice-hands-800.webp 800w, <?php echo $nk_a; ?>photos/pianos/choice-hands-1200.webp 1200w, <?php echo $nk_a; ?>photos/pianos/choice-hands-1600.webp 1600w" sizes="(max-width: 47.9375rem) 150vw, (max-width: 67.5rem) 122vw, 79vw"><img src="<?php echo $nk_a; ?>photos/pianos/choice-hands.jpg" alt="Το χέρι ενός πιανίστα πάνω στα πλήκτρα, σε χαμηλό φως" width="1600" height="800" loading="lazy"></picture>
        </figure>
        <div class="np-choice__text" data-reveal style="--d: 120ms">
          <p class="eyebrow eyebrow--light">Μια επιλογή προσωπική</p>
          <h2 class="title title--md title--stack title--light" id="np-choice-title">Το κατάλληλο πιάνο είναι <em>προσωπική υπόθεση.</em></h2>
          <p class="t-body np-choice__body">Κάθε πιάνο έχει τον δικό του ήχο, τη δική του αίσθηση και τον δικό του χαρακτήρα. Η προσωπική επαφή με το όργανο είναι σημαντικό μέρος της επιλογής. Στον Οίκο Νικοτιάν, η γνώση και η εμπειρία μπορούν να βοηθήσουν στην αναζήτηση του πιάνου που πραγματικά ταιριάζει σε κάθε μουσικό.</p>
        </div>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="np-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">Η έκθεση</p>
          <h2 class="title title--stack" id="np-visit-title">Το επόμενο πιάνο <em>σας περιμένει.</em></h2>
          <p class="t-body np-visit__text">Η επιλογή ενός πιάνου ολοκληρώνεται καλύτερα όταν υπάρχει η ευκαιρία να το ακούσει και να το δοκιμάσει κανείς από κοντά. Η έκθεση Νικοτιάν βρίσκεται στην οδό Σόλωνος&nbsp;105, στο κέντρο της Αθήνας.</p>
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
