# Local SEO facts and audit

**Subject:** Dr Michael Wiggett Chiropractic / Compass Health Centre, Durban North  
**Audit date:** 2026-12-10  
**Scope:** Current public name, address, phone, email, map listing, canonical details, structured-data recommendations, and the local project files in `/home/ubuntu/drwiggett`.

The safest local SEO identity is a practitioner service operating from the named practice **Compass Health Centre**. The public evidence supports a practitioner listing named **Dr Michael Wiggett - Durban North Chiropractor** and a separate practice entity named **Compass Health Centre** at the same premises. The core name, address, phone, and email agree across the official Compass pages, the official Chiro Durban site, and Google Maps. The main unresolved operational issue is opening hours: the Compass contact page publishes practice hours, while the practitioner Google listing publishes different practitioner hours.

## Verified public identity and contact facts

### Practitioner

The practitioner’s public listing name is **Dr Michael Wiggett - Durban North Chiropractor**. Google Maps shows that exact listing name, the category **Chiropractor**, a 5.0 rating from 172 reviews, and the website `chiro.durban`. The listing was retrieved on 2026-12-10 through Google’s public limited map view. [1]

The official Compass profile names **Dr Michael Wiggett** and describes him as a **Chiropractor**. It says he qualified in 2014 from Durban University of Technology and co-founded Compass Health Centre with Dr Bruce Grant. [2] The qualification and co-founder statements are first-party claims and should be used only after the practice confirms that they remain current. The prior trust audit separately records the AHPCSA register entry as Michael Alan Wiggett, registration number A11590, but the underlying register source is a 2021 PDF rather than a live status lookup. [3]

### Practice

The practice name is **Compass Health Centre**. Its official contact page calls the premises Compass Health Centre and identifies the address, phone, email, WhatsApp contact, and opening hours. [4] The official Compass homepage also describes Compass Health Centre as being in the heart of Durban North on Adelaide Tambo Drive. [5]

The address is consistently published as **75 Adelaide Tambo Drive, Durban North, 4051, South Africa**. Compass often displays the variant **75 Adelaide Tambo (Kensington Drive), Durban North**. [4] [5] The official Chiro Durban contact page uses “75 Adelaide Tambo Drive” without the parenthetical road name. [6] Google Maps resolves the Compass short map link to **75 Adelaide Tambo Dr, Durban North, 4051, South Africa** and lists the separate practitioner and practice entities at that location. [7]

The primary telephone number is **031 563 1314**, stored for links as `+27 31 563 1314`. Compass publishes it on the contact page, practitioner profile, and homepage. [2] [4] [5] Chiro Durban publishes the same number. [6] Google Maps shows `+27 31 563 1314` for the practitioner listing. [1]

The public reception email is **reception@compasshc.co.za**. It is published by Compass on the contact page, practitioner profile, and homepage, and by Chiro Durban on its contact page. [2] [4] [5] [6]

The public WhatsApp number is **071 621 1924**, linked internationally as `https://wa.me/27716211924`. Compass publishes it on the contact page and footer. [4] Chiro Durban also links the same number. [6]

The official Compass contact page links the premises to a Google Maps short URL, `https://goo.gl/maps/84mwwNRPHnN2`. That link resolves to the street address and shows the nearby Google directory entries **Dr Michael Wiggett**, **Dr Bruce Grant**, **Caroline Hawkins**, and **Compass Health Centre** at the same address. [4] [7]

### Opening hours

The official Compass contact page publishes the following **practice** hours: Monday 08:00–17:00; Tuesday 07:00–17:00; Wednesday 08:00–17:00; Thursday 08:00–17:00; Friday 08:00–17:00; Saturday by appointment only; Sunday closed. [4]

Google Maps publishes different hours for the **Dr Michael Wiggett practitioner listing**: Monday 08:00–17:00; Tuesday 07:00–18:00; Wednesday 08:00–17:00; Thursday 08:00–18:00; Friday 07:00–17:00; Saturday 09:00–11:00; Sunday closed. Google’s retrieved page also flags a holiday-specific Wednesday and says hours might differ. [1]

The local project’s contact page currently hard-codes the Compass practice hours, including Tuesday 07:00–17:00, Friday 07:00–17:00, and Saturday by appointment only. [8] This is consistent with the official Compass contact page but not with the practitioner Google listing. Do not publish one set as both practice and practitioner hours until the practice confirms whether Google’s longer Tuesday/Thursday and Saturday hours are genuinely Dr Wiggett’s appointment availability. If the two entities have different hours, label them separately in the site copy and schema.

The Waze URL found in search results could not be used as evidence. Its fetched page returned “That location wasn’t found,” so it should not be cited or used as the source of opening hours. [9]

## Google map listing and entity relationship

Google’s public map search URL used by the local project resolves to the practitioner listing **Dr Michael Wiggett - Durban North Chiropractor**, not merely to a generic address. It shows the practitioner category, 5.0 rating from 172 reviews, the address, phone, `chiro.durban` website, Cliniko as the booking provider, and the public hours listed above. [1]

The Compass short map URL resolves to an address-level Google view that exposes four local directory entries at the premises. It shows **Compass Health Centre** as a medical clinic with 4.8 from 18 reviews in the limited directory view, alongside Dr Michael Wiggett and other practitioners. [7] The limited map view is enough to confirm the place and co-location, but it is not a substitute for an authenticated Google Business Profile audit. Ratings and review counts are volatile and should not be hard-coded into site content or schema.

The official Chiro Durban page links to the legacy Google Business Profile-style URL `https://dr-michael-wiggett-chiropractor.business.site/`, but that URL returned no extractable page content during this audit. [6] Treat it as a stale or unverified legacy reference. The Google Maps listing currently presents `chiro.durban` as the website, so the practice should check ownership and website fields in Google Business Profile and remove or update obsolete URLs.

The official Compass pages use `compasshc.co.za` for the practice entity, while the practitioner listing uses `chiro.durban`. This is a valid two-entity arrangement only if the two websites clearly cross-link and describe the relationship. The local project’s target domain `drmichaelwiggett.co.za` is a third possible web identity and must be made consistent with the Google practitioner listing before it is used as the listing website.

## Canonical and deployment audit

The local PHP project emits a self-referencing canonical URL for each route on `https://drmichaelwiggett.co.za`, with a trailing slash except for the root. The canonical is generated in `inc/site.php:75`. [10]

The local project also emits one shared `MedicalBusiness` JSON-LD object from `inc/site.php:81`. It uses the name **Dr Michael Wiggett Chiropractic**, the home-page URL `https://drmichaelwiggett.co.za/`, the telephone, email, and `PostalAddress` for 75 Adelaide Tambo Drive, Durban North, 4051, ZA. [10]

The local project’s sitemap lists the same `drmichaelwiggett.co.za` trailing-slash URLs and its robots file allows crawling and declares that sitemap. [11] [12] This is internally consistent within the local files.

The deployed `https://drmichaelwiggett.co.za/` currently returns only a “Compass HC / Dr Michael Wiggett / A new look is coming soon” page. It does not expose the local project’s page content, canonical tags, contact NAP, sitemap-linked routes, or JSON-LD in the fetched response. [13] This is a material deployment mismatch. Before asking Google to use `drmichaelwiggett.co.za` as the practitioner listing website, deploy the intended site at that domain, verify that the canonical URLs return 200 status, and confirm that the production HTML contains the audited NAP and schema.

The canonical recommendation is to choose one primary practitioner site. If `drmichaelwiggett.co.za` is the intended long-term site, use it as the practitioner entity’s `url`, keep its self-referencing canonicals, redirect or retire duplicate practitioner pages on `chiro.durban`, and update Google Business Profile to the final URL. Keep `compasshc.co.za` as the practice entity’s canonical URL. If the practice instead intends `chiro.durban` to remain the primary practitioner site, do not publish competing canonical signals from an undeployed `drmichaelwiggett.co.za`; point the listing and practitioner identity to the site that actually serves the full content.

Google describes `rel="canonical"`, redirects, sitemap inclusion, and HTTPS as signals rather than absolute rules. It recommends that the canonical page be the representative version and that sites validate structured data and use URL Inspection after deployment. [14] The local project’s aliases also expose legacy `.php` paths, so production should either redirect those paths to the trailing-slash routes or ensure that they are not independently indexed with duplicate content. [15]

## Structured-data recommendations

### Use a stable entity graph

Replace the current single generic `MedicalBusiness` object with a small, connected JSON-LD graph. The same graph can be rendered site-wide, with page-specific additions where needed.

1. Use `@type: "Chiropractor"` for the practitioner service entity if the deployed schema validator accepts it as a Schema.org subtype of `MedicalBusiness`. Give it the exact public name selected for the practitioner site, such as **Dr Michael Wiggett Chiropractic** or **Dr Michael Wiggett - Durban North Chiropractor**. Do not alternate between those names across the site and Google listing without a business reason.
2. Use a separate `MedicalClinic` or appropriate `MedicalBusiness` entity for **Compass Health Centre** only when the page is about the shared clinic. Give it `url: https://www.compasshc.co.za/` and link it to the practitioner entity with `parentOrganization` or `containedInPlace` as appropriate to the actual relationship. Avoid claiming that the clinic and practitioner are the same legal entity unless the practice confirms that.
3. Add a `Person` node for **Dr Michael Wiggett**, with `jobTitle: "Chiropractor"`, a profile-page `url`, and `worksFor` pointing to Compass Health Centre. Add `sameAs` only for profiles the practice controls or has verified, such as the official Compass profile or controlled social accounts. Do not add unverified directories or the stale business.site URL as `sameAs`.
4. Add a shared `PostalAddress` node with `streetAddress: "75 Adelaide Tambo Drive"`, `addressLocality: "Durban North"`, `postalCode: "4051"`, and `addressCountry: "ZA"`. Keep the parenthetical “Kensington Drive” as visible user-facing clarification only if the practice confirms it is a current alternative name. Use one normalized street form in schema and NAP citations.
5. Add `telephone: "+27315631314"`, `email: "reception@compasshc.co.za"`, the canonical `url`, a controlled `image` URL, and the official Google Maps URL or a stable map link in `hasMap`. Prefer the official Compass short map URL for the clinic entity and the verified Google practitioner listing URL for the practitioner entity once the practice can copy it from its Business Profile.

Google’s Local Business documentation supports properties such as `name`, `address`, `geo`, `url`, `telephone`, `image`, `openingHoursSpecification`, and `hasMap`, and recommends validation through the Rich Results Test and URL Inspection. [16] The page notes that structured data can help Google understand business details but does not guarantee a particular search appearance. [16]

### Hours and booking data

Add `openingHoursSpecification` only after the practice confirms whether the hours are for Compass as a whole or Dr Wiggett’s own bookable appointments. Encode Monday–Friday ranges separately where needed. Do not encode “by appointment only” as ordinary open hours unless the practice supplies a supported representation and agrees with the wording. A `Schedule` or visible appointment note may be more accurate than inventing Saturday opening times.

Keep the Cliniko booking URL as a visible booking link. The official Compass profile links to Cliniko without the practitioner query parameter, while the local project and Chiro Durban use the practitioner-specific URL with `practitioner_id=98905`. [2] [6] [10] Confirm that the parameter still selects Dr Wiggett before publishing it in `potentialAction` or page links. A booking link indicates an appointment route; it does not establish completed bookings or a reviewable result.

### Reviews, ratings, and medical claims

Do not add `aggregateRating` or `review` JSON-LD to the local project merely because Google Maps displays ratings. The site does not currently host a verified review dataset, and Google’s public map ratings are not automatically eligible for republishing as first-party review markup. The prior trust audit found no authorised review copy in the project. [17]

Do not use `sameAs` to merge the practitioner and Compass listings unless the practice confirms ownership and the identity relationship. Do not mark up treatment claims such as “cure,” “100% capacity,” “prevent problems,” or guaranteed relief. Those phrases remain in legacy local-project copy and were already flagged in the FAQ and trust audits as unsuitable outcome claims. [17] [18]

### Page-level markup

Keep one canonical URL and one primary entity per indexable page. Add `BreadcrumbList` to interior pages if the visible breadcrumb remains present. Add `WebSite` and `WebPage` nodes only when they are connected to the main business/person graph and accurately identify the page URL. Use `MedicalWebPage` only for genuinely educational health content and keep the page’s medical disclaimer visible.

The contact page is the strongest page for the address, telephone, email, hours, and map link. The practitioner profile page should carry the `Person` and practitioner-service relationships. The homepage can carry the connected graph. Treatment and condition pages should identify their `WebPage` and `about` subject without pretending that each condition page is a separate local business.

## Local SEO implementation priorities

1. **Resolve production identity first.** Deploy the intended site to `drmichaelwiggett.co.za` or select `chiro.durban` as the canonical practitioner site. Do not send Google to a “coming soon” domain if the listing website is meant to support local search conversion. [13]
2. **Normalize NAP.** Use `Dr Michael Wiggett Chiropractic` for the practitioner site and `Compass Health Centre` for the clinic site. Use `75 Adelaide Tambo Drive, Durban North, 4051, South Africa`, `031 563 1314`, and `reception@compasshc.co.za` in visible contact blocks, footer, schema, and map/profile records. [2] [4] [6] [7]
3. **Resolve hours by entity.** Ask the practice to confirm the practitioner’s actual bookable hours against the Compass practice hours and Google listing. Update the website, Google Business Profile, and schema together. [1] [4]
4. **Audit Google Business Profile ownership.** Confirm the exact listing name, primary category, address pin, service area, website, booking link, phone, hours, photos, and duplicate Compass/practitioner records. Retire stale `business.site` references if they are no longer controlled. [1] [6]
5. **Deploy connected JSON-LD.** Use a practitioner, person, and clinic graph with stable `@id` values, exact visible NAP, verified `sameAs`, and confirmed hours. Validate with Google’s Rich Results Test and URL Inspection after deployment. [16]
6. **Keep medical and review content factual.** Remove or rewrite unverified outcome language from local landing pages. Do not publish ratings, testimonials, or patient health stories as structured data without practice-held source and permission records. [17] [18]
7. **Check technical indexability.** Confirm that the production canonical URLs return 200, legacy `.php` routes redirect to the chosen trailing-slash URLs, `robots.txt` permits the public pages, and the sitemap contains only canonical URLs. [11] [12] [14] [15]

## Audit files reviewed

The local audit reviewed `inc/site.php`, `inc/info-pack.php`, `public/index.php`, `public/sitemap.xml`, `public/robots.txt`, `SOURCE-NOTES.md`, `TODO.md`, and the earlier notes `research/01-tracking.md`, `research/02-trust.md`, and `research/03-faq.md`. The local files were not edited. The current source already has visible NAP constants, route canonicals, a sitemap, robots directives, a map link, contact page hours, and one `MedicalBusiness` JSON-LD block. [8] [10] [11] [12]

The main local implementation gaps are the shared generic schema, absent practitioner/clinic entity separation, no visible `geo` or `hasMap` in the current JSON-LD, no `openingHoursSpecification`, no stable `@id` graph, and the unresolved difference between the local hours and Google’s practitioner hours. The largest production gap is that the public canonical domain currently serves a coming-soon page instead of the audited project. [10] [13]

## References

[1]: https://www.google.com/maps/search/?api=1&query=Dr+Michael+Wiggett+Chiropractor+75+Adelaide+Tambo+Drive+Durban+North "Google Maps practitioner listing"
[2]: https://www.compasshc.co.za/about-us/michael-wigget/ "Dr Michael Wiggett – Compass Health Centre"
[3]: https://ahpcsa.co.za/wp-content/uploads/2021/09/CHIROPRACTIC-1.pdf "AHPCSA chiropractic register"
[4]: https://www.compasshc.co.za/contact-us/ "Compass Health Centre contact page"
[5]: https://www.compasshc.co.za/ "Compass Health Centre homepage"
[6]: https://www.chiro.durban/contact.php "Chiro Durban contact page"
[7]: https://goo.gl/maps/84mwwNRPHnN2 "Compass Health Centre Google Maps address link"
[8]: /home/ubuntu/drwiggett/public/index.php "Local project route and contact implementation"
[9]: https://www.waze.com/live-map/directions/za/kzn/durban-north/compass-health-centre?to=place.ChIJWy5c3qYH9x4Rg8Cq5j7quiY "Waze Compass Health Centre URL"
[10]: /home/ubuntu/drwiggett/inc/site.php "Local project shared SEO and schema implementation"
[11]: /home/ubuntu/drwiggett/public/sitemap.xml "Local project sitemap"
[12]: /home/ubuntu/drwiggett/public/robots.txt "Local project robots file"
[13]: https://drmichaelwiggett.co.za/ "Deployed Dr Michael Wiggett domain"
[14]: https://developers.google.com/search/docs/crawling-indexing/canonicalization "Google Search Central: What is canonicalization"
[15]: /home/ubuntu/drwiggett/public/index.php "Local project route aliases"
[16]: https://developers.google.com/search/docs/appearance/structured-data/local-business "Google Search Central: Local business structured data"
[17]: /home/ubuntu/drwiggett/research/02-trust.md "Prior verified trust content audit"
[18]: /home/ubuntu/drwiggett/research/03-faq.md "Prior chiropractic FAQ notes"
