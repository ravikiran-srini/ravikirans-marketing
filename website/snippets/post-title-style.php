/* Post title style "A" (Code Snippets, name "Post title style"): bold, larger, dark navy, short red accent bar under the title.
   Posts only (article.post): single posts and the post lists. Pages (e.g. PDF pages) are not touched. Chosen by Ravikiran 1 Dec 2026 from mockups A-D.
   Source of truth: website/snippets/. */
add_action( 'wp_head', function () {
	echo '<style>'
		. 'article.post .entry-title{font-family:Lato,Verdana,sans-serif;font-weight:800;font-size:28px;line-height:1.22;text-transform:none;color:#0b1220;margin:10px 0 14px}'
		. 'article.post .entry-title a{font-family:Lato,Verdana,sans-serif;font-weight:800;font-size:inherit;line-height:inherit;text-transform:none;color:#0b1220}'
		. 'article.post .entry-title:after{content:"";display:block;width:48px;height:3px;background:#ee0000;margin:14px auto 0}'
		. 'article.post h2.entry-title{font-size:24px}'
		. '@media(max-width:600px){article.post .entry-title{font-size:23px}article.post h2.entry-title{font-size:21px}}'
		. '</style>';
} );
