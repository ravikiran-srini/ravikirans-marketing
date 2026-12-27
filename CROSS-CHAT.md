# Cross-chat items

Shared by the website chat and the email chat (rules: root `README.md`). Each chat edits only its own rows. If an item needs the other chat, add a row owned by that chat and tell Ravikiran. Remove a row when done. Last updated 28 Nov 2026.

## Shared systems: who owns what
| System | Owner | Note for the other chat |
|---|---|---|
| FluentCRM contacts, lists, tags, custom fields, campaigns, junk cleanup | Email chat | Website chat's gate creates contacts with list "Newsletter" and tags "Website signup" and "Downloaded: <category>", and writes the custom field "Signup source" or "Signup page". Do not delete or rename those tags without a row here. |
| Amazon SES, FluentSMTP sending, domain and DNS mail records | Email chat | Gate emails (PDF links) also go through it. |
| Pop-up: Code Snippets id 10 and Fluent Forms form 3, double opt-in text | Email chat | Website chat changes it only for library pages, after a row here and Ravikiran's OK. |
| Newsletter content and the personal-link smartcode use in emails | Email chat | The smartcode `{{rl.key}}` itself is provided by the website chat (snippet 12). |
| PDF Library page (formerly "Revision Library", renamed 1 Dec 2026), PDF pages, email gate (Code Snippets ids 11 and 12), `library.json` | Website chat | Email chat links to PDF pages `https://ravikirans.com/revision-library/<slug>/`, never to GitHub. The URL did not change; in email wording use "PDF Library". |
| Morning carousel build, Make posting jobs, LinkedIn/Facebook/X, Zernio, Buffer | Website chat | |
| WordPress theme, menus, Additional CSS, ads | Website chat | |

## Open items needing both chats
| Item | Owner | Status |
|---|---|---|
| **Comparison posts: website first (Ravikiran agreed 27 Dec 2026).** Site traffic researches an exam change once and publishes the comparison post on ravikirans.com; LinkedIn reach turns that post into the usual 10-page PDF with NO own research and shares it with a link to the post; the website then shows the PDF in the old and the new study guide (needs both exam codes). `beta` and `category` posts keep their own research. Full text: `~/PublishBlogPost/handoff/site-traffic/exam-change-workflow.md` | LinkedIn reach (tools/NIGHTLY.md step 2 type `compare`, step 3), with Site traffic and Website maintenance | SAMPLE STAGE: Site traffic writes one sample post (Snowflake GES-C02 to GES-C03); LinkedIn reach makes the sample PDF from it and sends it to Ravikiran (sample only, nothing posted). Site traffic hands over the post when it is reviewed. Change nothing in NIGHTLY.md until Ravikiran approves it; the 28 Dec post AB-650 vs MS-102 goes out as planned |
| Add `https://ravikirans.com/revision-library/?rlp={{rl.key}}` to newsletter emails and verify the key renders inside a link with a one-contact test | Email chat | Open. Smartcode is live (website chat). Not tested end to end. |
| Rename the FluentCRM custom field "Signup page" to "Signup source" (page URL for pop-up signups, category for PDF downloads) | Email chat (FluentCRM data) | Waiting for Ravikiran's choice: now or with the library. The gate already writes to either name. |
| Remove the unneeded add-on "Custom Captcha Field for Fluent Forms" (patched in `Bootstrap.php`) | Email chat | Waiting for Ravikiran's OK. Still active on 27 Nov. |
| Library pop-up: after a visitor verifies by pop-up they must not be asked for email again on Download (one verified state `rl_ok`; see `website/revision-library.md`) | Website chat | Waiting for Ravikiran's OK. Will touch snippet 10 for library pages only. |
| Carousel PDFs in the newsletter: PDF button should point to the PDF page on the website | Email chat | Not built. First real PDF Mon 30 Nov. |
| Gate email sender name "Ravikiran Srinivasulu" and delivery through SES | Website chat | Re-test on a real run (Mon 30 Nov onward). |
| Check that the morning job saves with a pull --rebase before push (tools/NIGHTLY.md does not say how it pushes) so it never fails or overwrites when a chat pushed first | Website chat | Open. Raised by the email chat 29 Nov; not verified either way. |
| Pop-up (snippet 10) is now OFF on the Revision Library page and its PDF pages (done 30 Nov 2026), so only the download gate collects emails there. Open for the website chat: a pop-up signup elsewhere that is confirmed by email should count as verified in the gate (cookie `rl_ok`), or accept one re-verify at first download | Email chat (pop-up side done) | Website chat's row above covers the gate side; waiting for Ravikiran's OK. Optional later: skip the pop-up for verified visitors on other pages. |
| Root `CLAUDE.md` (token-efficiency rules, added 14 Dec 2026 on Ravikiran's request) applies to every Claude Code session in this repo, the email chat included; its rule 8 keeps each hub's save and compaction rules on top | Email chat | For information; nothing to do unless the email chat wants a change (then a row here). |
