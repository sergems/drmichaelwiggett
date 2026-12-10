# Treatment-page expansion audit

The condition section currently has one generic route template rather than condition-specific content. `public/index.php:59-60` derives a title from the slug, repeats the same “foundations” paragraph, offers a free info-pack CTA, and repeats the same full-examination and tailored-plan copy for every condition. The route does not currently provide condition-specific symptoms, likely causes, treatment boundaries, self-management information, or escalation guidance. This is a safe starting point for expansion only if each page adds verified context and keeps the practice’s role limited to assessment, explanation, and an appropriate next step.

## Current route and content audit

`public/manus-routes.json` exposes `/conditions/:condition/`. Legacy `.php` aliases in `public/index.php:13-14` already map to lower back pain, upper back pain and neck pain, sciatica, headaches and migraines, frozen shoulder, and shoulder pain, among other topics. `inc/site.php:97` lists 16 condition labels, and `public/sitemap.xml:11-26` publishes all 16 condition URLs.

The six requested topics are therefore partly present:

- Back pain is represented by `/conditions/lower-back-pain/` and the legacy `/lower-back-pain.php` alias.
- Neck pain is bundled into `/conditions/upper-back-pain-and-neck-pain/` and `/upper-back-pain-and-neck-pain.php`.
- Headaches are bundled with migraines at `/conditions/headaches-and-migraines/` and `/headaches-migraines.php`.
- Sciatica has `/conditions/sciatica/` and `/sciatica.php`.
- Shoulder pain has `/conditions/shoulder-pain/` and `/shoulder-pain.php`; frozen shoulder is also a separate existing topic.
- Sports injuries do not have a condition route. The current site mentions tennis elbow and sports-field injuries in general treatment copy, but no dedicated sports-injury page exists.

The current page title is generated from the URL slug. That produces awkward or medically imprecise presentation such as “Headaches And Migraines treatment” and “Upper Back Pain And Neck Pain treatment.” It also makes the page’s wording depend on URL syntax rather than an approved editorial title. Use an explicit content record for each page with an approved title, short description, symptoms scope, treatment scope, safety copy, internal links, and canonical slug.

The homepage and chiropractic-treatment page make claims that should not be copied into the new pages without clinical review. These include “remove the cause of your problem,” “correct the body so it can function at 100% capacity,” “prevent problems in the future,” “Any person can benefit from chiropractic adjustments,” and “relieve you of any pain ... as quickly as possible.” They are stronger than the source evidence gathered for this audit and may promise an outcome. The legal page already says the content is informational, not advice, and should not be used to self-diagnose or self-treat. Keep that boundary visible on the condition pages. [1]

## Recommended route architecture

Use one shared information architecture with six clearly differentiated pages. The safest migration is to keep existing public URLs where they already match a useful search topic, add redirects only when a new canonical is approved, and retain legacy `.php` aliases as redirects rather than creating duplicate indexable pages.

1. **Back pain:** retain `/conditions/lower-back-pain/` as the stable route if preserving existing URLs is the priority. Give it the visible title “Lower back pain” and use “back pain” naturally in the description. If the practice wants the broader `/conditions/back-pain/` canonical, redirect the old route and update the sitemap, internal links, canonicals, and metadata together.
2. **Neck pain:** split the current combined route into `/conditions/neck-pain/`. Keep `/conditions/upper-back-pain-and-neck-pain/` as a redirect or a clearly labelled “upper back and neck pain” page only if the practice has approved content for both regions. Do not silently turn a combined URL into a neck-only page.
3. **Headaches:** retain `/conditions/headaches-and-migraines/` unless the practice approves a separate `/conditions/headaches/` page. The page must describe headaches as a symptom group and must not imply that a headache is caused by the neck or can be treated by chiropractic care without assessment.
4. **Sciatica:** retain `/conditions/sciatica/`. It has a distinct clinical definition and safety profile, so it should not be merged into a generic back-pain page.
5. **Shoulder pain:** retain `/conditions/shoulder-pain/`. Cross-link to `/conditions/frozen-shoulder/` only as a related topic, not as a synonym. The shoulder page should explain that different causes need different assessment and may require medical or specialist care.
6. **Sports injuries:** add `/conditions/sports-injuries/`. Use a broad, non-diagnostic page for sprains, strains, overuse complaints, and return-to-activity questions. Do not imply that every sports injury is appropriate for chiropractic treatment, and do not publish return-to-play timelines without a named injury and approved clinical source.

## Shared page pattern

Each page should use the same order so visitors can compare topics without confusing the conditions:

1. **What the page covers.** Define the symptom or injury in plain language. Say that similar symptoms can have different causes.
2. **What a first visit involves.** Preserve the practice’s verified promise of a full examination and report of findings, but state that the visit is to understand the person’s presentation and decide whether care at the practice is appropriate. Do not promise a diagnosis, a specific adjustment, imaging, or a result.
3. **What care may involve.** Describe only services the practice has approved and can provide. Use conditional language such as “may discuss” and “if appropriate.” For low back pain and sciatica, NICE supports manual therapy only as part of a package that includes exercise; do not present spinal manipulation as a stand-alone cure or universal treatment. [2]
4. **What people can do while arranging care.** Keep this general and source-faithful: continue normal activity as tolerated where appropriate, avoid prolonged bed rest for back or sciatica, and seek advice about medicines from a pharmacist or doctor. Do not prescribe medication, exercises, stretches, or return-to-sport plans from a marketing page. [2] [3] [4]
5. **When to seek other care urgently.** Add a short, visible “Get urgent medical help” block tailored to the topic. Use local emergency wording and the practice’s approved South African contact pathway rather than copying NHS numbers. The content should route symptoms, not diagnose them.
6. **Next step.** Keep the existing appointment and contact CTAs. A free info pack can remain a secondary CTA, but it should not be framed as treatment advice.

Use an explicit “This page does not replace an examination” line only where it clarifies the page’s purpose. Avoid a large generic disclaimer that interrupts the page. The existing legal/disclaimer content can remain the formal site-wide boundary. [1]

## Page briefs grounded in the sources

### Back pain

**Page purpose:** Explain that back pain has many possible causes and commonly improves over time, while giving visitors a reason to seek assessment when symptoms persist, restrict daily activity, or change.

**Safe content:** The NHS describes back pain as common, often related to a strain, and sometimes associated with conditions such as a slipped disc or sciatica. It also notes that serious causes are rare. Use this as a neutral explanation, not a diagnosis. [3]

**Practice-specific section:** Explain that the clinician can take a history, examine movement and relevant neurological signs, discuss findings, and advise whether chiropractic care is appropriate or whether referral is needed. Do not say the examination will “find the cause” in every case.

**Self-management wording:** Keep active and continue ordinary activities as tolerated; avoid long periods in bed. NICE recommends tailored self-management information and normal activity, and recommends considering exercise. [2] [3]

**Safety block:** Direct urgent medical review for rapidly worsening or severe sudden pain, fever or feeling unwell, pain after a serious accident, weakness or numbness in both legs, numbness around the genitals or anus, or new bladder/bowel changes. These are source-supported escalation signs. [3]

**Internal links:** Link to sciatica for leg-dominant nerve symptoms, and to slipped disc only as a separate existing topic. Avoid using “pinched nerve” and “sciatica” interchangeably.

### Neck pain

**Page purpose:** Replace the current combined upper-back/neck label with a page that covers neck pain and stiffness without assuming a specific spinal diagnosis.

**Safe content:** Neck pain may include stiffness and reduced movement. NHS guidance on whiplash describes delayed neck pain, stiffness, headaches, and shoulder/arm symptoms after sudden movement; NHS guidance on cervical spondylosis describes intermittent neck/shoulder pain or stiffness and headaches that often start at the back of the neck. Present these as examples of patterns, not a way for visitors to self-diagnose. [5] [6]

**Practice-specific section:** Describe assessment of neck movement, associated shoulder/arm symptoms, and neurological warning signs. Do not claim that posture, a “misalignment,” or a single joint is the cause without examination.

**Self-management wording:** Use approved, general wording about keeping usual activities going as tolerated and seeking advice before exercises if symptoms followed trauma or include neurological symptoms. Do not add neck manipulation instructions or home exercises unless supplied and clinically approved.

**Safety block:** Escalate sudden severe or rapidly worsening pain, limb heaviness or weakness, pins and needles with neck/arm pain, walking problems, new bladder/bowel problems, loss of coordination, or symptoms after a significant injury. [5] [6]

**Internal links:** Link to headaches only as a related symptom page and to shoulder pain for arm/shoulder symptoms. Make clear that a headache with neurological or systemic warning signs needs urgent medical care.

### Headaches

**Page purpose:** Treat “headaches” as a symptom page, not a chiropractic diagnosis page. Keep migraine in the URL only if the practice is prepared to publish migraine-specific, medically reviewed material.

**Safe content:** Headaches can last from 30 minutes to several days, and common contributors include illness, stress, dehydration, missed meals, eye strain, alcohol, and medication overuse. The source also distinguishes migraine and cluster headache as possible causes of severe headaches. [7] Do not state that headaches originate from the neck or that chiropractic treatment will relieve migraines.

**Practice-specific section:** Say that an examination can help decide whether the presentation appears suitable for care at the practice or needs medical assessment. Do not promise that an examination can identify every headache cause.

**Self-management wording:** Use only general source-backed advice such as hydration, regular meals, rest when unwell, and a headache diary. Medication wording should direct readers to a pharmacist or doctor, especially for frequent headaches or repeated painkiller use. [7]

**Safety block:** Direct emergency care for a sudden, extremely painful headache; weakness or numbness; speech, balance, walking, memory, or vision problems; confusion or drowsiness; seizure; recent head injury; or high fever with a stiff neck or light sensitivity. [7]

**Internal links:** Link to neck pain as a related topic, not as a claimed cause. Avoid “headache treatment” phrasing that implies the practice treats all headache types.

### Sciatica

**Page purpose:** Give sciatica its own page and distinguish it from back pain alone.

**Safe content:** The NHS defines sciatica as irritation or compression of the sciatic nerve. Typical symptoms affect the buttock and back of one leg and may include sharp or burning pain, tingling, numbness, or weakness. Symptoms may worsen with movement, sneezing, or coughing. [4]

**Practice-specific section:** State that the first visit is an assessment of the person’s symptoms and function. Avoid calling sciatica a “trapped nerve” as a definitive diagnosis unless a clinician has made that diagnosis; the NHS uses “irritated or compressed” in its definition. [4]

**Treatment wording:** NICE recommends self-management, exercise, and consideration of manual therapy only within a package that includes exercise. Frame the practice’s role as discussing appropriate options after assessment, with referral where needed. Do not claim that an adjustment will release, decompress, or cure the nerve. [2]

**Self-management wording:** Encourage ordinary activity and gentle movement as tolerated, rather than prolonged sitting or lying. Avoid medication recommendations beyond referral to a pharmacist or doctor; NICE notes limited benefit and potential harms for some medicines used for sciatica. [2] [4]

**Safety block:** Urgent hospital care is indicated for sciatica on both sides, severe or worsening weakness/numbness in both legs, numbness around or under the genitals or anus, or new difficulty controlling urine or stool. [4]

**Internal links:** Link to back pain and slipped disc. Do not use “sciatica cure” in image alt text, headings, metadata, or internal anchor text; the current gallery contains that unsupported phrase and it should be removed or rewritten during content cleanup. [1]

### Shoulder pain

**Page purpose:** Explain that shoulder pain is a symptom with several possible causes and that severe, post-traumatic, or neurologic presentations may need urgent assessment.

**Safe content:** NHS guidance recommends keeping the shoulder gently moving, avoiding complete disuse, and seeking medical help if pain does not begin improving after two weeks or movement is very difficult. It lists possible causes including frozen shoulder, arthritis, tendon problems, bursitis, instability, fracture, dislocation, and tendon rupture. Present these as examples, not a self-diagnosis table copied into the page. [8]

**Practice-specific section:** Describe an examination of shoulder movement and related neck/arm symptoms. Say that further tests or referral may be needed depending on the findings. Do not suggest that every shoulder problem is a joint restriction suitable for manipulation.

**Self-management wording:** Keep to gentle movement and avoiding activities that clearly worsen symptoms. Avoid prescribing a six-to-eight-week exercise plan unless the practice has an approved clinician-authored programme. [8]

**Safety block:** Escalate sudden or very severe pain, inability to move the arm, deformity or marked swelling, persistent pins and needles or loss of feeling, a hot or cold limb, injury-related pain, severe pain in both shoulders, or fever/feeling unwell. [8]

**Internal links:** Link to frozen shoulder as a separate topic and to neck pain where symptoms may overlap. Do not present “frozen shoulder” as the default explanation for shoulder pain.

### Sports injuries

**Page purpose:** Add a broad triage and recovery page for people who have pain after sport, while avoiding a claim that the practice treats every acute injury.

**Safe content:** NHS guidance defines sprains as torn or twisted ligaments and strains as overstretched or torn muscle. Common signs include pain, tenderness, weakness, swelling, bruising, reduced normal use, and muscle spasm. [9] The page should distinguish acute injury from gradual overuse and ask visitors to describe the body region and mechanism of injury.

**Practice-specific section:** State that the practice can discuss an injury after an assessment and can advise whether chiropractic care is appropriate. Make a clear referral pathway for suspected fracture, dislocation, major tendon injury, concussion, or severe neurovascular symptoms. Do not promise faster healing, injury prevention, or a return-to-play date.

**Self-management wording:** For the first two or three days after a sprain or strain, the NHS source describes protection, rest from the provoking activity, ice, compression, and elevation. Once pain no longer prevents movement, gentle movement can help prevent stiffness. Treat this as general public guidance, not a personalised rehabilitation protocol. [9]

**Return-to-sport wording:** Do not publish a universal timeline. The NHS notes that most sprains and strains feel better after two weeks, strenuous exercise may need to be avoided for up to eight weeks, and severe injuries can take months. These ranges vary by injury and should not be turned into a promise. [9]

**Safety block:** Emergency care is needed after a crack, deformity, numbness/tingling, or blue/grey/cold skin. Urgent review is appropriate for severe or worsening pain, substantial swelling/bruising, inability to bear weight, marked stiffness, lack of improvement, or feverish illness. [9]

**Internal links:** Link to shoulder pain, back pain, neck pain, and tennis elbow only when the page copy makes the body-region relationship clear. Add a separate concussion/head-injury route only if the practice has an approved clinical source and referral policy; do not fold head injury into a general sports-injury marketing page.

## Editorial and safety rules for all six pages

Use “may,” “can,” and “if appropriate” for treatment options. Avoid “cure,” “fix,” “remove the cause,” “realign,” “restore to 100%,” “prevent recurrence,” “guaranteed,” “natural alternative,” and “any person can benefit.” The current site’s “avoiding medication and prescriptions straight away” language should not be reframed as a recommendation to avoid medical care. A page should direct a visitor to a doctor, emergency service, pharmacist, or specialist when its safety block calls for that route.

Do not add symptom checklists that invite diagnosis. A short list of common patterns is useful only when followed by an explicit assessment pathway and an urgent-care block. Do not add medication doses, exercise prescriptions, imaging advice, manipulation contraindication lists, or return-to-play clearance without practice-approved clinical review.

Keep citations in the research and editorial source file. The public pages can link to the relevant official guidance if the practice approves external links. Assign each page an owner and review date. Medical content should be rechecked when source guidance changes; NICE’s low back pain and sciatica guideline was updated on 29 July 2026, which demonstrates why a static “evidence” paragraph needs maintenance. [2]

## Implementation checklist for a later build

- Replace slug-derived condition titles with explicit page data.
- Decide whether `/conditions/lower-back-pain/` or `/conditions/back-pain/` is canonical before adding content.
- Split neck pain from the combined upper-back/neck route only with a redirect and sitemap plan.
- Keep existing routes for sciatica and shoulder pain; do not duplicate them under new slugs.
- Add `/conditions/sports-injuries/` only after the practice approves its scope and referral language.
- Add a visible, page-specific urgent-care block to each page.
- Remove unsupported outcome language from the shared condition template and related gallery alt text.
- Keep the existing examination/report-of-findings and booking pathway, but describe it as an assessment and next-step decision rather than a promised treatment result.
- Update page descriptions, Open Graph text, canonical URLs, internal condition chips, sitemap, and legacy redirects together.
- Have a registered healthcare professional review the final public copy before publication.

## References

[1]: /home/ubuntu/drwiggett/public/index.php "Project routes, treatment copy, condition template, and legal disclaimer"
[2]: https://www.nice.org.uk/guidance/ng59/chapter/Recommendations "NICE: Low back pain and sciatica in over 16s — recommendations"
[3]: https://www.nhs.uk/conditions/back-pain/ "NHS: Back pain"
[4]: https://www.nhs.uk/conditions/sciatica/ "NHS: Sciatica"
[5]: https://www.nhs.uk/conditions/whiplash/ "NHS: Whiplash"
[6]: https://www.nhs.uk/conditions/cervical-spondylosis/ "NHS: Cervical spondylosis"
[7]: https://www.nhs.uk/conditions/headaches/ "NHS: Headaches"
[8]: https://www.nhs.uk/conditions/shoulder-pain/ "NHS: Shoulder pain"
[9]: https://www.nhs.uk/conditions/sprains-and-strains/ "NHS: Sprains and strains"
