<?php
/**
 * guitars — the collection page of the demo (guitars.html / en/guitars.html), markup as approved in Phase 05.
 * The cards are rendered by js/new-pianos.js (as in the demo) from the instruments of the «guitar» collection,
 * printed inline by nk_collection_script(). Generated from the demo by tools/convert_pages.py.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'new-pianos', true );
nk_page_assets( 'guitars', false );
nk_collection_script( 'guitar' );
nk_preload( static function ( string $nk_a ): void {
	?>
<link rel="preload" as="image" type="image/webp" imagesrcset="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-sonata-400.webp 400w" imagesizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 49vw, 56vw" fetchpriority="high">
	<?php
} );

get_header();
$nk_a = esc_url( NK_URI . '/assets/' );

if ( nk_is_en() ) :
	?>
<main id="main">
    <section class="np-hero gt-hero" id="top" aria-labelledby="gt-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Breadcrumb">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Home</a></li>
            <li><span aria-current="page">Classical guitars</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Our collection</p>
            <h1 class="title title--stack" id="gt-hero-title">Classical <em>guitars.</em></h1>
            <p class="t-body np-hero__lead">The classical guitar brings together the craft of making and the individuality of sound. Discover selected instruments by Juan Hernández and Azahar, each with its own character and expressive possibilities.</p>
          </div>

          <figure class="np-hero__media gt-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-sonata-400.webp 400w" sizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 49vw, 56vw"><img src="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-sonata.jpg" alt="Juan Hernández Sonata classical guitar: natural-wood top, rosette around the sound hole and a dark fingerboard" width="400" height="759" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection gt-collection section" id="syllogi" aria-labelledby="gt-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Our instruments</p>
          <h2 class="title title--stack" id="gt-collection-title">Every guitar, <em>its own character.</em></h2>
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
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Clear filters</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" data-source="NIKOTIAN_GUITARS" data-noun="guitar|guitars" aria-label="Classical guitars"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">No guitar matches this selection.</p>
          <p class="t-body np-empty__text">See the whole collection or choose another maker.</p>
          <button class="link-arrow np-empty__reset" type="button">All guitars <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">To see the collection, please enable JavaScript in your browser or call us on <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="gt-craft surface-dark" id="techni" aria-labelledby="gt-craft-title">
      <div class="wrap gt-craft__grid">
        <div class="gt-craft__text" data-reveal>
          <p class="eyebrow eyebrow--light">Art and craft</p>
          <h2 class="title title--md title--stack title--light" id="gt-craft-title">Detail <em>shapes the sound.</em></h2>
          <p class="t-body gt-craft__body">In a classical guitar, the choice of materials, the construction and the care for detail all contribute to the particular character of each instrument. From the first touch of the strings to the response of the sound, every guitar offers a different musical experience.</p>
        </div>
        <figure class="frame gt-craft__media" data-reveal style="--d: 200ms">
          <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-estudio-clasica-400.webp 400w" sizes="(max-width: 47.9375rem) 89vw, (max-width: 67.5rem) 37vw, 385px"><img src="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-estudio-clasica.jpg" alt="The same classical guitar from the front and the back: the top with its rosette and the back in a single wood tone" width="400" height="484" loading="lazy"></picture>
        </figure>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="np-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">The showroom</p>
          <h2 class="title title--stack" id="np-visit-title">See the guitars <em>up close.</em></h2>
          <p class="t-body np-visit__text">Choosing a guitar is a personal experience. At the Nikotian showroom, 105 Solonos Street, you can get to know the available models and discover the instrument that suits you.</p>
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
    <section class="np-hero gt-hero" id="top" aria-labelledby="gt-hero-title">
      <div class="wrap">
        <nav class="crumbs t-meta" aria-label="Διαδρομή πλοήγησης">
          <ol>
            <li><a href="<?php echo esc_url( nk_url( '' ) ); ?>">Αρχική</a></li>
            <li><span aria-current="page">Κλασικές κιθάρες</span></li>
          </ol>
        </nav>

        <div class="np-hero__grid">
          <div class="np-hero__text">
            <p class="eyebrow">Η συλλογή μας</p>
            <h1 class="title title--stack" id="gt-hero-title">Κλασικές <em>κιθάρες.</em></h1>
            <p class="t-body np-hero__lead">Η κλασική κιθάρα συνδυάζει την τέχνη της κατασκευής με τη μοναδικότητα του ήχου. Ανακαλύψτε επιλεγμένα όργανα των Juan Hernández και Azahar, με διαφορετικό χαρακτήρα και δυνατότητες μουσικής έκφρασης.</p>
          </div>

          <figure class="np-hero__media gt-hero__media">
            <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-sonata-400.webp 400w" sizes="(max-width: 47.9375rem) 100vw, (max-width: 67.5rem) 49vw, 56vw"><img src="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-sonata.jpg" alt="Κλασική κιθάρα Juan Hernández Sonata: καπάκι σε φυσικό ξύλο, ροζέτα γύρω από το στόμα και σκούρα ταστιέρα" width="400" height="759" fetchpriority="high"></picture>
          </figure>
        </div>
      </div>
    </section>
    <section class="np-collection gt-collection section" id="syllogi" aria-labelledby="gt-collection-title">
      <div class="wrap">
        <header class="np-collection__head" data-reveal>
          <p class="eyebrow">Τα όργανά μας</p>
          <h2 class="title title--stack" id="gt-collection-title">Κάθε κιθάρα, <em>ο δικός της χαρακτήρας.</em></h2>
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
          </div>
          <div class="filters__status">
            <p class="t-meta-value filters__count" id="np-count" role="status" aria-live="polite" aria-atomic="true"></p>
            <button class="link-arrow filters__reset" type="reset" hidden>Καθαρισμός φίλτρων</button>
          </div>
        </form>

        <ul class="np-grid" id="np-grid" data-source="NIKOTIAN_GUITARS" data-noun="κιθάρα|κιθάρες" aria-label="Κλασικές κιθάρες"></ul>

        <div class="np-empty" id="np-empty" hidden>
          <p class="t-subtitle">Καμία κιθάρα με αυτή την επιλογή.</p>
          <p class="t-body np-empty__text">Δείτε ολόκληρη τη συλλογή ή επιλέξτε άλλον κατασκευαστή.</p>
          <button class="link-arrow np-empty__reset" type="button">Όλες οι κιθάρες <span class="link-arrow__icon" aria-hidden="true">→</span></button>
        </div>

        <noscript>
          <p class="t-body">Για να δείτε τη συλλογή, ενεργοποιήστε τη JavaScript στον browser σας ή καλέστε μας στο <a href="tel:+302103808836">210 380 8836</a>.</p>
        </noscript>
      </div>
    </section>
    <section class="gt-craft surface-dark" id="techni" aria-labelledby="gt-craft-title">
      <div class="wrap gt-craft__grid">
        <div class="gt-craft__text" data-reveal>
          <p class="eyebrow eyebrow--light">Τέχνη και κατασκευή</p>
          <h2 class="title title--md title--stack title--light" id="gt-craft-title">Η λεπτομέρεια <em>διαμορφώνει τον ήχο.</em></h2>
          <p class="t-body gt-craft__body">Στην κλασική κιθάρα, η επιλογή των υλικών, η κατασκευή και η φροντίδα της λεπτομέρειας συμβάλλουν στον ιδιαίτερο χαρακτήρα κάθε οργάνου. Από την πρώτη επαφή με τις χορδές μέχρι την απόκριση του ήχου, κάθε κιθάρα προσφέρει μια διαφορετική μουσική εμπειρία.</p>
        </div>
        <figure class="frame gt-craft__media" data-reveal style="--d: 200ms">
          <picture><source type="image/webp" srcset="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-estudio-clasica-400.webp 400w" sizes="(max-width: 47.9375rem) 89vw, (max-width: 67.5rem) 37vw, 385px"><img src="<?php echo $nk_a; ?>photos/guitars/juan-hernandez-estudio-clasica.jpg" alt="Η ίδια κλασική κιθάρα από μπροστά και από πίσω: το καπάκι με τη ροζέτα και η πλάτη σε ενιαίο τόνο ξύλου" width="400" height="484" loading="lazy"></picture>
        </figure>
      </div>
    </section>
    <section class="np-visit section" id="ekthesi" aria-labelledby="np-visit-title">
      <div class="wrap">
        <div class="np-visit__inner" data-reveal>
          <p class="eyebrow np-visit__eyebrow">Η έκθεση</p>
          <h2 class="title title--stack" id="np-visit-title">Δείτε τις κιθάρες <em>από κοντά.</em></h2>
          <p class="t-body np-visit__text">Η επιλογή μιας κιθάρας είναι μια προσωπική εμπειρία. Στην έκθεση Νικοτιάν, στη Σόλωνος&nbsp;105, υπάρχει η δυνατότητα να γνωρίσει κανείς τα διαθέσιμα μοντέλα και να ανακαλύψει το όργανο που του ταιριάζει.</p>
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
