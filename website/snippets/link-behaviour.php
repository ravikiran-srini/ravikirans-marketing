/* Link behaviour, whole site (Code Snippets, name "Link behaviour (same tab, external in new tab)").
   Best practice (WCAG G200, Nielsen Norman Group): links open in the SAME tab by default; a NEW tab only for other websites
   and file downloads, with rel noopener and a screen-reader hint "(opens in a new tab)". Source of truth: website/snippets/. */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	echo <<<'HTML'
<script>
(function(){
	var host = location.hostname.replace(/^www\./, '');
	var redirects = /^\/(udemy|coursera|whizlabs|linkedin)(\/|$)/i; // his short redirect paths that lead to other sites
	var hint = ' (opens in a new tab)';
	function isExternal(a){
		if (a.protocol !== 'http:' && a.protocol !== 'https:') return false;
		if (a.hostname.replace(/^www\./, '') !== host) return true;
		return redirects.test(a.pathname);
	}
	function addHint(a){
		if (a.getAttribute('data-nt')) return;
		a.setAttribute('data-nt', '1');
		if (a.textContent.trim()) {
			var s = document.createElement('span');
			s.textContent = hint;
			s.style.cssText = 'position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap';
			a.appendChild(s);
		} else {
			a.setAttribute('aria-label', (a.getAttribute('aria-label') || a.getAttribute('title') || 'Link') + hint);
		}
	}
	function newTab(a){
		a.target = '_blank';
		var rel = (a.getAttribute('rel') || '').split(/\s+/).filter(Boolean);
		if (rel.indexOf('noopener') < 0) rel.push('noopener');
		a.setAttribute('rel', rel.join(' '));
		addHint(a);
	}
	function run(){
		document.querySelectorAll('a[href]').forEach(function(a){
			if (a.closest('#wpadminbar')) return;
			var h = a.getAttribute('href') || '';
			if (h.charAt(0) === '#') return;
			if (a.hasAttribute('data-newtab') || isExternal(a)) { newTab(a); }
			else if (a.target === '_blank') { a.removeAttribute('target'); }
		});
	}
	var t;
	function later(){ clearTimeout(t); t = setTimeout(run, 250); }
	run();
	window.addEventListener('load', run);
	if (window.MutationObserver) new MutationObserver(later).observe(document.body, {childList:true, subtree:true});
})();
</script>
HTML;
} );
