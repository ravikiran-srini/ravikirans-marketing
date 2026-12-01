/* Hide the "No Comments" label under post titles and in post lists (Code Snippets, name "Hide No Comments label").
   Posts that have comments keep their comment count. Source of truth: website/snippets/. */
add_action( 'wp_head', function () {
	echo '<style>.entry-comments-no{display:none!important}</style>';
} );
