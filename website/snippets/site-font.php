/* Site font (Code Snippets, name "Site font (Inter)", id 22): ONE font for the whole site, Inter, self-hosted (same font as the carousel and PDF images, tools/style.css).
   File: website/assets/inter-latin-wght-normal.woff2, uploaded to the Media Library (wp-content/uploads/2026/12/). Variable font, weights 100-900.
   Chosen by Ravikiran 1 Dec 2026 (first Open Sans, then changed to Inter to match the carousels; shows on every device because it is hosted on the site).
   The Customizer "Additional CSS" still has old Verdana !important rules (p, h1-h6, td, buttons); this snippet overrides them (higher specificity, printed late)
   instead of editing them. Icon fonts are excluded. Code blocks keep their monospace font. Also allows .woff2 uploads. */
define( 'RK_FONT_URL', 'https://ravikirans.com/wp-content/uploads/2026/12/inter-latin-wght-normal.woff2' );
add_filter( 'upload_mimes', function ( $m ) { $m['woff2'] = 'font/woff2'; return $m; } );
add_filter( 'wp_check_filetype_and_ext', function ( $d, $file, $name ) {
	if ( substr( $name, -6 ) === '.woff2' ) { $d['ext'] = 'woff2'; $d['type'] = 'font/woff2'; $d['proper_filename'] = $name; }
	return $d;
}, 10, 3 );
add_action( 'wp_head', function () {
	$stack = 'Inter,"Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif';
	echo '<link rel="preload" href="' . esc_url( RK_FONT_URL ) . '" as="font" type="font/woff2" crossorigin>';
	echo '<style>'
		. '@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(' . esc_url( RK_FONT_URL ) . ') format("woff2")}'
		. 'html body,html body :where(p,a,li,td,th,label,span,div,h1,h2,h3,h4,h5,h6,button,input,select,textarea,strong,em,small,time,legend,blockquote,figcaption,cite,dt,dd,summary):not(.dashicons):not([class*="icon"]):not([class*="fa-"]):not([class*="material"]):not(code):not(pre)'
		. ',html body :is(#submit,input.submit,input[type=submit],input[type=button]){font-family:' . $stack . '!important}'
		/* Text size +1px (Inter looks smaller than Verdana): body and reading text 17px, small items +1px. Headings keep their own sizes. */
		. 'html body{font-size:17px}'
		. 'html body :is(.entry-content p,.entry-content li,.entry-content td,.entry-content th,.navigation a,.main-navigation a,.widget a,.widget p,.widget li,.entry-categories a){font-size:17px}'
		. 'html body :is(.entry-meta time,time){font-size:13px}'
		. 'html body :is(.rl-b,button.rl-b,.rl-t){font-size:14px}html body .rl-btn{font-size:12px}'
		. '</style>';
}, 999 );
