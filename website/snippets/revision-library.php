/* PDF Library (was Revision Library): shortcode [revision_library] + "Quick Revision" box on study guides.
   Data: library.json in the public repo (the nightly job appends to it). */
if ( ! function_exists( 'rl_items' ) ) {
	function rl_items() {
		static $memo = null; // admins always see the live file; everyone else gets the 1-hour cache
		$items = null !== $memo ? $memo : ( current_user_can( 'manage_options' ) ? false : get_transient( 'rl_library_items' ) );
		if ( false === $items ) {
			$items = array();
			$res   = wp_remote_get( 'https://raw.githubusercontent.com/ravikiran-srini/ravikirans-marketing/main/library.json', array( 'timeout' => 8 ) );
			if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
				$data = json_decode( wp_remote_retrieve_body( $res ), true );
				if ( is_array( $data ) && isset( $data['items'] ) && is_array( $data['items'] ) ) {
					$items = $data['items'];
				}
			}
			set_transient( 'rl_library_items', $items, HOUR_IN_SECONDS );
		}
		usort( $items, function ( $a, $b ) { return strcmp( $b['date'] ?? '', $a['date'] ?? '' ); } );
		$memo = $items;
		return $items;
	}
}

add_shortcode( 'revision_library', function () {
	$items = rl_items();
	$css = '<style>.rl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:34px 22px;margin:10px 0 24px}.rl-card{display:flex;flex-direction:column;align-items:flex-start;gap:10px;scroll-margin-top:90px}.rl-bw{display:block;perspective:700px;padding:6px 0 6px 8px}.rl-bk{position:relative;display:block;width:128px;transform-style:preserve-3d;transform:rotateY(-24deg);transform-origin:left center;transition:transform .35s ease,box-shadow .35s ease;box-shadow:10px 10px 18px rgba(15,23,42,.28)}.rl-bk:before{content:"";position:absolute;left:0;top:0;width:14px;height:100%;background:linear-gradient(90deg,#050a14,#1b2740);transform:rotateY(90deg);transform-origin:left center}.rl-bw:hover .rl-bk,.rl-bw:focus .rl-bk{transform:rotateY(-6deg);box-shadow:8px 10px 18px rgba(15,23,42,.3)}.rl-bk img{display:block;width:128px;height:auto;aspect-ratio:3/4;object-fit:cover;background:#f3f4f6;border-radius:2px 4px 4px 2px}.rl-t{display:block;max-width:128px;font-size:13px;font-weight:600;line-height:1.35;color:#111;text-decoration:none!important}.rl-btn{display:block;box-sizing:border-box;width:128px;text-align:center;font:600 11px/normal Lato,sans-serif;text-transform:uppercase;letter-spacing:normal;padding:7px 10px;border:0;border-radius:5px;background:#ee0000;color:#fff!important;text-decoration:none!important;cursor:pointer;transition:background-color .18s,color .18s,box-shadow .18s}.rl-btn:hover{background:#fde3e3!important;color:#ee0000!important;box-shadow:inset 0 0 0 2px #ee0000;text-decoration:none!important}@media(max-width:560px){.rl-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:28px 12px}.rl-bk,.rl-bk img,.rl-btn{width:132px}.rl-t{max-width:132px}}@media(max-width:380px){.rl-bk,.rl-bk img,.rl-btn{width:112px}.rl-t{max-width:112px}}.rl-empty{padding:28px;border:1px dashed #d1d5db;border-radius:10px;text-align:center;color:#6b7280}</style>';
	if ( ! $items ) {
		return $css . '<div class="rl-empty"><strong>New PDFs are on the way.</strong><br>Check back soon.</div>';
	}
	$groups = array();
	foreach ( $items as $it ) {
		$groups[ $it['category_slug'] ?? 'other' ]['name']    = $it['category'] ?? 'Other';
		$groups[ $it['category_slug'] ?? 'other' ]['items'][] = $it;
	}
	uasort( $groups, function ( $a, $b ) { return strcasecmp( $a['name'], $b['name'] ); } );
	$out = $css;
	$out .= '<div class="rl-grid">';
	foreach ( $groups as $slug => $g ) {
		$first = true;
		foreach ( $g['items'] as $it ) {
			$page = home_url( '/revision-library/' . rawurlencode( $it['slug'] ?? '' ) . '/' );
			$out .= '<div class="rl-card"' . ( $first ? ' id="' . esc_attr( $slug ) . '"' : '' ) . '>' . ( ! empty( $it['cover'] ) ? '<a class="rl-bw" href="' . esc_url( $page ) . '"><span class="rl-bk"><img loading="lazy" src="' . esc_url( $it['cover'] ) . '" alt="' . esc_attr( $it['title'] ?? '' ) . '"></span></a>' : '' )
				. '<a class="rl-t" href="' . esc_url( $page ) . '">' . esc_html( $it['title'] ?? '' ) . '</a>'
				. '<a class="rl-btn" href="' . esc_url( $page ) . '">Download PDF</a></div>';
			$first = false;
		}
	}
	$out .= '</div>';
	return $out;
} );

add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$have = array();
	foreach ( rl_items() as $it ) {
		if ( ! empty( $it['category_slug'] ) ) { $have[ $it['category_slug'] ] = $it['category'] ?? ''; }
	}
	foreach ( (array) get_the_category() as $cat ) {
		if ( isset( $have[ $cat->slug ] ) ) {
			$url = home_url( '/revision-library/#' . $cat->slug );
			$box = '<div style="margin:2em 0;padding:18px 20px;border:1px solid #e5e7eb;border-left:4px solid #c8102e;border-radius:8px;background:#fafafa"><strong>Quick Revision</strong><br>Short on time? Get one-page revision PDFs for <strong>' . esc_html( $cat->name ) . '</strong>. <a href="' . esc_url( $url ) . '">Open the PDF Library &rarr;</a></div>';
			return $content . $box;
		}
	}
	return $content;
}, 20 );

// PDF Library page and every PDF page: no visible page heading (kept for screen readers and SEO).
add_action( 'wp_head', function () {
	if ( is_page( 'revision-library' ) ) {
		echo '<style>.col-lg-8:has(main){flex:0 0 100%;max-width:100%}.col-lg-8:has(main)~*{display:none}.entry-title,article>header h1{position:absolute!important;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap}</style>';
	}
} );
