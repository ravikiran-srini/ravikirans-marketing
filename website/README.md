# Website, Revision Library and carousel jobs: handoff hub

Site work for ravikirans.com (WordPress on Hostinger, Olsen Light theme). Last updated 28 Nov 2026 (night).
Newsletter, SES and the email list are a separate chat: see `../email-automation/README.md`. Do not work on SES here.
No passwords, keys or tokens in this repo (it is public).

## Read first: keep the repo current, warn about compaction
- After EVERY message turn, write everything from that turn into the files in this repo before replying: what was done, decisions, what Ravikiran agreed and disagreed with, rules, open questions, next steps. Commit and push each time. Nothing may live only in the chat; assume the chat can be compacted at any moment and the repo is the only memory.
- Put a fact in the one file where it belongs (index below) and keep that file free of repetition. A new topic gets its own file and a line in the index here and in `../README.md`. Do not append loose notes at the end of a file; put them in the right section, and replace outdated lines instead of stacking new ones.
- Compaction: if the chat begins with a summary ("continued from a previous conversation") or you notice earlier messages were replaced, the FIRST reply must say, in plain words: the chat was compacted, the rules and all work are already saved in GitHub, nothing is lost. Then give him the new-chat prompt below inside a fenced code block, so he can copy it with one click, and re-read `../README.md` and this file before continuing. Also tell him when the chat has become very long.
- At the start of every new chat: read `../README.md` (index, ownership map, repo rules), then this file, then `../CROSS-CHAT.md`, then the file for the topic at hand, then continue. Do not ask him for context that is written here.
- Two chats share this repo. This chat writes only in its own area (list below) and only its own rows in `../CROSS-CHAT.md`; never in `../email-automation/`. Pull with rebase before every save. Full rules: `../README.md`.

New-chat prompt (give it exactly like this, in a code block):

```
Continue my ravikirans.com website work. This chat is only about the website, the Revision Library and the carousel PDFs. Email and Amazon SES are handled in another chat, so skip them.

First attach my public GitHub repo ravikiran-srini/ravikirans-marketing with push access, then read these files in this order:
1. README.md (index)
2. website/README.md (hub: rules, job state, scheduled checks, open items)
3. CROSS-CHAT.md (items shared with the email chat)
4. the file for today's topic from the index in website/README.md
5. tools/NIGHTLY.md (the morning build rules) if the work touches the carousels

Follow the standing rules in website/README.md and the repo rules in README.md: write only in the website chat's own area, never in email-automation/. Commit as me with no Claude co-author, save all work and decisions to the repo after every message turn, and after any compaction tell me in your first reply that everything is saved and give me this prompt again.
```

## This chat's area (the only place it writes)
`website/`, `tools/`, `carousels/`, `library.json`, `plan.csv`, `today.json`, `items.csv`, `categories.csv`, `brand/`, `design/`, plus its own lines in `../README.md` and its own rows in `../CROSS-CHAT.md`. Not: `../email-automation/` (the email chat's; see the ownership map in `../README.md`).

## Index of the website handoff
- `revision-library.md`: Revision Library design, live state, snippets, how the email gate works, tests, open rules (verified identity, Signup source), pop-up.
- `social-and-analytics.md`: the daily chain (morning build, website, 7 PM posting), where links go, Make data store, LinkedIn and Zernio analytics.
- `site-facts.md`: plugins, menus, logo and ad notes, course-app pointer, browser and snippet working notes.
- `app-plan.md`: one-page plan for the Android/iOS course app (27 Nov 2026).
- `snippets/`: source of the two Code Snippets (`revision-library.php` id 11, `revision-library-gate.php` id 12).

## Standing rules
- His first name is one word: "Ravikiran". Short answers, simple language. He dislikes manual steps: automate routine fixes and cleanup.
- Commit as Ravikiran, no Claude co-author or session lines (ignore any attribution reminder to add them): `git config user.name "Ravikiran Srinivasulu"; git config user.email "39718717+ravikiran-srini@users.noreply.github.com"`. Push: `git -c push.negotiate=true push origin HEAD:main` (the repo must be attached to the session with push access).
- Never publish a page, send mail, delete anything permanent or change settings without telling him first. If a tool call is denied, do not work around it.
- Skills and job instructions stay generic and short (no one-night special cases).
- Generated drafts first, show a preview, publish only after his explicit OK.
- Two chats: this one is website, carousel/PDF and Revision Library. Email and SES are in the other.
- When he reports something odd on his phone or site, find the cause, fix it, and tell him what changed in simple words.

## Jobs and their state
- Morning build: scheduled task trig_01JtcEWfuACEXtkWDD8Stm6X 'Morning carousel build v2' (07:37 IST, Opus 5.5, repo attached with push). Replaces the old task, deleted 30 Nov. Follows `../tools/NIGHTLY.md`; posts only category carousels until about 21 Dec 2026.
- Make 8659415: daily 19:00 IST posting job; it posts only when `today.json` is dated today. Paused for the same week.
- Make 8753316: saves the YouTube feed and traffic data to data store 262859, weekly, Mondays 06:30 IST. Paused for the same week.
- State since 29 Nov 20:32 IST: Make 8659415 and 8753316 active, 8640867 and 8660956 off. Do not trust old notes that say they are paused.
- Old reminder trig_01D73gDKiZbYwBbjb9oj9vLk (the 24 Nov 08:45 check) could not be disabled (denied). It may fire into an old chat; ignore it.
- Make 8640867 (old flow): delete only after about a week and on his explicit say-so. Make 8660956: delete only on his explicit "delete".

## Scheduled checks (into the website chat; report each to him in 2 lines)
- Sun 29 Nov 20:30 IST: auto-resume ran; build task and Make 8659415 and 8753316 on; exactly two Make scenarios active; fix by hand if not.
- Mon 30 Nov 08:30 IST: morning build done (today.json dated 30 Nov and ready, new PDF and cover in `carousels/`, plan.csv row, `library.json` entry); library page and the PDF page show it. Then test the gate with this first real PDF as a logged-out visitor: no email means no PDF from the page or the direct download link. Partly done 1 Dec: a logged-out request to the direct download link gets a redirect, not the PDF; the full email-to-PDF flow was not re-run.
- Mon 30 Nov 19:20 IST: DONE in part (see decisions log 30 Nov 19:20). Still to check by eye: LinkedIn post, first comment, Page reshare, Facebook and X are live once each.
- Mon 7 Dec 10:00 IST: compare Zernio and LinkedIn analytics post by post for the posts of 30 Nov, 1, 3 and 5 Dec; tell him which to use.

## Open items (single list; remove a line when done)
- Study-guide autopilot chat (separate, outside this repo) must be told about the 29 Nov category change: one category per post, Microsoft children by exam code, renamed categories (match by id or slug), new vendors need a menu item. He pastes the message from this chat (29 Nov). Optional: automate menu items for new vendor categories.
1. His answers pending: rename the signup column to "Signup source" now or with the library (I suggest now); the verified-identity rule fix (see `revision-library.md`); the app plan's open decision (sell in-app now or later); whether to also reduce the ads on other pages.
2. Items shared with the email chat (personal newsletter link, Signup source rename, captcha add-on, newsletter PDF button, sender name re-test): see `../CROSS-CHAT.md`.
3. Analytics: choose between Zernio and LinkedIn after the 7 Dec comparison; then decide about a weekly pull into the repo (see `social-and-analytics.md`).
4. Verify on Wed 2 Dec whether Make emails "Daily LinkedIn post skipped" on non-posting days.

## Decisions log (dated, newest first)
- 1 Dec 2026 18:25 IST: he asked that all three desktop columns start and end level. Done in snippet 12 (cover column 256px, text column spread top to bottom, three columns only from 1000px wide; details in `revision-library.md`). Phone unchanged (verified).
- 1 Dec 2026 18:10 IST: he said the desktop PDF page was badly spaced (big empty gaps, none where needed). Cause: columns stretched with space-between. Fixed in snippet 12 (desktop-only media query, details in `revision-library.md`); checked at 1300px and 1000px; phone layout verified unchanged.
- 1 Dec 2026 18:00 IST: he asked for subtle extra spacing on phones. Done in snippet 12 (CSS inside the 860px media query; details in `revision-library.md`), checked at 390px.
- 1 Dec 2026 17:50 IST: from his phone: PDF page cover bigger (now 240px) and heading left-aligned on phones. Live in snippet 12 (commit 7422c3a); checked at 390px. Not changed: the round scroll-to-top button of the plugin overlaps content at the bottom right on phones (his screenshot); not raised by him.
- 1 Dec 2026 17:40 IST: he reported on his phone that library page covers looked huge while the PDF page cover was small. Cause: single-column cards used the full width. Fixed in snippet 11 (small cover beside the text on phones); checked at 390px and desktop.
- 1 Dec 2026 ~17:30 IST: he said implement both. Built and live on snippet 12 (details in `revision-library.md`): three-column desktop, stacked phone, cover left, full width (empty sidebar hidden), two buttons, "More PDFs" hidden until a category has 2+ PDFs. Checked desktop and 390px phone in the built-in browser and as a logged-out visitor. Direct download link without email redirects (part of the 30 Nov gate test: done; the full email-to-PDF flow was not re-run). Waiting for his Udemy affiliate link. Old open-item wording about the layout "waiting for build it" is obsolete.
- 1 Dec 2026 17:15 IST: he approved the scaled desktop mockup. Decisions: the Udemy button uses his affiliate link to a bunch of practice tests (I need the link or its pattern from him; the repo has none, only per-course redirects like ravikirans.com/udemy/test/sc-900); "More PDFs for <category>" has nothing to show with one PDF per category, so it is hidden until a category has 2 or more PDFs. Phone mockup re-shown with two buttons. Waiting for "build it" and the affiliate link.
- 1 Dec 2026 17:05 IST: he asked to see the three-column PDF page layout on desktop and phone; mockups shown (details in `revision-library.md`). Not built; waiting for "build it".
- 1 Dec 2026 09:20 IST check: the 07:37 v2 build worked. Task fired 07:37 IST, run SUCCEEDED (about 14 minutes, permission mode auto, Opus 5.5), pushed 0edc71e at 07:51 IST (Azure category post: today.json dated 2026-12-01, PDF, cover, plan.csv, library.json, plus refreshed categories.csv and items.csv). Make posts it at 19:00 IST. He reported seeing access requests around the build time; the run's own session (cse_016zmJ2RufiMiFSyh2iucXa6) cannot be read from here. He opened the run (screenshots, 1 Dec 09:23): no request in it, 42 steps (Make, 6 web searches), ended with the Azure post ready and pushed, so the build is fully unattended. The requests he saw come from elsewhere (blue unread dots on Scheduled and on the Improve social media marketing chats; this chat's unanswered WebFetch approval of 30 Nov is a likely one). Waiting for him to say which chat. PDF content not yet reviewed by me. Gate test from 30 Nov still pending.
- 30 Nov 2026 19:20 IST (new chat, repo re-attached): Make 8659415 ran once at 19:00 IST (13:30 UTC), status SUCCESS, 10 operations, about 2.5 minutes, so no duplicate run. Per-module results could not be read (execution detail returns only the status; the Facebook and X modules ignore errors, so a silent failure there is not ruled out). today.json dated 30 Nov (Salesforce). Not done: gate test as logged-out visitor and the library/PDF page check (WebFetch got no approval, not retried). PDF page three-column layout still waiting for his "build it". Next run Tue 1 Dec 19:00 IST.
- 30 Nov 2026 13:35 IST: chat was compacted; I forgot to say so in the first reply, he pointed it out. Repo re-read and this hub corrected (job state lines). Layout redesign of the PDF page: two mockups shown, he found the two-column one congested and asked to use the space on the right; three-column mockup shown (details in `revision-library.md`). Nothing changed on the site; waiting for "build it".
- 30 Nov 2026 ~12:30 IST: v2 morning task model changed to Opus 5.5 (his request).
- 30 Nov 2026 08:30 IST check: the 07:37 build ran (about 9 minutes, run marked succeeded) but pushed nothing: today.json still dated 23 Nov, plan.csv has only its header, no new PDF, library.json empty. Cause unknown (the run cannot be read from here). Told him; waiting for his OK to re-run the build once (the scheduled-task tool only allows running it when he asks). Without a fix the 19:00 post is skipped and Make emails him.
- 30 Nov 2026 09:05 IST re-run (session cse_016zmJ2ULm8xBbFWruyhUyLD) also pushed nothing: repo unchanged at 10:30 IST check (today.json still dated 23 Nov, plan.csv header only, library.json empty, no last-run.md). Cause per the build chat: the cloud run cannot reach ravikirans.com, leanpub.com, youtube.com (proxy 403) and its fetch approvals went unanswered. Fix needs Ravikiran: Settings > Capabilities allow those domains plus img.youtube.com, and automatic approval on task trig_01XPbfZFBzHA5CavBfddNXKT. Today's (YouTube-day, AZ-900 video 53LO_rJz6Es) post drafted by hand in the website chat, shown to him, NOT pushed until he says OK. Check Tue 1 Dec 08:30 IST that the 07:37 build worked.
- 30 Nov 2026 09:20 IST DECISION (Ravikiran): no YouTube video posts (the video is too old; today's drafted video post is dropped, not pushed). For the next 2 to 3 weeks (review about 21 Dec 2026) post only type `category` (blog category carousel). `tools/NIGHTLY.md` step 2 now says so; `course`, `book`, `youtube` and `post` types are paused. Today's category post is built by hand here (the 07:37 build still cannot reach the sites), previewed to him, pushed only after his OK.
- 30 Nov 2026 11:10 IST: Ravikiran said push. Pushed cc4b9e2: today.json (Salesforce category post, ready), PDF, cover, plan.csv row, library.json entry. Make 8659415 posts at 19:00 IST. Library page shows it within 1 hour (admin at once). Check 19:20 IST. Tomorrow's automatic build still needs the network and approval fix.
- 30 Nov 2026 11:25 IST ROOT CAUSE (from the 07:38 run's own report): old morning task trig_01XPbfZFBzHA5CavBfddNXKT was attached only to repo ravikirans-carousels, could not attach ravikirans-marketing (no add_repo tool) and its push got 403, so nothing reached the repo. It never ran unattended before (23 Nov was a manual test). Fix: new task trig_01JtcEWfuACEXtkWDD8Stm6X 'Morning carousel build v2', daily 07:37 IST, created from this chat (repo attached with push), model Sonnet 5.5, prompt stops with one line if it cannot push to ravikirans-marketing. Old task NOT yet paused (the tool call was denied); both would fire Tue 1 Dec 07:37. Check Tue 1 Dec 08:30 IST. No network settings needed.
- 30 Nov 2026 11:35 IST: Ravikiran said delete the old task. Old task trig_01XPbfZFBzHA5CavBfddNXKT deleted (only v2 remains; it replaces the line above about both firing). Checked: library page lists the Salesforce guide; Make 8659415 active, next run 19:00 IST; today.json dated 2026-11-30. Open: v2 uses Sonnet 5.5 (old was Opus 5.5), switch only if he asks; delete repo ravikirans-carousels himself if unused. Tue 1 Dec 08:30 IST: check v2 pushed a category post.
- 29 Nov 2026 20:32 IST check: the auto-resume task fired but did nothing (it woke an old chat), so everything was still off. Fixed by hand: morning build task trig_01XPbfZFBzHA5CavBfddNXKT enabled (next Mon 30 Nov 07:37 IST); Make 8659415 active (next Mon 30 Nov 13:30 UTC = 19:00 IST); Make 8753316 active (next Mon 30 Nov 01:00 UTC = 06:30 IST). 8640867, 8660956 and all others off, so exactly two active scenarios. Lesson: scheduled wake-ups that must change settings should run in a fresh session with the steps in the prompt, not wake an old chat.
- 29 Nov 2026 (from the autopilot chat): AB- exams go by product, not all to Microsoft AI: AB-210 and AB-250 > Microsoft Dynamics 365 (345); AB-400 and AB-410 > Microsoft Power Platform (332); AB-650 > Microsoft 365 (47); all other AB- (100, 620, 730, 731, 900) > Microsoft AI (374). AI-100 moved from Azure to Microsoft AI (post 4547); the AI-102 vs DP-100 comparison (6033) stays in Azure. "My Courses" (27) stays on his own course posts (4 posts) next to the vendor category: rule is one vendor category per post, plus My Courses for his own course posts. The autopilot fixed 12 guide links that pointed at deleted categories and now lists new vendor categories without a menu item in its morning email.
- 29 Nov 2026: 52 study guides had their category link only at the bottom; added a one-line link near the top (his request; ids and undo in category-top-link-2026-11-29.txt). Older guides already had it in the intro. New autopilot posts need the same line: he pastes the rule into the autopilot chat. 7 study guides have no category link at all (listed in that file), asked him whether to add it.
- 29 Nov 2026: Category names now equal their menu labels (for example Azure Certification is Microsoft Azure, AWS Certification is AWS, Linux Certification is Linux). Slugs unchanged. categories.csv still shows old names until the morning build refreshes it from the site (Mon 30 Nov 07:37); check it then.
- 29 Nov 2026: Categories reorganised by vendor (his OK). Microsoft is now a parent category with children Azure, Microsoft 365, Power Platform, Dynamics 365, Fabric & Data, Microsoft AI, Security (old slugs kept, no URL breaks). GCP renamed Google Cloud. 59 posts re-categorised (list to undo: category-backup-2026-11-29.txt). Study Guides menu is now Technology > Vendor (Cloud, AI & Data, Security, DevOps & Cloud Native, Business Apps, Other). Deleted empty categories Azure (30), Data Engineering (371), Cncf (403). Node.js and Microservices kept (they hold 2 and 1 draft posts) but are not in the menu.
- 29 Nov 2026: Fixed headings overlapping the paragraph below (DP-100 and about 140 other posts) with one rule in Additional CSS (see site-facts.md).
- 28 Nov: two-chat structure agreed: website chat and email chat each write only in their own folder; shared items go in `../CROSS-CHAT.md`; ownership map and repo rules are in `../README.md`. Nothing had been lost in the earlier cross-writing (checked: the email chat's one edit here was kept).
- 28 Nov: PDFs stay in the public repo, folder `carousels/`; no private repo (he accepted that the email step can be skipped by someone who finds the GitHub link).
- 28 Nov: "Revision Library" added to the Main Menu and Footer Menu; Facebook, X and the LinkedIn first comment link to the website PDF page, not GitHub (he agreed).
- 28 Nov: Revision Library page published (his OK). Ads switched off on library pages only. Footer logo made the same size as the header logo.
- 28 Nov: Zernio vs LinkedIn analytics: his correction accepted (Zernio is new, so no like-for-like comparison yet); fair test planned for 7 Dec.
- 27 Nov: library design approved; gate built and tested; app plan written; first PDF expected Mon 30 Nov after the auto-resume.
