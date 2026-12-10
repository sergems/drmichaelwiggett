# Accessibility audit: practical PHP, CSS, and JavaScript improvements

Static audit of the PHP templates, `public/assets/style.css`, and `public/assets/app.js`. Line references point to the current files. No project source files were changed.

## Priority 1: add a visible keyboard focus treatment

**Evidence:** `public/assets/style.css:1` defines hover styles for links and buttons, but there is no `:focus` or `:focus-visible` rule for links, buttons, the menu toggle, form fields, or the modal close button. The form field rules at `style.css:1` and `style.css:5` change only the bottom border on focus. That is easy to miss and does not provide a reliable focus indicator on every control.

**Recommendation:** Add a shared focus-visible rule after the base link/button rules. Keep the existing hover behavior, but do not use hover as the only indication.

```css
:is(a, button, input, select, textarea):focus-visible {
  outline: 3px solid #0b1f33;
  outline-offset: 3px;
}

:is(.site-footer, .goals-section, .page-hero-blue, .booking-band)
  :is(a, button, input, select, textarea):focus-visible {
  outline-color: #fff;
}

.menu-toggle:focus-visible,
.info-modal-close:focus-visible {
  outline: 3px solid var(--accent);
  outline-offset: 3px;
}
```

Do not add `outline: none` to the new rule. If the design requires a different color, verify the indicator has at least 3:1 contrast against the adjacent background. Reference: [WCAG 2.4.7 Focus Visible](https://www.w3.org/WAI/WCAG22/Understanding/focus-visible.html) and [WCAG 2.4.11 Focus Not Obscured](https://www.w3.org/WAI/WCAG22/Understanding/focus-not-obscured-minimum.html).

## Priority 1: make the modal keyboard-accessible

**Evidence:** `inc/site.php:84` renders the modal with `role="dialog"` and `aria-modal="true"`; `public/assets/app.js:23-42` opens it, focuses the first field, restores focus on close, and handles Escape. It does not trap Tab focus inside the dialog. A keyboard user can tab into the page behind the modal. It also does not mark the rest of the page inert, and the trigger links have no `aria-haspopup="dialog"`.

**Recommendation:** Add `aria-haspopup="dialog"` to every `.js-info-pack-trigger` link in `inc/site.php:84` and `inc/site.php:91` (or add it in the shared `button()` helper at `inc/site.php:96` when `$modal` is non-empty). Add `aria-controls="info-pack-modal"` to those triggers. Give the dialog a stable accessible name, which it already gets through `aria-labelledby="info-modal-title"`.

Replace the modal portion of `app.js` with a focus trap that handles Tab and Shift+Tab, and make the background unavailable while open:

```js
const pageRoot = document.querySelector('body > *:not(.info-modal)');
const getFocusable = () => [...modal.querySelectorAll(
  'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
)].filter((el) => el.getClientRects().length);

const openModal = (trigger) => {
  previousFocus = trigger;
  modal.classList.add('is-open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('modal-open');
  document.querySelector('main')?.setAttribute('inert', '');
  document.querySelector('header')?.setAttribute('inert', '');
  document.querySelector('footer')?.setAttribute('inert', '');
  window.setTimeout(() => getFocusable()[0]?.focus(), 0);
};

const closeModal = () => {
  modal.classList.remove('is-open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('modal-open');
  document.querySelector('main')?.removeAttribute('inert');
  document.querySelector('header')?.removeAttribute('inert');
  document.querySelector('footer')?.removeAttribute('inert');
  previousFocus?.focus();
};

triggers.forEach((trigger) => trigger.addEventListener('click', (event) => {
  event.preventDefault();
  openModal(trigger);
}));

modal.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    event.preventDefault();
    closeModal();
    return;
  }
  if (event.key !== 'Tab') return;
  const focusable = getFocusable();
  if (!focusable.length) return;
  const first = focusable[0];
  const last = focusable[focusable.length - 1];
  if (event.shiftKey && document.activeElement === first) {
    event.preventDefault();
    last.focus();
  } else if (!event.shiftKey && document.activeElement === last) {
    event.preventDefault();
    first.focus();
  }
});
```

Use the `inert` attribute only if the project’s browser support target allows it; otherwise add a small inert/focus-management fallback or use a tested dialog utility. The existing `display:none` state is useful because it removes the closed dialog from the normal tab order. Reference: [WCAG 2.1.2 No Keyboard Trap](https://www.w3.org/WAI/WCAG22/Understanding/no-keyboard-trap.html) and [WAI-ARIA Dialog Pattern](https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/).

The backdrop close handler is present at `app.js:19` and `app.js:39`. Keep it, but ensure clicking the backdrop is not the only way to close the dialog; the close button and Escape support must remain.

## Priority 1: associate consent controls and server errors with fields

**Evidence:** `public/index.php:56` and `inc/site.php:91` render required consent checkboxes inside `<label>` elements without an `id`. This is clickable, but it prevents a stable `for`/`id` association and makes field-level error targeting harder. The server returns one general `role="alert"` at `index.php:56` or `info-pack.php:165`, but the invalid fields are not marked `aria-invalid`, have no `aria-describedby`, and submitted values are not repopulated after an error.

**Recommendation:** Give the consent checkbox an ID and error/help container. Apply the same pattern to both the page form and modal form:

```php
<input id="permission" name="permission" type="checkbox"
       required aria-describedby="permission-help">
<span id="permission-help">I agree that Dr Michael Wiggett may keep my details ...</span>
```

In `info_pack_process_submission()`, return field-level errors instead of only a sentence. For example:

```php
$errors = [];
if ($first === '') $errors['first_name'] = 'Enter your first name.';
if ($surname === '') $errors['surname'] = 'Enter your surname.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
if (empty($_POST['permission'])) $errors['permission'] = 'Consent is required to request the info pack.';
if ($errors) return ['ok' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors];
```

Render an error summary before the form and link it to the relevant controls:

```php
<?php if (!empty($info_pack_result['errors'])): ?>
  <div id="form-errors" class="form-error" role="alert" tabindex="-1">
    <p>Please correct the highlighted fields.</p>
    <ul>
      <?php foreach ($info_pack_result['errors'] as $field => $message): ?>
        <li><a href="#<?= esc($field) ?>"><?= esc($message) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
```

For each control, add `aria-invalid="true"` and `aria-describedby="field-error"` only when that field has an error, then render `<p id="field-error" class="field-error">...</p>`. Preserve values with `value="<?= esc($_POST['first_name'] ?? '') ?>"`; for `<select>`, mark the submitted option selected. On a failed POST, focus `#form-errors` with a small script or server-rendered autofocus strategy. On success, give `.success-state` `role="status"` and `tabindex="-1"`, then focus it after the POST result is rendered.

Reference: [WCAG 3.3.1 Error Identification](https://www.w3.org/WAI/WCAG22/Understanding/error-identification.html), [WCAG 3.3.3 Error Suggestion](https://www.w3.org/WAI/WCAG22/Understanding/error-suggestion.html), and [WCAG 1.3.1 Info and Relationships](https://www.w3.org/WAI/WCAG22/Understanding/info-and-relationships.html).

For the download form, `inc/info-pack.php:165` has a `role="alert"` message but the same missing `aria-invalid`, `aria-describedby`, value preservation, and error focus behavior. Apply the same field-error pattern to `download-email`.

## Priority 1: fix the accent button contrast

**Evidence:** `style.css:1`, `style.css:9`, and `style.css:12` use `--accent: #c98462` as a background with `#fff` text for `.button-accent`. The measured contrast ratio is approximately **3.02:1**, below the 4.5:1 minimum for normal-sized text. The same issue affects accent-colored controls and links where the accent is used as text on white or paper backgrounds.

**Recommendation:** Change the button background to a darker approved token, for example:

```css
:root { --accent-action: #8f4f36; }
.button-accent,
.info-modal-form .button.js-info-pack-trigger {
  background: var(--accent-action);
  border-color: var(--accent-action);
  color: #fff;
}
.button-accent:hover,
.info-modal-form .button.js-info-pack-trigger:hover {
  background: #713b2a;
  border-color: #713b2a;
}
```

Alternatively retain `#c98462` as a decorative border/highlight only and use `var(--navy)` for white-text buttons. Recheck every state and page background with a contrast tool. `#65727c` on `#fbfcfa` measures about 4.80:1, while `#b8cad4` on white is only about 1.69:1; the latter must not be used for text on white. Reference: [WCAG 1.4.3 Contrast (Minimum)](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html).

## Priority 2: honor reduced-motion preferences

**Evidence:** `style.css:1` enables `html{scroll-behavior:smooth}` and multiple transitions/animations: nav underline, buttons, icon movement, gallery image scaling, modal backdrop blur, and hover transforms. There is no `prefers-reduced-motion` override. `app.js:36` also delays focus by 50 ms.

**Recommendation:** Add a reduced-motion media query at the end of the stylesheet:

```css
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
  .button:hover { transform: none; }
  .gallery-tile:hover img,
  .quiet-link:hover .icon,
  .text-link:hover .icon { transform: none; }
  .info-modal-backdrop { backdrop-filter: none; }
}
```

Remove the modal’s arbitrary delay where possible (`firstField?.focus()` after the open state has been applied), or use `requestAnimationFrame` only if required by the browser. Reference: [WCAG 2.3.3 Animation from Interactions](https://www.w3.org/WAI/WCAG22/Understanding/animation-from-interactions.html).

## Priority 2: improve mobile navigation semantics and behavior

**Evidence:** `inc/site.php:84` has a button with `aria-expanded="false"` and `aria-controls`, and `app.js:5-12` toggles the class and state. `style.css:1` and `style.css:5-6` hide/show the menu with `display:none`, but the navigation has no explicit mobile open-state focus behavior. The menu toggle has a visually hidden name, which is good, but the name stays “Toggle menu” when open. The open panel can also remain open when the viewport changes or when focus moves away.

**Recommendation:** Use an explicit accessible name and close the menu on Escape, then restore focus to the toggle:

```js
const setMenu = (open, moveFocus = false) => {
  nav.classList.toggle('is-open', open);
  toggle.setAttribute('aria-expanded', String(open));
  toggle.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Open menu';
  if (moveFocus && !open) toggle.focus();
};

toggle.addEventListener('click', () => {
  setMenu(!nav.classList.contains('is-open'));
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && nav.classList.contains('is-open')) {
    setMenu(false, true);
  }
});

nav.querySelectorAll('a').forEach((link) =>
  link.addEventListener('click', () => setMenu(false))
);
window.addEventListener('resize', () => {
  if (window.matchMedia('(min-width: 721px)').matches) setMenu(false);
});
```

The current `aria-expanded` state is otherwise correct. Keep the nav landmark label. Consider adding `aria-current="page"` to the active link in `inc/site.php:84` rather than relying only on the visual `.is-active` class:

```php
<?= is_active($item['match']) ? ' aria-current="page"' : '' ?>
```

Reference: [WCAG 2.4.3 Focus Order](https://www.w3.org/WAI/WCAG22/Understanding/focus-order.html) and [WAI-ARIA Disclosure Navigation Example](https://www.w3.org/WAI/ARIA/apg/patterns/disclosure/examples/disclosure-navigation/).

## Priority 2: improve alt text and avoid redundant image announcements

**Evidence:** Most content images have non-empty alt text in `public/index.php:39-60`, which is a good baseline. The gallery uses generic, SEO-like labels such as “Chiropractitioner” and “Sciatica cure” at `index.php:52`; these may not describe what is visually present and can imply a medical claim. The same text is then repeated as the visible `<figcaption>`, so screen readers receive duplicate information. The logo is announced as `alt="Dr Michael Wiggett Chiropractic"` in the header, footer, modal, and download page (`inc/site.php:84,91`; `info-pack.php:139,165`). In the header/footer it is already inside a named home link, so the image alt is redundant.

**Recommendation:** Write alt text from the image’s actual subject, not its target keyword. If the caption already conveys the image meaning, use `alt=""` and keep the caption. For example:

```php
<figure class="gallery-tile">
  <img src="<?= img($index) ?>" alt="" loading="lazy">
  <figcaption><?= esc($gallery_alt[$index-1]) ?></figcaption>
</figure>
```

Use empty alt only when the caption is an accurate equivalent. If the image adds information not present in the caption, keep a concise, non-duplicative alt such as `alt="Clinician positioning a patient’s shoulder during treatment"`. Change `alt="Sciatica cure"` to a neutral description such as `alt="Patient receiving lower-back treatment"` if that is what the image shows.

For linked logos, use `alt=""` and keep the link’s `aria-label`, because the link already says “Dr Michael Wiggett Chiropractic home.” For a standalone logo, retain a concise brand alt. Reference: [WCAG 1.1.1 Non-text Content](https://www.w3.org/WAI/WCAG22/Understanding/non-text-content.html).

## Priority 3: improve the hidden honeypot and form structure

**Evidence:** `index.php:56` and `site.php:91` place a focusable text input inside a label with `aria-hidden="true"`; the input is only removed from sequential keyboard navigation with `tabindex="-1"`. Content inside an `aria-hidden` subtree should not contain focusable controls. The CSS at `style.css:5` visually moves it off-screen, but it remains in the DOM.

**Recommendation:** Use a non-label hidden wrapper and make the input unavailable to assistive technology and submission users who do not need it:

```php
<div class="form-honeypot" aria-hidden="true">
  <input name="website" type="text" tabindex="-1" autocomplete="off">
</div>
```

Keep the server-side honeypot check at `info-pack.php:105-107`; it must remain independent of accessibility attributes. Reference: [WAI-ARIA aria-hidden guidance](https://www.w3.org/TR/wai-aria-1.2/states_and_properties#aria-hidden).

## Validation checklist after implementation

1. Keyboard-only: Tab from the top, use the skip link, open the mobile nav, open the info-pack modal, cycle through every modal control, press Escape, and verify focus returns to the trigger.
2. Forms: submit empty and malformed values with browser validation disabled or bypassed, confirm the summary receives focus, each invalid field is announced, and entered values remain.
3. Contrast: test normal and hover/focus states for buttons, links, muted text, error text, and focus rings on every background.
4. Motion: enable reduced motion in the operating system and verify smooth scrolling, transforms, transitions, and backdrop blur are removed.
5. Images: review each gallery image with its caption and replace keyword-like or duplicated alt text.
6. Mobile: test at and around 720px, rotate the device, resize while the menu is open, and verify the navigation state and focus remain coherent.
