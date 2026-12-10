# Verified trust content audit

**Site audited:** `/home/ubuntu/drwiggett`  
**Audit date:** 2026-12-10  
**Source site:** [Chiro Durban](https://www.chiro.durban/)  
**Purpose:** Identify trust content that can be added from verified evidence. This audit does not create reviews, medical outcomes, qualifications, registration details, or image permissions that are not supported by a source.

The project can add a short practitioner profile, a registration reference, a clear clinic identity block, source-image provenance, and a more specific privacy notice. The safest wording is factual and narrow. Avoid claims such as “best”, “leading”, “guaranteed”, “cure”, “100% capacity”, or patient success rates. Those phrases appear in legacy marketing or treatment copy, but they are not suitable as verified trust evidence.

## Qualifications and registration

### Verified facts that can be used

- The official Allied Health Professions Council of South Africa (AHPCSA) published chiropractic register lists **Dr Michael Alan Wiggett**, registration number **A11590**, under **Chiropractic**. The source is a Council-hosted PDF register. [1]
- The clinic’s current practitioner profile states that Dr Michael Wiggett **qualified in 2014 from the Durban University of Technology**. The same profile says he later pursued study in pain management, strapping, Dynamic Tape and Kinesiotape. [2]
- The Compass profile says Dr Wiggett began working at Northwood Sports Medical Centre in Durban North and has been involved with named sporting teams. It also says he co-founded Compass Health Centre with Dr Bruce Grant. These are first-party clinic claims and can be used only if the practice confirms that the wording remains current. [2]

### Safe content wording

> **Dr Michael Wiggett, Chiropractor**  
> Qualified in 2014 from Durban University of Technology. Listed in the AHPCSA chiropractic register as Michael Alan Wiggett, registration number A11590.

The registration wording should link directly to the AHPCSA register PDF and should not imply that the PDF is a live, real-time registration lookup. The register source retrieved for this audit is the Council-hosted 2021 PDF. The practice should confirm that the registration number and status remain current before publishing a “currently registered” claim.

Do not add a degree abbreviation, postgraduate title, “specialist” label, BHF practice number, awards, or memberships unless the practice supplies the exact credential and the relevant register or issuing body supports it. AHPCSA’s public FAQ says that registered qualifications and the AHPCSA registration number may be displayed, while non-registered qualifications and unlawful health or curative claims may not be presented as professional credentials. [3]

### Current project gap

The project currently identifies Dr Wiggett as a chiropractor but does not display a qualification, AHPCSA number, or linked professional-register evidence. The public site also contains broad treatment language, including claims about relieving pain quickly and preventing future problems. Those statements are not needed for identity trust and should not be repurposed as proof of outcomes.

## Clinic identity and contact details

### Verified facts that can be used

- Compass Health Centre identifies the practice as **Compass Health Centre** and places it at **75 Adelaide Tambo (Kensington Drive), Durban North**. [2] [4]
- Compass publishes the practice telephone number **031 563 1314**, email **reception@compasshc.co.za**, WhatsApp number **071 621 1924**, and opening hours. [2] [4]
- The source Chiro Durban site uses the same street address, phone number, email, and WhatsApp details in its contact and footer content. [5]
- Compass’s practitioner profile says Dr Wiggett co-founded Compass Health Centre with Dr Bruce Grant. This is appropriate for an “about the practice” sentence if the practice approves the current wording. [2]

### Safe content wording

> **Practice location**  
> Dr Michael Wiggett consults at Compass Health Centre, 75 Adelaide Tambo Drive (also shown by Compass as Kensington Drive), Durban North, 4051.  
> Phone: 031 563 1314 · Email: reception@compasshc.co.za

The two street-name forms are present in the clinic’s own pages. For consistency, the practice should choose the form used on its current signage, lease, Google Business Profile, and booking system. Do not describe the premises as a hospital, institute, or medical centre unless the practice has approved that identity and the wording is legally appropriate. The HPCSA ethical rules restrict practice names that could imply an association with a hospital, clinic, or institute. [6]

A trust block can link to the Compass profile, contact page, and Cliniko booking page. A booking link proves only that the provider offers an appointment route. It does not prove an appointment occurred, a treatment result, or a completed patient relationship.

## Source imagery and image provenance

### Verified facts that can be used

- The source gallery publishes 16 image URLs in the form `https://www.chiro.durban/assets/img/main/DrMichaelWiggett-01.jpg` through `DrMichaelWiggett-16.jpg`. The gallery page labels them with captions such as chiropractor in Durban North, treatment, and practice imagery. [7]
- The project’s `SOURCE-NOTES.md` records that the same 16 original JPEGs were copied locally under `public/assets/source-gallery/`. The local files are used throughout the PHP site. [8]
- The source site also publishes `ChiroLogo.jpg` and `favicon.ico`; the project notes record local copies under `public/assets/brand/`. [8]

### Safe use

Use the local copies only as source-site imagery with a confirmed permission or transfer of rights from the practice. The source URL establishes provenance. It does not, by itself, establish that the project has a separate licence to crop, retouch, redistribute, or use the images on a new domain.

Recommended internal image register for each asset:

- original source URL;
- local filename;
- photographer or supplier, if known;
- permission or licence record;
- date and scope of approval;
- whether identifiable patients or staff appear;
- approved alt text and caption;
- whether the image may be used in advertising, social media, or only on the website.

Do not describe an image as a patient result, “before and after”, or proof that a condition was treated unless the practice has documented the underlying facts and the image consent covers that use. Several legacy gallery captions use condition and outcome-oriented wording, including “sciatica cure” and “best chiropractor in Durban”. Those captions are not verified evidence and should not be carried into trust content.

## Privacy notice and consent content

### Existing verified material

The source POPI manual identifies **Dr Michael Wiggett** as the responsible party and names Dr Michael Wiggett as Information Officer. It gives `michael@compasshc.co.za` and `+27 31 563 1314` as contact details for the Information Officer. [9]

The current project’s free-info-pack form collects first name, surname, email, optional cell number, and an interest selection. Its checkbox says that the practice may keep the details to send the info pack and follow up on the enquiry. The server creates an encrypted link that expires after seven days and asks the visitor to confirm the original email address before downloading. These implementation facts are visible in `inc/info-pack.php` and `inc/site.php`.

The current project legal page says that customer information will be used as directed, that personally identifiable information will not be disclosed to third parties without permission, and that aggregated statistical information may be shared with business partners. It does not name the data controller in a visitor-facing way, explain the info-pack email flow, state retention periods, list service providers, explain the health-information risk of the interest field, or provide a clear method for withdrawal, access, correction, or deletion. The prior tracking audit also found no analytics or consent-management implementation in the project. [10]

### Privacy content that can be added without inventing operational facts

A revised notice can state the purposes that are already visible in the implementation:

> The practice collects the details submitted on the free-info-pack form to send the requested information pack and respond to the enquiry. The form may collect a name, email address, optional cell number, and the visitor’s selected topic. The requested link is time-limited and email-bound.

It can also identify the responsible party and privacy contact using the POPI manual:

> Responsible party: Dr Michael Wiggett. Information Officer: Dr Michael Wiggett. Privacy contact: michael@compasshc.co.za; +27 31 563 1314.

The practice should approve the exact notice before publication. It must fill in operational details that are not established by the current project, including the email provider, hosting/database storage, Cliniko processing relationship, retention periods, deletion workflow, cross-border transfers, security incident process, and any marketing opt-in. Do not claim that data is never shared or never stored when the form necessarily sends information by email and the server creates a temporary token.

The Information Regulator’s privacy notice is a useful structure for the missing sections. It explains purposes, collection routes, security, data-subject rights, withdrawal of consent, sharing conditions, retention, correction/deletion, and complaint routes. [11] Use it as a content checklist, not as proof of this practice’s own processing arrangements.

Keep the current requested-service consent separate from any optional marketing consent. A request for an info pack is not blanket consent for newsletters, advertising, analytics, or remarketing. The project’s existing checkbox should not be relabelled as a general marketing opt-in without a practice-approved purpose and withdrawal route.

## Testimonials, reviews, and patient stories

### What is verified

The source site contains a disclaimer stating that testimonials apply only to the individuals depicted, cannot be guaranteed, and should not be considered typical. [5] The local project contains no testimonial text, review feed, patient quote, review count, or outcome dataset. The public Compass “Shockwave Therapy Testimonials” URL retrieved for this audit currently shows only a page heading and contact details, not usable review copy. [12]

No review or medical outcome should be added from search snippets, social-media previews, or a third-party directory. Do not write a patient quote, star rating, “patients say” statement, recovery timeline, pain score, or success percentage unless the practice supplies the original review and evidence that its use is authorised.

### Safe handling standard if the practice later supplies testimonials

1. Obtain written permission from the patient for the exact quote, name or pseudonym, image, condition reference, publication channels, and duration of use.
2. Do not publish a patient’s diagnosis, treatment detail, photograph, or identifiable story merely because the person posted it publicly elsewhere. Treat health information and identifiable patient stories as private unless the practice has documented consent for this use.
3. Preserve the original wording. Do not edit a quote in a way that changes its meaning or turns a personal experience into a clinical claim.
4. Attribute only what is authorised. “First name and last initial”, “initials”, or “anonymous patient” should be used only with the patient’s approval.
5. Remove or update the item when consent is withdrawn, the patient asks for removal, or the practice can no longer support the description.
6. Do not present one person’s experience as typical, guaranteed, or evidence that treatment will work for another person. Do not pair a quote with “cure”, “guaranteed relief”, “works every time”, “best”, or a numerical success claim.
7. Do not solicit or filter reviews in a way that creates a misleadingly positive picture. If a review platform is linked, link to the platform rather than reproducing unverified ratings on the site.
8. Keep testimonials separate from clinical advice. A public reply to a review should not confirm that the reviewer is a patient, disclose a condition, or provide medical advice.

AHPCSA guidance says professional notices must not be unprofessional, untruthful, deceptive, or misleading, and must not make unlawful health or curative claims. Its ethics material also describes patient protection from misleading promotion and says patient confidentiality applies online. [3] [13] These rules make a factual practitioner profile and clinic identity safer trust content than outcome-led testimonials.

## Content that is ready, conditional, or blocked

### Ready after practice confirmation

- Dr Michael Wiggett’s name and profession.
- Qualification year and institution: qualified in 2014 from Durban University of Technology, sourced from Compass. [2]
- AHPCSA chiropractic registration number A11590, linked to the Council-hosted register. [1]
- Compass Health Centre identity, address, phone, email, and opening hours, cross-checked against Compass pages and the source site. [2] [4] [5]
- A source-image note or gallery credit identifying the images as supplied from the Chiro Durban source gallery, subject to written image-use permission.
- A privacy contact block naming Dr Michael Wiggett as Information Officer, using the contact details in the POPI manual. [9]

### Conditional on documents or current confirmation

- “Currently registered” status, because the register source retrieved is a published PDF rather than a live lookup.
- Any qualification abbreviation, postgraduate qualification, specialist field, award, association membership, practice number, or insurance claim.
- Co-founder, team, sporting-team, pain-management, Dynamic Tape, or Kinesiotape statements if the practice wants them presented as current biography.
- Patient or staff photography, image captions that identify people, and any cropping or reuse of the 16 source images.
- Cliniko, email-provider, database, hosting, retention, security, cross-border-transfer, and deletion statements in the privacy notice.
- Any patient testimonial, review, star rating, case study, before/after image, outcome statement, or review-platform embed.

### Do not add from the evidence reviewed

- Invented reviews or quotations.
- Medical outcomes, recovery times, pain-relief guarantees, cure claims, prevention claims, or success percentages.
- “Best chiropractor”, “leading”, “top-rated”, “specialist”, or comparative superiority claims without specific, current, independently supportable evidence and professional approval.
- A claim that the source gallery proves patient results.
- A claim that a public review or social post gives permission to reuse a patient’s health story or image.
- A claim that the site collects no personal information, never shares information, or uses no third-party processing unless the practice documents the full data flow.

## References

[1]: https://ahpcsa.co.za/wp-content/uploads/2021/09/CHIROPRACTIC-1.pdf "AHPCSA chiropractic register"
[2]: https://www.compasshc.co.za/about-us/michael-wigget/ "Dr Michael Wiggett – Compass Health Centre"
[3]: https://ahpcsa.co.za/faqs/ "AHPCSA FAQs: Advertising and Council registration"
[4]: https://www.compasshc.co.za/contact-us/ "Compass Health Centre contact page"
[5]: https://www.chiro.durban/ "Chiro Durban source homepage and legal disclaimer"
[6]: https://www.hpcsa.co.za/api/website?filename=1737019321843_ETHICAL_RULES_OF_CONDUCT_FOR_REGISTERED_HEALTH_PRACTITIONERS.pdf "HPCSA Ethical Rules of Conduct for Registered Health Practitioners"
[7]: https://www.chiro.durban/our-gallery.php "Chiro Durban source gallery"
[8]: /home/ubuntu/drwiggett/SOURCE-NOTES.md "Project source asset notes"
[9]: https://www.chiro.durban/assets/POPI_MANUAL.pdf "Dr Michael Wiggett POPI and PAIA manual"
[10]: /home/ubuntu/drwiggett/research/01-tracking.md "Project conversion tracking and privacy audit"
[11]: https://inforegulator.org.za/privacy-notice/ "Information Regulator privacy notice"
[12]: https://www.compasshc.co.za/services/shockwave-therapy/shockwave-therapy-testimonials/ "Compass Health Centre shockwave testimonials page"
[13]: https://ahpcsa.co.za/wp-content/uploads/2015/10/39531_18-12_NationalGovernment-1.pdf "AHPCSA Code of Ethics and Guidelines for Making Professional Services Known"
