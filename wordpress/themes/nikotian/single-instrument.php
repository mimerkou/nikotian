<?php
/**
 * Page of an instrument — the demo's Product Detail Template (piano.html / guitar.html, js/product.js),
 * rendered on the server with the same markup and classes:
 *   01 breadcrumb (collection / manufacturer / model) + main presentation (gallery · name, type, text, CTA)
 *   02 description · specifications · technical brochure (each only when filled in)
 *   03 back to the collection.
 * The gallery behaviour (thumbnails, keys, swipe) is js/product.js.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'product', true );

$nk_lang = nk_lang();
$nk_en   = nk_is_en();
$nk_post = get_queried_object();
$nk_rec  = nk_instrument_record( $nk_post, $nk_lang, true );
$nk_key  = $nk_rec['collection'];
$nk_c    = nk_collections()[ $nk_key ];
$nk_i    = $nk_en ? 1 : 0;

// Meta description: the main text (as js/product.js setMeta).
$nk_lead = $nk_rec['lead'] ? $nk_rec['lead'] : $nk_rec['summary'];
add_action( 'wp_head', static function () use ( $nk_lead ): void {
	$d = trim( implode( ' ', $nk_lead ) );
	if ( '' === $d ) {
		return;
	}
	if ( mb_strlen( $d ) > 158 ) {
		$d = preg_replace( '/\s+\S*$/u', '', mb_substr( $d, 0, 155 ) ) . '…';
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $d ) );
}, 2 );

/* ---------- View (js/product.js view()) ---------- */
$nk_collection = nk_collection_records( $nk_key, $nk_lang );
$nk_brands     = array_unique( array_column( $nk_collection, 'manufacturerSlug' ) );
$nk_v          = array(
	'name'         => $nk_rec['name'],
	'manufacturer' => $nk_rec['model'] ? $nk_rec['manufacturer'] : '',
	'brand_link'   => count( $nk_brands ) > 1 && count( $nk_collection ) >= 6,
	'model'        => $nk_rec['model'] ? $nk_rec['model'] : $nk_rec['name'],
	'type_line'    => implode(
		' · ',
		array_filter(
			array(
				$nk_rec['typeLabel'] ? $nk_rec['typeLabel'] : ( $nk_c['type_fallback'][ $nk_i ] ?? '' ),
				$nk_c['condition'][ $nk_i ] ?? '',
			)
		)
	),
	'lead'         => $nk_rec['lead'] ? $nk_rec['lead'] : $nk_rec['summary'],
	'body'         => $nk_rec['body'],
	'specs'        => $nk_rec['specs'],
	'pdf'          => $nk_rec['pdf'] ?? null,
	'gallery'      => $nk_rec['gallery'],
	'portrait'     => $nk_c['portrait'],
);

$nk_col_url = nk_url( $nk_c['page'] );
$nk_phone   = nk_phone( 'landline-1' );
$nk_contact = add_query_arg(
	array(
		'interest' => rawurlencode( $nk_v['name'] ),
		'item'     => rawurlencode( $nk_rec['slug'] ),
	),
	nk_url( 'contact' )
) . '#contact-form';

$nk_gallery_sizes = '(max-width: 47.9375rem) 80vw, (max-width: 67.5rem) 42vw, 560px';
$nk_count         = count( $nk_v['gallery'] );
$nk_many          = $nk_count > 1;
$nk_fit_class     = static function ( array $im ) use ( $nk_v ): string {
	if ( $nk_v['portrait'] ) {
		return 'portrait';
	}
	return in_array( $im['fit'] ?? '', array( 'cover', 'photo' ), true ) ? $im['fit'] : 'contain';
};
$nk_backdrop      = static function ( array $im ) use ( $nk_v ): string {
	return ( $nk_v['portrait'] && preg_match( '/^#[0-9a-f]{3,8}$/i', $im['backdrop'] ?? '' ) ) ? ' style="--backdrop: ' . esc_attr( $im['backdrop'] ) . '"' : '';
};
$nk_of            = $nk_en ? 'of' : 'από';

get_header();
?>
<main id="main">
	<div class="pd" id="pd"<?php echo 'guitar' === $nk_c['family'] ? ' data-family="guitar"' : ''; ?>>
		<section class="pd-hero" aria-labelledby="pd-title">
			<div class="wrap">
				<nav class="crumbs t-meta pd-crumbs" id="pd-crumbs" aria-label="<?php echo esc_attr( nk_t( 'Διαδρομή πλοήγησης', 'Breadcrumb' ) ); ?>">
					<ol>
						<li><a href="<?php echo esc_url( $nk_col_url ); ?>"><?php echo esc_html( $nk_c['label'][ $nk_i ] ); ?></a></li>
						<?php if ( $nk_v['manufacturer'] ) : ?>
							<li><?php if ( $nk_v['brand_link'] ) : ?><a href="<?php echo esc_url( add_query_arg( 'brand', $nk_rec['manufacturerSlug'], $nk_col_url ) . '#syllogi' ); ?>"><?php echo esc_html( $nk_v['manufacturer'] ); ?></a><?php else : ?><?php echo esc_html( $nk_v['manufacturer'] ); ?><?php endif; ?></li>
						<?php endif; ?>
						<li><span aria-current="page"><?php echo esc_html( $nk_v['model'] ); ?></span></li>
					</ol>
				</nav>
				<article class="pd-main<?php echo $nk_count ? '' : ' pd-main--no-media'; ?>" id="pd-main">
					<?php if ( $nk_count ) : ?>
						<?php
						$nk_one   = $nk_v['gallery'][0];
						$nk_ratio = ( ! $nk_many && 'photo' === ( $nk_one['fit'] ?? '' ) && $nk_one['width'] && $nk_one['height'] )
							? ' style="aspect-ratio: ' . number_format( min( 2.4, max( 1, $nk_one['width'] / $nk_one['height'] ) ), 4, '.', '' ) . '"' : '';
						?>
						<div class="pd-gallery<?php echo $nk_many ? ' pd-gallery--many' : ''; ?><?php echo $nk_v['portrait'] ? ' pd-gallery--portrait' : ''; ?>">
							<div class="pd-gallery__stage"<?php echo $nk_ratio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php foreach ( $nk_v['gallery'] as $nk_n => $nk_im ) : ?>
									<?php
									$nk_attrs = 0 === $nk_n ? ' fetchpriority="high"' : ' loading="lazy"';
									if ( ! empty( $nk_im['position'] ) ) {
										$nk_attrs .= ' style="object-position: ' . esc_attr( $nk_im['position'] ) . '"';
									}
									$nk_img = sprintf( '<img class="pd-gallery__img" src="%s" alt="%s" width="%d" height="%d" decoding="async"%s>', esc_url( $nk_im['src'] ), esc_attr( $nk_im['alt'] ), (int) $nk_im['width'], (int) $nk_im['height'], $nk_attrs );
									?>
									<figure class="pd-gallery__slide pd-gallery__slide--<?php echo esc_attr( $nk_fit_class( $nk_im ) ); ?><?php echo 0 === $nk_n ? ' is-active' : ''; ?>"<?php echo $nk_backdrop( $nk_im ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> id="pd-slide-<?php echo (int) $nk_n; ?>"<?php if ( $nk_many ) : ?> role="group" aria-roledescription="<?php echo esc_attr( nk_t( 'φωτογραφία', 'photograph' ) ); ?>" aria-label="<?php echo esc_attr( ( $nk_n + 1 ) . ' ' . $nk_of . ' ' . $nk_count ); ?>"<?php endif; ?><?php echo $nk_n ? ' aria-hidden="true"' : ''; ?>>
										<?php echo nk_picture( $nk_im, $nk_gallery_sizes, $nk_img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</figure>
								<?php endforeach; ?>
							</div>
							<?php if ( $nk_many ) : ?>
								<ul class="pd-thumbs<?php echo $nk_count > 6 ? ' pd-thumbs--dense' : ''; ?>" style="--n: <?php echo (int) $nk_count; ?>" aria-label="<?php echo esc_attr( $nk_en ? 'Photographs of the ' . $nk_v['name'] : 'Φωτογραφίες του ' . $nk_v['name'] ); ?>">
									<?php foreach ( $nk_v['gallery'] as $nk_n => $nk_im ) : ?>
										<?php
										$nk_btn = $nk_v['portrait'] ? 'portrait' : ( 'contain' === $nk_fit_class( $nk_im ) ? 'contain' : 'cover' );
										$nk_img = sprintf( '<img src="%s" alt="" width="%d" height="%d" loading="lazy" decoding="async">', esc_url( $nk_im['src'] ), (int) $nk_im['width'], (int) $nk_im['height'] );
										?>
										<li class="pd-thumbs__item">
											<button class="pd-thumbs__btn pd-thumbs__btn--<?php echo esc_attr( $nk_btn ); ?>"<?php echo $nk_backdrop( $nk_im ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> type="button" data-slide="<?php echo (int) $nk_n; ?>" aria-controls="pd-slide-<?php echo (int) $nk_n; ?>"<?php echo 0 === $nk_n ? ' aria-current="true"' : ''; ?> tabindex="<?php echo 0 === $nk_n ? 0 : -1; ?>">
												<span class="visually-hidden"><?php echo esc_html( nk_t( 'Φωτογραφία', 'Photograph' ) . ' ' . ( $nk_n + 1 ) . ' ' . $nk_of . ' ' . $nk_count . ': ' . ( $nk_im['alt'] ? $nk_im['alt'] : $nk_v['name'] ) ); ?></span>
												<?php echo nk_picture( $nk_im, '120px', $nk_img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											</button>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="pd-info">
						<?php if ( $nk_v['manufacturer'] ) : ?>
							<p class="t-meta pd-info__brand"><?php echo esc_html( $nk_v['manufacturer'] ); ?></p>
						<?php endif; ?>
						<h1 class="title title--md pd-info__title" id="pd-title"><?php if ( $nk_v['manufacturer'] ) : ?><span class="visually-hidden"><?php echo esc_html( $nk_v['manufacturer'] ); ?> </span><?php endif; ?><?php echo esc_html( $nk_v['model'] ); ?></h1>
						<?php if ( $nk_v['type_line'] ) : ?>
							<p class="t-caption pd-info__type"><?php echo esc_html( $nk_v['type_line'] ); ?></p>
						<?php endif; ?>
						<?php if ( $nk_v['lead'] ) : ?>
							<div class="pd-info__text">
								<?php foreach ( $nk_v['lead'] as $nk_p ) : ?>
									<p class="t-body"><?php echo esc_html( $nk_p ); ?></p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<div class="pd-info__actions">
							<a class="btn btn--primary pd-info__cta" href="<?php echo esc_url( $nk_contact ); ?>"><?php echo esc_html( nk_t( 'Ρωτήστε για το μοντέλο', 'Ask about this model' ) ); ?></a>
							<?php if ( $nk_phone ) : ?>
								<a class="link-arrow pd-info__phone" href="<?php echo esc_url( 'tel:' . $nk_phone['tel'] ); ?>"><?php echo esc_html( nk_t( 'Καλέστε μας στο', 'Call us on' ) . ' ' . $nk_phone['display'] ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			</div>
		</section>

		<?php
		$nk_has_body  = (bool) $nk_v['body'];
		$nk_has_aside = $nk_v['specs'] || $nk_v['pdf'];
		if ( $nk_has_body || $nk_has_aside ) :
			?>
			<section class="pd-details" id="pd-details" aria-label="<?php echo esc_attr( nk_t( 'Περιγραφή και τεχνικά στοιχεία', 'Description and specifications' ) ); ?>">
				<div class="wrap pd-details__grid<?php echo $nk_has_body ? '' : ' pd-details__grid--aside-only'; ?><?php echo $nk_has_aside ? '' : ' pd-details__grid--text-only'; ?>">
					<?php if ( $nk_has_body ) : ?>
						<div class="pd-desc" data-reveal>
							<h2 class="t-meta t-label-rule pd-label" id="pd-desc-title"><?php echo esc_html( nk_t( 'Περιγραφή', 'Description' ) ); ?></h2>
							<div class="pd-desc__text">
								<?php foreach ( $nk_v['body'] as $nk_p ) : ?>
									<p class="t-body"><?php echo esc_html( $nk_p ); ?></p>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( $nk_has_aside ) : ?>
						<div class="pd-aside" data-reveal style="--d: 120ms">
							<?php if ( $nk_v['specs'] ) : ?>
								<section class="pd-specs" aria-labelledby="pd-specs-title">
									<h2 class="t-meta t-label-rule pd-label" id="pd-specs-title"><?php echo esc_html( nk_t( 'Τεχνικά χαρακτηριστικά', 'Specifications' ) ); ?></h2>
									<dl class="pd-specs__list">
										<?php foreach ( $nk_v['specs'] as $nk_s ) : ?>
											<div class="pd-specs__row"><dt class="t-meta"><?php echo esc_html( $nk_s['label'] ); ?></dt><dd class="t-meta-value"><?php echo esc_html( $nk_s['value'] ); ?></dd></div>
										<?php endforeach; ?>
									</dl>
								</section>
							<?php endif; ?>
							<?php
							if ( $nk_v['pdf'] ) :
								$nk_pdf  = $nk_v['pdf'];
								$nk_kb   = $nk_pdf['bytes'] ? number_format( max( 1, round( $nk_pdf['bytes'] / 1024 ) ), 0, $nk_en ? '.' : ',', $nk_en ? ',' : '.' ) . ' KB' : '';
								$nk_meta = implode( ' · ', array_filter( array( $nk_pdf['label'], 'PDF' . ( $nk_kb ? ', ' . $nk_kb : '' ), $nk_pdf['language'] ) ) );
								?>
								<section class="pd-doc" aria-labelledby="pd-doc-title">
									<h2 class="t-meta t-label-rule pd-label" id="pd-doc-title"><?php echo esc_html( nk_t( 'Τεχνικό φυλλάδιο', 'Technical brochure' ) ); ?></h2>
									<p class="t-caption pd-doc__meta"><?php echo esc_html( $nk_meta ); ?></p>
									<a class="link-arrow pd-doc__link" href="<?php echo esc_url( $nk_pdf['src'] ); ?>" target="_blank" rel="noopener" type="application/pdf"><?php echo esc_html( nk_t( 'Προβολή PDF', 'View PDF' ) ); ?><span class="visually-hidden">: <?php echo esc_html( $nk_v['name'] . ' ' . nk_t( '(ανοίγει σε νέα καρτέλα)', '(opens in a new tab)' ) ); ?></span> <span class="link-arrow__icon" aria-hidden="true">↗</span></a>
								</section>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<nav class="pd-back" id="pd-back" aria-label="<?php echo esc_attr( nk_t( 'Επιστροφή στη συλλογή', 'Back to the collection' ) ); ?>">
			<div class="wrap"><a class="link-arrow pd-back__link" href="<?php echo esc_url( $nk_col_url . '#syllogi' ); ?>"><span class="link-arrow__icon" aria-hidden="true">←</span> <?php echo esc_html( $nk_c['back'][ $nk_i ] ); ?></a></div>
		</nav>
	</div>
</main>
<?php
get_footer();
