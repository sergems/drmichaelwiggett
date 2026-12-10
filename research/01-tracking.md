# Conversion tracking audit and privacy-conscious recommendations

**Site audited:** `/home/ubuntu/drwiggett`  
**Audit date:** 2026-12-10  
**Scope:** CTA, WhatsApp, phone, booking, free-info-pack, and form events for a South African healthcare website.

The site currently has no analytics or conversion tracking implementation. A practical first release is a consent-gated Google Analytics 4 setup that records only anonymous interaction metadata and treats the successful free-info-pack response as the primary lead outcome. Do not send names, email addresses, phone numbers, condition selections, form text, booking URLs containing identifiers, info-pack tokens, or WhatsApp message content to analytics.

## Current implementation findings

### Tracking and consent

- No `gtag.js`, Google Tag Manager container, GA4 measurement ID, Meta Pixel, Microsoft Clarity, Hotjar, cookie banner, consent manager, consent cookie, `dataLayer`, or event calls were found in the project.
- The only external script is the local `/assets/app.js`. The shared header in `inc/site.php:71-91` contains a JSON-LD script and external Google Fonts links, but no analytics tag.
- The site has a `/legal/` page with a short privacy statement and links to a POPI manual, but it does not describe analytics, cookies, categories of consent, retention, vendors, or a mechanism to change consent.
- Google states that consent mode requires a default consent state before measurement commands and an update when the visitor changes preferences. It also recommends persisting the choice for subsequent pages. [1]

### Conversion surfaces

- Primary booking links use `BOOKING_URL` in `inc/site.php:13`, pointing to a Cliniko booking URL on `compasshealthcentre.au1.cliniko.com`.
- Booking CTAs appear in the global navigation, homepage booking band, treatment pages, condition pages, contact hero, and footer. Most open a new tab with `target="_blank"`.
- WhatsApp links use `https://wa.me/27716211924` in the utility bar, homepage booking band, contact hero, and contact details. The utility-bar link does not currently set `target="_blank"`, while other instances do.
- Phone links use `tel:+27315631314` in the utility bar, contact details, and footer.
- The free-info-pack CTA is rendered by `button()` and marked with `.js-info-pack-trigger`. It opens an accessible modal in `inc/site.php:91`, rather than navigating immediately to the page. The same route is also available at `/free-info-pack/`.
- The free-info-pack form exists in both the modal and the page. It collects first name, surname, email, optional cell number, interest selection, and a required permission checkbox. Both forms POST to `/free-info-pack/`.
- Server-side processing occurs in `inc/info-pack.php:96-132`. A valid submission generates an encrypted, seven-day token, emails the practice and visitor, and returns an `ok` success state. Failed validation or mail delivery returns an error state.
- The success state is rendered in `public/index.php:56`. This is the right place to identify a completed lead, because a click or `form_submit` alone does not prove that the request was accepted and email delivery succeeded.
- The private download route includes a token query string and an email-confirmation form. It is marked `noindex,nofollow` in `inc/info-pack.php:165`. Do not send the token URL, email address, or download confirmation to analytics.

## Recommended measurement design

Use one GA4 web data stream only if the practice accepts a third-party analytics processor and completes its POPIA/vendor review. Load the Google tag only after analytics consent. Keep advertising features disabled at first. Do not install Google Ads, remarketing, Meta Pixel, session replay, or other ad/behavioral tools until the practice has a separate documented legal and clinical privacy decision.

### Event names and triggers

| Event | Trigger | Recommended parameters | Key event? |
|---|---|---|---|
| `cta_click` | A meaningful on-site CTA is activated, including a booking CTA or free-info-pack CTA | `cta_type`, `cta_location`, `page_path` | No |
| `booking_click` | A visitor activates a Cliniko or other appointment-booking link | `booking_provider`, `cta_location`, `page_path` | Yes, as a proxy for booking intent |
| `whatsapp_click` | A visitor activates a WhatsApp link | `cta_location`, `page_path` | Yes, as a contact-intent proxy |
| `phone_click` | A visitor activates a `tel:` link | `cta_location`, `page_path` | Yes, as a contact-intent proxy |
| `free_info_pack_open` | The modal opens, or the visitor lands on the dedicated form page | `cta_location`, `page_path` | No |
| `form_start` | Visitor first interacts with the free-info-pack form | `form_type`, `form_location`, `page_path` | No |
| `form_submit` | Browser submits the form | `form_type`, `form_location`, `page_path` | No; use only as a funnel diagnostic |
| `generate_lead` | Server-confirmed successful info-pack processing, shown by the success state | `lead_type`, `form_location`, `page_path` | Yes |
| `info_pack_download_start` | Visitor submits the email-confirmation form and the PDF is actually about to stream | `asset_type`, `page_path` | Optional; do not send token or email |

Google’s recommended-event guidance defines `generate_lead` for a submitted form or request for information and recommends using prescribed event names where they fit. [2] Google’s enhanced measurement documentation also defines `form_start`, `form_submit`, outbound `click`, and file-download events. [3]

The custom click events are preferable to relying only on generic outbound-click reporting because they distinguish booking, WhatsApp, and phone intent without requiring the analytics report to infer meaning from destination URLs. If enhanced measurement is enabled, review the automatically collected `click` events and avoid double-counting them as conversions.

### Safe parameter rules

Send only short controlled values from a fixed allow-list, such as:

- `cta_type`: `book`, `whatsapp`, `phone`, `free_info_pack`
- `cta_location`: `utility_bar`, `header`, `hero`, `booking_band`, `contact_details`, `footer`, `modal`, `page_form`
- `form_type`: `free_info_pack`
- `lead_type`: `free_info_pack_request`
- `booking_provider`: `cliniko`
- `asset_type`: `info_pack_pdf`

Do not pass `link_url`, `page_location`, `page_referrer`, form destination, button text, interest, page title, or query-string values without checking that they cannot contain personal or health information. Keep URLs clean and strip query strings before sending page metadata. Google explicitly prohibits sending PII, including email addresses and personal mobile numbers, and warns that entered form data, URLs, custom dimensions, and campaign parameters can leak PII. [4]

Do not use a user ID, hashed email, client-side form payload, data-layer form object, CRM import, or Google Signals for this first release. A hash is still linkable personal data in this context and is unnecessary for aggregate conversion reporting.

## Consent and POPIA recommendations

### Default behavior

- Before consent, send no analytics events and set no analytics cookies. The site can still function normally: phone, WhatsApp, booking, and form submission must not depend on analytics consent.
- Provide a compact consent notice with separate choices for necessary operation and optional analytics. Avoid an “accept all” default or preselected analytics checkbox.
- Store the choice in a first-party consent cookie or local storage with an explicit version. Provide a persistent “Privacy settings” link in the footer.
- If analytics is accepted, initialize GA4 and send only the safe event schema above. If consent is withdrawn, stop future events and clear analytics storage where the implementation supports it.
- Keep advertising consent denied and do not configure ad personalization, ad user data, or ad storage for the initial measurement plan.

Google’s consent-mode documentation says the default state must be set before tags send measurement data, consent updates should happen on the same page before navigation, and choices should be persisted. It shows `analytics_storage`, `ad_storage`, `ad_user_data`, and `ad_personalization` as separate controls. [1]

### South African privacy fit

The free-info-pack checkbox is a useful operational consent for retaining submitted details to send the requested pack and follow up, but it should not be treated as blanket consent for advertising or analytics. Keep those purposes separate in the notice and privacy documentation.

The Information Regulator’s direct-marketing guidance states that processing personal information for direct marketing by electronic communication is prohibited unless the data subject has consented or the customer exception applies. It also says marketing communications must identify the sender and provide contact details for stopping further communications. [5]

The same guidance says that consent for unsolicited electronic direct marketing must specify the goods or services and the communication method, and that the responsible party bears the onus of proving consent. It also states that consent can be withdrawn. [5] The site should therefore keep the current requested-service consent separate from an optional, specific marketing opt-in. The form should not silently turn a free guide request into an unrestricted mailing-list subscription.

The Information Regulator’s POPIA page lists duties for the Information Officer, including encouraging compliance, maintaining a compliance framework, conducting a personal-information impact assessment, and ensuring compliance with POPIA. It also links the direct-marketing and special-personal-information guidance. [6]

Healthcare context increases the risk of inference. Do not send the selected condition (`interest`) to GA4, even as a parameter. A page path such as `/conditions/sciatica/` can also reveal a visitor’s health interest; aggregate page reporting should be reviewed and, if needed, condition-page paths should be redacted or excluded from analytics. The practice should approve any health-related analytics use with its Information Officer or privacy adviser.

## Implementation approach for this PHP site

1. Add a small, first-party consent component to the shared header/footer. Keep the consent UI independent of GA4 so the site remains usable if analytics is blocked.
2. Add the Google tag only after the stored analytics choice is granted. If using Consent Mode, set denied defaults before loading the tag and update on the visitor’s choice. Do not place a GTM container on the site merely to simplify click tracking; direct `gtag` calls or a small first-party event queue reduce vendor surface area.
3. Add stable `data-` attributes to the relevant anchors and buttons, such as `data-cta-type="booking"` and `data-cta-location="header"`. Use delegated click handling in `app.js` for booking, WhatsApp, phone, and free-info-pack triggers.
4. For the free-info-pack modal, send `free_info_pack_open` only after the modal opens. Add `form_start` on first field interaction and `form_submit` on submit if desired.
5. Send `generate_lead` only after the server response is known to be successful. The cleanest pattern is a dedicated success page or a server-rendered success marker that `app.js` reads once; do not fire it merely because the submit button was clicked. Use a non-identifying deduplication flag for the current page load if needed.
6. For the download route, record only an optional generic `info_pack_download_start` after the email-confirmation form succeeds. Never include the token, entered email, or full query string.
7. Configure GA4 data retention to the shortest period that meets reporting needs, disable Google Signals and ads personalization, and avoid user-ID features. Create only the controlled custom dimensions needed for `cta_type`, `cta_location`, `form_type`, and `lead_type`.
8. Document the analytics vendor, purposes, categories, retention, consent withdrawal method, and contact route in the site privacy notice. Review the wording with the practice’s Information Officer.

### Booking journey caveat

A click on the Cliniko link proves only that the visitor chose to leave for the booking provider. It does not prove an appointment was completed. First measure `booking_click` as an intent event. If Cliniko provides a privacy-approved confirmation callback, thank-you page, or reporting export, evaluate a separate confirmed-booking import later. Do not add email or patient identifiers to connect the systems unless the practice has a documented lawful basis, data-processing arrangement, security controls, and retention plan.

### WhatsApp and phone caveat

A WhatsApp or phone click also indicates contact intent, not a completed conversation or appointment. Do not attempt to capture message text, call recordings, contact names, or numbers in GA4. Use an aggregate click count and reconcile it with practice-side operational records where appropriate.

## Validation checklist before release

- Test with analytics consent denied: no GA4 network requests, analytics cookies, or event calls should appear.
- Test consent acceptance and rejection in a fresh browser profile, then reload and navigate between pages.
- Test consent withdrawal and verify that future events stop.
- Verify the consent default runs before the Google tag and before any event.
- Test every header, hero, booking-band, contact, footer, modal, and page-form CTA. Confirm each emits the intended controlled event only once.
- Submit the info-pack form with validation errors, honeypot content, mail failure, and successful delivery. Count `generate_lead` only for the final success state.
- Inspect every GA4 event in DebugView and confirm that no event parameter or URL contains a name, email, phone number, health condition, token, or free text.
- Check the external booking and WhatsApp links for correct attribution behavior without sending their destination query strings as event parameters.
- Confirm `/info-pack-download/?token=...` remains `noindex,nofollow` and that its token is never sent to analytics.
- Record the measurement ID, consent version, event definitions, retention setting, and privacy-review owner in the site’s operational documentation.

## Source notes

[1] Google Tag Platform, “Set up consent mode on websites.” The page states that a default consent state must be set before measurement and updated after visitor interaction, with persistence for later pages.  
[2] Google Analytics Help, “[GA4] Recommended events.” The page defines `generate_lead` for a form or information request.  
[3] Google Analytics Help, “Enhanced measurement events.” The page documents outbound clicks, form interactions, and file downloads, and requires avoiding PII.  
[4] Google Analytics Help, “Best practices to avoid sending Personally Identifiable Information (PII).” The page names email and mobile numbers as PII and warns about form fields, URLs, custom dimensions, and campaign parameters.  
[5] Information Regulator South Africa, “Guidance Note on Direct Marketing in terms of the Protection of Personal Information Act 4 of 2013 (POPIA).” The cited sections cover section 69 consent, prescribed consent details, proof of consent, withdrawal, sender identity, and opt-out contact details.  
[6] Information Regulator South Africa, “Protection of Personal Information.” The page describes Information Officer duties, compliance frameworks, impact assessments, direct-marketing guidance, and special-personal-information guidance.

## References

[1]: https://developers.google.com/tag-platform/security/guides/consent "Set up consent mode on websites"
[2]: https://support.google.com/analytics/answer/9267735?hl=en "[GA4] Recommended events"
[3]: https://support.google.com/analytics/answer/9216061?hl=en "Enhanced measurement events"
[4]: https://support.google.com/analytics/answer/6366371?hl=en "Best practices to avoid sending Personally Identifiable Information (PII)"
[5]: https://inforegulator.org.za/wp-content/uploads/2020/07/GUIDANCE-NOTE-ON-DIRECT-MARKETING-IN-TERMS-OF-THE-PROTECTION-OF-PERSONAL-INFORMATION-ACT-4-OF-2013-POPIA.pdf "Guidance Note on Direct Marketing in terms of POPIA"
[6]: https://inforegulator.org.za/popia/ "Protection of Personal Information"
