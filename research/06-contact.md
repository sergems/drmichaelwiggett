# Contact conversion and location notes

**Project:** `/home/ubuntu/drwiggett`  
**Audit date:** 2026-12-10  
**Scope:** A visible mobile contact bar, map and directions, parking and opening-hours presentation, click-to-call, and WhatsApp actions.

The project already contains verified contact data and several contact links. The implementation should improve mobile reachability and location clarity without adding unverified parking claims or silently changing the published hours.

## Verified clinic details to reuse

Use these values from the project constants and the verified local SEO audit:

- Practice: **Compass Health Centre**.
- Practitioner: **Dr Michael Wiggett**, chiropractor.
- Address: **75 Adelaide Tambo Drive, Durban North, 4051, South Africa**.
- Telephone display: **031 563 1314**.
- Telephone link: **`tel:+27315631314`**.
- Reception email: **reception@compasshc.co.za**.
- WhatsApp display: **071 621 1924**.
- WhatsApp URL: **`https://wa.me/27716211924`**.
- Directions URL currently used by the project: **`https://www.google.com/maps/search/?api=1&query=Dr+Michael+Wiggett+Chiropractor+75+Adelaide+Tambo+Drive+Durban+North`**.
- Booking URL currently used by the project: **`https://compasshealthcentre.au1.cliniko.com/bookings?practitioner_id=98905`**.

The source of truth in code is `inc/site.php:5-16`. The contact page repeats the address, contact actions, hours, and directions link in `public/index.php:53-54`. The prior local SEO audit records cross-checks against the official Compass Health Centre pages, the official Chiro Durban contact page, and Google Maps. [1] [2] [3]

## What is already implemented

The desktop utility bar in `inc/site.php:83` exposes phone, WhatsApp, Facebook, Instagram, and Google Maps links. The phone link uses the international E.164 form, and the WhatsApp link uses the verified international number.

The home page has a visible address card with a “Get directions” link in `public/index.php:39`. The contact page has a booking CTA and WhatsApp CTA in `public/index.php:54`, plus email, telephone, WhatsApp, and directions actions in the contact details section. The footer repeats the phone, email, and full address in `inc/site.php:91`.

The responsive CSS hides the utility-bar label on screens below 720px but keeps the utility links in the top bar. It does not create a fixed bottom contact control. The current mobile navigation is a collapsible menu in `public/assets/app.js:1-13`; phone and WhatsApp remain available only in the top utility row or page content after scrolling.

## Recommended visible mobile contact bar

Add a fixed, mobile-only bar with three equal-priority actions: **Call**, **WhatsApp**, and **Directions**. Keep the labels visible, not icon-only, because the current icon system is decorative and the actions have different outcomes. Use the existing `PHONE_LINK`, `WHATSAPP_LINK`, and `GOOGLE_URL` constants rather than duplicating numbers or URLs.

Recommended markup location: render the bar once from `render_footer()` in `inc/site.php`, immediately before the closing body content. Give it a concrete landmark such as `<nav aria-label="Quick contact actions">`. Each anchor should have a short accessible name and a visible label, for example “Call 031 563 1314”, “WhatsApp 071 621 1924”, and “Directions”. Use `tel:+27315631314` for Call, `https://wa.me/27716211924` for WhatsApp, and `GOOGLE_URL` for Directions. Keep external directions and WhatsApp links with `target="_blank"` and `rel="noopener"`; the telephone link does not need a new tab.

Use CSS equivalent to `position:fixed; left:0; right:0; bottom:0` with a high stacking order, safe-area padding such as `padding-bottom: env(safe-area-inset-bottom)`, and a body bottom spacer on small screens so the bar does not cover the final footer or CTA. Hide the bar at the desktop breakpoint. Give the three controls a minimum tap target of 44px and preserve visible keyboard focus. The existing mobile menu must remain usable above the bar; do not let the bar obscure menu content or modal controls.

Do not remove the existing utility links or contact-page actions. The fixed bar is a fast path for mobile visitors, while the page-level blocks provide context and the full number.

## Map and directions presentation

Keep the existing Google directions URL because it resolves to the verified practitioner search and address. Present it in a dedicated location block on the contact page with the exact address, a clear “Get directions” action, and a short line identifying the premises as **Compass Health Centre**. The same action can remain in the home-page location card and in the mobile bar.

A static map screenshot or an embedded third-party map is not needed for this change. An external directions link is lighter, avoids an unnecessary map embed, and already matches the project’s verified source. If an embed is added later, it should use the practice-approved Google Maps place URL rather than an unverified pin or guessed coordinates. The prior audit found the official Compass short map link `https://goo.gl/maps/84mwwNRPHnN2`, while the project currently uses the practitioner query URL. Keep the project’s current URL unless the practice supplies a preferred place URL for the clinic entity. [1] [2]

## Parking presentation

Do not publish parking availability, parking location, access instructions, or “free parking” wording. No parking detail is present in the current project source or in the verified source notes used for this audit.

The contact page may include a neutral placeholder only if the product owner wants to invite a later update, such as “Parking information: contact reception for current guidance.” Do not imply that parking exists, is free, or is on-site. The preferred implementation is to omit the parking block until the practice supplies approved wording. Add parking only after the practice confirms the exact location, whether it is on-site or nearby, any access restrictions, and whether the guidance applies to Dr Wiggett appointments or the wider Compass premises.

## Opening-hours presentation

The contact page currently presents these **Compass Health Centre practice hours**: Monday 08:00–17:00; Tuesday 07:00–17:00; Wednesday 08:00–17:00; Thursday 08:00–17:00; Friday 07:00–17:00; Saturday by appointment only; Sunday closed. These values are hard-coded in `public/index.php:54` and agree with the official Compass contact page according to the prior audit. [1] [2]

The prior audit also records different hours on the Google practitioner listing: Tuesday and Thursday to 18:00, Friday from 07:00, and Saturday 09:00–11:00. This is an entity-level conflict, not a reason to merge the two schedules. Label the current on-site card **Compass Health Centre opening hours** and keep the Saturday wording as **By appointment only** until the practice confirms Dr Wiggett’s own bookable hours. Do not add `openingHoursSpecification` to schema for the practitioner until that confirmation is complete. [1]

Improve scanability rather than changing the data: keep one weekday per row, use a real list or definition-list structure, and add a short note near the card: “Saturday visits are by appointment only.” If the practice later confirms separate practitioner hours, show two explicitly labelled schedules and update visible copy, Google Business Profile, and structured data together.

## Click-to-call and WhatsApp requirements

Keep the phone number in visible local format, **031 563 1314**, and use `tel:+27315631314` as the link target. This is already correct in the utility bar, contact page, and footer. Add the same action to the mobile bar and ensure its accessible name includes the number or the word “reception”.

Keep WhatsApp as a direct conversation link to `https://wa.me/27716211924`. The current project links the number from the utility bar, home booking band, contact hero, contact list, and footer context. Add it to the mobile bar with the visible label **WhatsApp 071 621 1924**. Do not add a prefilled message that states a medical condition or appointment fact. If a prefilled message is desired later, have the practice approve its exact text first.

Keep booking as a separate action from call and WhatsApp. The Cliniko URL includes `practitioner_id=98905`; the prior audit recommends confirming that the parameter still selects Dr Wiggett before using it in any new structured-data action. [1]

## Implementation checklist

1. Add one mobile-only fixed quick-contact navigation in `inc/site.php` using existing constants.
2. Add safe-area spacing and a mobile body bottom padding rule in `public/assets/style.css`.
3. Keep the existing contact-page, header, home-page, and footer links; avoid duplicate hard-coded numbers.
4. Keep the address exactly as `75 Adelaide Tambo Drive, Durban North, 4051, South Africa` in visible contact content.
5. Keep the directions action tied to the existing `GOOGLE_URL` until the practice approves a clinic-specific place URL.
6. Do not add parking claims or parking directions without practice-supplied wording.
7. Label the displayed schedule as Compass Health Centre practice hours; do not present it as confirmed practitioner availability.
8. After implementation, test keyboard focus, 44px tap targets, iOS safe-area spacing, screen-reader names, and content visibility at 320px, 375px, and 412px widths.

## References

[1]: /home/ubuntu/drwiggett/inc/site.php "Project contact constants and shared header/footer"
[2]: /home/ubuntu/drwiggett/public/index.php "Project contact page and location presentation"
[3]: /home/ubuntu/drwiggett/research/04-local-seo.md "Verified local SEO and contact audit"
[4]: https://www.compasshc.co.za/contact-us/ "Compass Health Centre contact page"
[5]: https://www.chiro.durban/contact.php "Official Chiro Durban contact page"
[6]: https://www.google.com/maps/search/?api=1&query=Dr+Michael+Wiggett+Chiropractor+75+Adelaide+Tambo+Drive+Durban+North "Google Maps practitioner listing"
