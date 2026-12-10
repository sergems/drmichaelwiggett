# Accessible five-card review component recommendation

Use a manually controlled review carousel with five equal-width cards per desktop view when the content area can support them. The current project has no review markup, carousel CSS, or carousel JavaScript: `public/index.php` renders the home page without a review section, `public/assets/style.css` has no review component rules, and `public/assets/app.js` only handles the mobile menu and info-pack modal. This makes the component a new, isolated section rather than a retrofit of an existing slider.

The existing review research found three publicly readable Google review excerpts and four separate testimonials published on the Compass Health Centre website. The four site testimonials must not be presented as Google reviews. If five Google-native cards are required, obtain the additional records through an authorized Google Business Profile or Places workflow. Do not copy public-site testimonials into Google review fields. [1]

## Layout and responsive behavior

Place the section after a short heading and rating summary. Use a named `<section>` with a visible heading such as “What patients say” and a short link to the Google listing. Keep the review cards and their controls inside the same region.

At wide desktop widths, render exactly five cards in the viewport. A practical rule for this project is five columns only when the carousel container is at least about 1,120px wide. With a 1,220px shell, five cards at roughly 220–230px plus four 16px gaps fit without forcing very narrow text columns. Use a grid or flex row with equal `flex-basis`; do not let a sixth card partially enter the desktop viewport. At narrower desktop and tablet widths, switch to three cards when the container can support three readable cards, then two cards below that. At mobile widths, show one card per view and allow a small adjacent-card “peek” only if it does not make the active card or controls ambiguous.

Use discrete pages of cards rather than an endlessly translating track. On desktop, one next/previous action should advance to the next five-card page. On tablet it should advance by the visible page size, and on mobile it can advance one card or one page of one card. A finite set with a disabled previous button at the first page and a disabled next button at the last page gives users a stable position and avoids cloned cards, duplicated screen-reader content, and confusing wraparound behavior.

Keep card height visually consistent with a line clamp or a deliberate excerpt length, but provide a clearly named “Read full review on Google” link for the full source. Do not hide important review text behind an inaccessible hover state. Put arrows and any pause control outside the card text on a solid background so focus rings and labels retain contrast.

Suggested structure:

```html
<section class="reviews" aria-labelledby="reviews-title">
  <div class="reviews-heading">
    <div>
      <p class="kicker">PATIENT REVIEWS</p>
      <h2 id="reviews-title">What patients say</h2>
      <p>5.0 stars from 172 Google reviews.</p>
    </div>
    <a href="GOOGLE_LISTING_URL">Read all reviews on Google</a>
  </div>

  <div class="review-carousel" role="region" aria-roledescription="carousel"
       aria-labelledby="reviews-title">
    <div class="review-controls">
      <button type="button" data-review-prev aria-controls="review-pages">
        Previous reviews
      </button>
      <button type="button" data-review-next aria-controls="review-pages">
        Next reviews
      </button>
    </div>
    <div id="review-pages" class="review-pages" aria-live="polite">
      <!-- each page contains the visible card set; inactive pages are hidden -->
    </div>
  </div>
</section>
```

If a true carousel role is used, follow the WAI-ARIA pattern instead of inventing new states. The carousel needs previous and next buttons, a named region, named slide/group containers, and a rotation control whenever automatic rotation exists. [2]

## Autoplay rules

Do not autoplay this review component by default. Reviews are text that people must read, and a manual page model meets the five-at-a-time requirement without adding motion or timing pressure. This is the recommended default for this site.

If product requirements later force autoplay, make it opt-in through a visible “Start automatic reviews” button. Start paused when `prefers-reduced-motion: reduce` is active. Stop rotation when keyboard focus enters the component, when the pointer hovers over it, and whenever the user activates previous, next, or a page selector. Do not restart rotation after focus leaves unless the user explicitly starts it again. Keep a visible button whose label changes between “Start automatic reviews” and “Stop automatic reviews”. WAI-ARIA’s carousel guidance requires a start/stop control for auto-rotation and says rotation must stop on keyboard focus and hover. [2]

A continuously moving strip is a poor fit for this content. WCAG 2.2 Success Criterion 2.2.2 requires a way to pause, stop, or hide automatically starting moving or auto-updating content that runs in parallel with other content. The rule applies even when the motion is intended as decoration. [3]

## Controls and keyboard behavior

Use native `<button>` elements. Give arrows text labels, either as visible labels or with an accessible name such as “Previous reviews” and “Next reviews”; do not rely on an unlabeled chevron. Keep the controls before the cards in DOM order. Do not move focus to a card after a page change, because repeated activation should remain easy for keyboard and screen-reader users. Announce a manual page change through a polite status message, for example “Reviews 6 to 10 of 12”. If the next or previous button changes the visible cards, update that status without turning the review body into a noisy live region.

For a page-based implementation, each active page can be a `div` with `role="group"`, `aria-roledescription="slide"`, and an accessible name such as “Reviews 1 to 5 of 12”. Set inactive pages to `hidden` so their links and text are not exposed twice. If page selectors are added, use a real tablist/tab pattern or omit selectors and keep only previous/next buttons. Avoid a row of dot buttons that creates many tab stops for a small review set.

Add visible `:focus-visible` treatment. The current accessibility audit found no shared focus-visible rule for buttons and links, so the component must not depend on the existing hover styles. Use a high-contrast outline with sufficient offset, and test it against the paper, sand, and navy surfaces already used by this project. [4]

On touch devices, support swiping only as an enhancement. Keep the buttons available, preserve a visible focusable region, and do not make a drag gesture the only way to reach another page. If CSS scroll snap is used for mobile, use native scrolling with `scroll-snap-type`, but make the scroll container keyboard reachable and keep its scrollbar or an equivalent control discoverable.

## Reduced-motion behavior

When `prefers-reduced-motion: reduce` matches, disable autoplay entirely, remove sliding and transform transitions, and switch page changes to an instant state change. Also keep the project-wide reduced-motion override in mind: the existing audit identified smooth scrolling, hover transforms, transitions, and modal blur without a reduced-motion media query. [4]

For normal motion, prefer a short, non-essential fade or a restrained horizontal page transition. Do not animate individual review text blocks or continuously translate an infinite track. A user should be able to read a card without the layout moving under them.

## Data shape and source integrity

Keep the review source explicit in the data model. The component should accept only records whose `source` is `google` when its heading and rating summary claim Google reviews. Store the full text separately from the display excerpt so truncation is deterministic and the full-source link remains available.

```json
{
  "provider": "google",
  "placeId": "authorized-google-place-id",
  "listingName": "Dr Michael Wiggett – Durban North Chiropractor",
  "aggregateRating": {
    "value": 5.0,
    "count": 172,
    "retrievedAt": "2026-12-10"
  },
  "reviews": [
    {
      "id": "provider-review-id",
      "source": "google",
      "author": {
        "displayName": "Pingla Tulsi",
        "profileUrl": "https://maps.google.com/..."
      },
      "rating": 5,
      "text": "Full authorized review text.",
      "displayText": "Short excerpt used in the card.",
      "publishedAt": "2026-06-10",
      "relativeDateLabel": "6 months ago",
      "reviewUrl": "https://www.google.com/maps/...",
      "language": "en",
      "retrievedAt": "2026-12-10"
    }
  ]
}
```

For records collected from the authorized Places API, preserve the author attribution returned by Google and link the author name when a URI is supplied. Google’s Places documentation states that displayed reviews must include author attribution, and its example reads the review rating, text, author display name, and author URI from the returned review object. [5] For Business Profile review management, Google documents OAuth 2.0 setup and review listing through the authorized `accounts.locations.reviews.list` endpoint. [6]

Use `source: "site-testimonial"` for the four Compass Health Centre testimonials. Give those records their own heading or an explicit “Testimonials from Compass Health Centre” label. Do not mix them into a Google aggregate rating or mark them up as Google reviews.

Do not expose an invented `verified` boolean. The meaningful provenance fields are the provider, source URL, provider review ID where available, retrieval date, and the authorization path used to obtain the data. If a review is missing an author URL or full text, omit that field rather than fabricate it.

## Acceptance checks before implementation

1. At a wide desktop viewport, measure the carousel viewport and confirm that exactly five complete cards are visible, with no sixth card clipped into view.
2. At tablet and mobile widths, confirm the fallback card count, readable text width, and usable button targets.
3. With a keyboard, reach the controls, move between pages, hear the page status, and verify that inactive cards are not still in the accessibility tree.
4. With a screen reader, verify that the region has a useful name, buttons have action labels, and manual changes are announced once without interrupting unrelated reading.
5. With reduced motion enabled, confirm no autoplay, transform slide, smooth scroll, or decorative transition remains.
6. With a pointer, confirm hover pauses any explicitly enabled autoplay, but hover is not the only pause mechanism.
7. Confirm every Google card retains Google attribution and a source link, and that site testimonials remain visibly separate.
8. Recheck focus contrast and the project’s accent-button contrast before shipping; the existing audit measured the current white-on-`#c98462` accent button below the normal-text contrast target. [4]

## References

[1]: /home/ubuntu/drwiggett/research/09-reviews.md "Project review evidence and source boundary"
[2]: https://www.w3.org/WAI/ARIA/apg/patterns/carousel/ "WAI-ARIA Authoring Practices: Carousel pattern"
[3]: https://www.w3.org/WAI/WCAG22/Understanding/pause-stop-hide.html "WCAG 2.2 Understanding: Pause, Stop, Hide"
[4]: /home/ubuntu/drwiggett/research/05-accessibility.md "Project accessibility audit"
[5]: https://developers.google.com/maps/documentation/javascript/place-reviews "Google Maps JavaScript API: Place Reviews"
[6]: https://developers.google.com/my-business/content/review-data "Google Business Profile APIs: Work with review data"
