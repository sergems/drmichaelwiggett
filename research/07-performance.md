# Performance audit

The safest performance work is additive: keep the current JPEGs as fallbacks, add responsive WebP derivatives, give every image its intrinsic dimensions, and configure long-lived caching for fingerprinted static assets. The site already uses `loading="lazy"` for below-the-fold images and `defer` for `/assets/app.js`, so those behaviors should be preserved rather than replaced.

## What the current project does

The site has 16 gallery JPEGs at 900 × 600 pixels. Together they occupy 1,593,081 bytes. The largest files are `DrMichaelWiggett-10.jpg` at 175,037 bytes, `-12.jpg` at 136,169 bytes, and `-13.jpg` at 123,902 bytes. The logo is a 584 × 589 JPEG at 66,398 bytes even though the stylesheet displays it at 58 × 58 pixels in the header and footer. These measurements come from `public/assets/source-gallery/` and `public/assets/brand/ChiroLogo.jpg`.

The shared image helper in `inc/site.php:29` always returns a JPEG URL. The templates therefore cannot offer format negotiation or width selection today. The same helper is used for the homepage hero, route hero images, the six-image homepage ribbon, the 16-image gallery, and the condition pages (`public/index.php:39-60`).

The homepage marks the main hero image as `fetchpriority="high"` and the adjacent visible image as `loading="eager"` (`public/index.php:39`). Other homepage and gallery images use `loading="lazy"`. The philosophy, treatment, shockwave, contact, and condition hero images use `loading="eager"`, which is appropriate for the visible route hero. No image currently has `width` or `height` attributes, `srcset`, or `sizes` attributes.

The shared head loads Google Fonts from `fonts.googleapis.com`, then `/assets/style.css` (`inc/site.php:78-80`). The Google font requests already use `preconnect` and `display=swap`. `/assets/app.js` is only 1,651 bytes and is loaded with `defer` at `inc/site.php:91`. The stylesheet is 26,728 bytes and contains repeated later overrides for `.button.js-info-pack-trigger`, `.nav-link.js-info-pack-trigger`, and `.footer-links a.js-info-pack-trigger` at `public/assets/style.css:8-15`.

A local PHP built-in-server check returned no explicit `Cache-Control`, `ETag`, `Last-Modified`, or `Expires` headers for the HTML, CSS, JavaScript, or images. That check describes the current local server path, not necessarily the production proxy. The project has no visible cache-header configuration in `public/router.php`, `public/index.php`, `inc/site.php`, or `Dockerfile`, so production cache policy should be checked and set at the deployed web server or CDN.

## Image format and derivative plan

Add WebP derivatives beside the existing JPEGs rather than replacing the originals. A non-destructive `<picture>` pattern can serve AVIF where it passes visual QA, then WebP, then the current JPEG fallback:

```html
<picture>
  <source type="image/avif" srcset="/assets/source-gallery/DrMichaelWiggett-02.avif">
  <source type="image/webp" srcset="/assets/source-gallery/DrMichaelWiggett-02.webp">
  <img src="/assets/source-gallery/DrMichaelWiggett-02.jpg"
       width="900" height="600"
       alt="Dr Michael Wiggett providing chiropractic treatment">
</picture>
```

The local Pillow test used WebP quality 82 and AVIF quality 70 as rough comparison points. WebP output for the 16 gallery images totaled 915,640 bytes, about 42.5% below the current JPEG total. AVIF output totaled 947,579 bytes, about 40.5% below the current JPEG total. Since these settings are not a visual quality guarantee and AVIF was not smaller for every image, use AVIF only after comparing representative images at desktop and mobile sizes. Keep the JPEG fallback for compatibility and for social metadata such as the current `og:image` in `inc/site.php:74`.

The 584-pixel logo should get a smaller derivative, such as a 128- or 192-pixel square WebP, while retaining the JPEG fallback. The logo is also reused in the modal and private-download page, so do not reduce the source below the largest displayed size without checking those views. The favicon is already a small 48 × 48 ICO and does not need format work.

Do not convert every 900-pixel image into one smaller file and use it everywhere. The same source is displayed at materially different sizes. Generate at least these width tiers from the current 900-pixel sources:

- 360 or 400 pixels for narrow mobile image slots and small gallery tiles.
- 640 pixels for most single-column mobile and tablet slots.
- 900 pixels for desktop hero and full-width uses.
- Keep a 1200-pixel tier only if production CSS or high-density desktop testing shows a real slot wider than 900 pixels. The current source width is already 900 pixels, so do not invent a 1200-pixel upscale.

Use `srcset` with width descriptors and `sizes` that match the CSS slot. For example, a route hero that becomes full width on mobile and about 500 pixels wide on desktop could use `sizes="(min-width: 721px) 500px, 100vw"`. A four-column gallery tile can use an approximate desktop slot of 25vw and a mobile slot near 50vw. Confirm the exact slot in browser DevTools before choosing final values. `srcset` and `sizes` let the browser select a source close to the rendered slot instead of downloading the 900-pixel original for a 170-pixel mobile tile [1] [2].

Add `width` and `height` to every `<img>` fallback, using the actual source ratio. The gallery and treatment photos are 900 × 600. The logo is 584 × 589. These attributes reserve layout space before the image arrives and preserve the existing crop because the stylesheet already controls `object-fit` and fixed-height containers. For images rendered with a different CSS crop, keep the intrinsic 3:2 attributes and let the existing container crop them as it does now.

## Loading, preload, and priority

Keep `loading="lazy"` on the homepage intro image, treatment image, ribbon images, philosophy photos, treatment-detail image, and every gallery tile. Those images are below the first viewport in the current layouts. Keep route hero images eager because they are visible in the initial route view.

Use `fetchpriority="high"` on only the actual LCP candidate for each route. The homepage currently gives that priority to image 02. On the other routes, the route hero is likely the candidate, but this should be confirmed with a Performance panel trace rather than marking every eager image high. Do not add high priority to the entire gallery or image ribbon.

Preload only the route hero when a trace shows that discovery is delayed. A route-aware head helper could emit a preload for the current hero URL, with the same `imagesrcset` and `imagesizes` values used by the image element. Do not preload all gallery images. Do not preload both homepage hero images unless measurement shows that the side image is needed for the initial paint; its current `loading="eager"` is sufficient for the visible composition.

The external Google Fonts stylesheet is render-blocking by design because it supplies the display type used throughout the page. The existing `preconnect` and `display=swap` are good safeguards. The lowest-risk improvement is to self-host only the required Outfit and Playfair Display subsets, serve them with `font-display: swap`, and retain the current system fallbacks. Test line breaks at the existing breakpoints before switching because font metrics affect the design. Do not use an asynchronous CSS hack for the main stylesheet; it can cause a visible unstyled or reflowed page.

## Caching and delivery

Set long-lived immutable caching for versioned static assets, for example `Cache-Control: public, max-age=31536000, immutable`, if asset URLs include a content hash or release version. The current URLs are unversioned (`/assets/style.css`, `/assets/app.js`, and stable image names), so either add a query/version strategy or use a deployment step that changes filenames when bytes change. Without versioning, a year-long cache can preserve stale CSS or images after a release.

For a lower-risk first step, set a shorter cache on the current unversioned assets, such as several days, then move to immutable caching once versioning is in place. Enable Brotli or gzip for HTML, CSS, JavaScript, SVG, and JSON. Compression does not materially reduce JPEG/WebP/AVIF bytes, so image format and dimensions remain the main image gains.

Keep HTML responses revalidated or short-lived because `/free-info-pack/` handles POST submissions and the shared footer prints the current year (`public/index.php:18-21`, `inc/site.php:91`). Do not cache private info-pack download responses as public content. The PDF response in `inc/info-pack.php:157-160` has a content type, disposition, and length but no visible cache directive; use `Cache-Control: private, no-store` for tokenized/private download responses unless the intended product behavior explicitly permits a short private cache. Keep `X-Content-Type-Options: nosniff`, which is already present for the PDF.

Add a CDN or origin `Vary` policy only where content actually varies. If the server negotiates WebP or AVIF by `Accept` instead of using `<picture>`, it must send `Vary: Accept` and test cache-key behavior. The `<picture>` approach avoids this server-negotiation complexity and is safer for the current plain PHP deployment.

## CSS and JavaScript opportunities

The stylesheet is small enough to serve as one file, and the JavaScript bundle is already deferred. Avoid splitting either file without a measured route-level benefit. A safe cleanup is to remove superseded duplicate declarations at `style.css:8-15` and minify the final CSS during deployment. Preserve the winning declaration values and test the free-info-pack button, navigation link, and footer link at desktop and mobile widths because these overrides intentionally change their border and glow treatment.

The shared footer renders the full info-pack modal markup on every route (`inc/site.php:91`) even when the visitor never opens it. This is primarily HTML and DOM cost rather than a network bottleneck. If later profiling shows parse or accessibility-tree cost, render the modal only on routes with an info-pack trigger or load it on demand. That is a medium-risk structural change because the current JavaScript expects the modal to exist globally, so it should not be bundled into the first optimization pass.

The modal JavaScript registers event listeners on every trigger and a document-level Escape listener only when the modal exists (`app.js:15-42`). It is already tiny and deferred. Avoid replacing it with a framework or adding a second interaction bundle. If the modal is made route-conditional, preserve the current keyboard and focus behavior and verify that the no-JavaScript link to `/free-info-pack/` still works.

## Recommended order of work

1. Add actual-dimension attributes to all images and verify no layout shift or crop change.
2. Generate WebP derivatives at 360/400, 640, and 900 pixels, then wire `<picture>` fallbacks for the hero and gallery image helpers.
3. Add `srcset` and route-specific `sizes`, beginning with the gallery and homepage ribbon where many images are present.
4. Keep the current lazy/eager split, then measure LCP and image request timing. Add route-specific preload only when the trace shows delayed hero discovery.
5. Remove duplicate CSS overrides and minify CSS and JS in deployment without changing selectors or values.
6. Add asset versioning and static cache headers. Keep HTML short-lived and private download responses non-public.
7. Consider self-hosting the two required font families after checking text wrapping and visual diffs.

## Verification checklist

- Compare the homepage, philosophy, treatment, shockwave, gallery, contact, free-info-pack, legal, and condition routes at the existing 720- and 1000-pixel breakpoints.
- Check that WebP/AVIF and JPEG fallbacks produce the same crop, focal point, and perceived sharpness.
- Confirm that mobile devices receive a 360/400 or 640-pixel candidate rather than the 900-pixel original.
- Confirm that the homepage still requests image 02 as the high-priority hero and that lazy gallery images are not requested before they approach the viewport.
- Run a cold-cache and warm-cache test with production headers. Check `Cache-Control`, `ETag` or `Last-Modified`, compression, and correct MIME types.
- Test the free-info-pack modal, form POST, private download token, external booking links, and no-JavaScript fallback after any shared-template change.
- Compare Lighthouse or WebPageTest LCP, CLS, total image bytes, request count, and mobile bandwidth before and after each group of changes.

## References

[1]: https://developer.mozilla.org/en-US/docs/Web/HTML/Guides/Responsive_images "MDN: Using responsive images in HTML"
[2]: https://web.dev/learn/performance/image-performance "web.dev: Image performance"
