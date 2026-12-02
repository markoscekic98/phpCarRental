(function (global) {
	'use strict';

	function escapeAttr(value) {
		return String(value)
			.replace(/&/g, '&amp;')
			.replace(/"/g, '&quot;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;');
	}

	/** Map stored JPG/PNG path to sibling WebP (created by scripts/optimize-images.py). */
	function webpPathFromOriginal(imagePath) {
		return String(imagePath).replace(/\.(jpe?g|png)$/i, '.webp');
	}

	/**
	 * Bulma-friendly lazy-loaded picture with WebP + original fallback.
	 */
	function lazyCarPictureHtml(imagePath, alt, extraImgClass) {
		const webp = webpPathFromOriginal(imagePath);
		const altSafe = escapeAttr(alt);
		const imgClass = extraImgClass ? ' class="' + escapeAttr(extraImgClass) + '"' : '';
		return (
			'<picture>' +
			'<source type="image/webp" srcset="' + escapeAttr(webp) + '">' +
			'<img src="' + escapeAttr(imagePath) + '" alt="' + altSafe + '"' +
			imgClass +
			' loading="lazy" decoding="async" fetchpriority="low">' +
			'</picture>'
		);
	}

	global.KolaImages = {
		webpPathFromOriginal: webpPathFromOriginal,
		lazyCarPictureHtml: lazyCarPictureHtml,
	};
})(typeof window !== 'undefined' ? window : globalThis);