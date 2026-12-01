/* Post title style "A" (Code Snippets, name "Post title style", id 21): bold, dark navy, short red accent bar under the title.
   Posts only (article.post): single posts and the post lists use the SAME style. Pages (e.g. PDF pages) are not touched.
   The theme/site CSS sets h1 font (Verdana, 700) and h2.entry-title (31px) with !important, so these rules use !important too.
   Sizes: 28px desktop, 21px phone. Chosen by Ravikiran 1 Dec 2026 from mockups A-D. Source of truth: website/snippets/. */
add_action( 'wp_head', function () {
	echo '<style>'
		. 'article.post .entry-title,article.post h1.entry-title,article.post h2.entry-title{font-family:Lato,Verdana,sans-serif!important;font-weight:800!important;font-size:28px!important;line-height:1.22!important;text-transform:none!important;color:#0b1220!important;margin:10px 0 14px}'
		. 'article.post .entry-title a{font-family:inherit!important;font-weight:inherit!important;font-size:inherit!important;line-height:inherit!important;text-transform:none!important;color:#0b1220!important}'
		. 'article.post .entry-title:after{content:"";display:block;width:48px;height:3px;background:#ee0000;margin:14px auto 0}'
		. '@media(max-width:600px){article.post .entry-title,article.post h1.entry-title,article.post h2.entry-title{font-size:21px!important}}'
		. '</style>';
} );
