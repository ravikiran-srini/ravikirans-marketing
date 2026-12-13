# Social posting chain and analytics

Part of the website handoff (`README.md` in this folder is the hub). Last updated 13 Dec 2026.

## The daily chain (fully automatic, no manual step)
1. 07:37 IST, morning build (scheduled task, rules in `../tools/NIGHTLY.md`): picks today's item (posting days Mon, Tue, Thu, Sat), builds the 10-page carousel PDF and the cover PNG, saves both in `carousels/` in this public repo, writes `today.json` and `plan.csv`, and on `category` and `post` days appends a line to `library.json`.
2. The website reads `library.json` from GitHub (cached up to 1 hour for visitors) and draws the Revision Library page, the PDF page and the Quick Revision box by itself. No job uploads anything to WordPress; nothing is stored in the WordPress media library.
3. 19:00 IST, Make scenario 8659415 reads `today.json` and posts: LinkedIn personal profile via Zernio (the PDF as a document post, plus an automatic first comment), a reshare from the LinkedIn Page (RAVIKIRANS), Facebook and X via Buffer (cover image only, no album: his earlier choice). Make skips and emails him if `today.json` is not dated today.
- Links (changed 28 Nov, his OK): on category and post days the morning job builds `pdf_page` = `https://ravikirans.com/revision-library/<slug>/` and uses it as the link in the Facebook and X texts and as a second comment line "Free PDF: " on LinkedIn, so readers give their email on the website, never through GitHub. Course, book and video days keep the item's own link. No Make change was needed (Make posts the text fields as they are).
- Watch on the first run (Mon 30 Nov): X posts must stay under 220 characters with the longer URL.
- To verify on Wed 2 Dec: on non-posting days `today.json` stays old, so Make may send the "Daily LinkedIn post skipped" email; if it does, decide with him whether that is wanted.
- The Revision Library has PDFs only for category and post days (courses, books and videos have none).

## Data store 262859 (Make)
- Key `ytfeed`: the channel's latest uploads (RSS), used by the morning job to find videos to promote. No view counts, so videos are chosen by least recently posted, not most viewed (he once asked for most viewed; not built, would need a way to read views).
- Key `traffic`: Google Search Console clicks per blog post (from the Traffic tab of his sheet, written by his other autopilot). Used only on `post` days (when every category, course, book and video has been posted once): the highest-traffic post not yet posted.
- Make 8753316 refreshes both weekly, Mondays 06:30 IST.

## Analytics: what works, what we decided (28 Nov 2026)
- Wanted: feed LinkedIn engagement back into what the morning job chooses.
- Zernio: his plan is Free (2 accounts: LinkedIn profile + RAVIKIRANS Page, no card). Zernio bills per account (first 2 free) and includes analytics. For a personal profile it only has posts published through Zernio, and needs the `r_member_postAnalytics` scope. Make already holds a Zernio API key connection (13150349), so Make can pull `GET /v1/analytics`.
- LinkedIn's own Content analytics (personal profile, 28 days, read 28 Nov): 1,443 impressions, 636 members reached, 14 engagements (3 reactions, 5 comments, 5 reposts, 1 save), per-post impressions (top 383, 252, 208), 78% in-network, demographics, Export button. Zernio showed 6 profile posts, reach 711, 13 engagements, likes 2, comments 0 (some tiles stale until its hourly sync).
- His correction (accepted): Zernio was set up only 1 to 2 weeks ago and nothing was posted since 24 Nov, so the comparison was not like for like. No decision yet on which to use. LinkedIn's own analytics stays the reference for now (complete history).
- Fair test: after the first week of posting (30 Nov, 1, 3, 5 Dec), compare post by post. A check is scheduled into the website chat for Mon 7 Dec 10:00 IST. Note: his own automatic first comment may count in LinkedIn's comment total (not verified).
- If adopted later (not approved): weekly pull of per-post reach and reactions into `engagement.csv` or a data store key; after about 4 weeks add one short generic rule to `../tools/NIGHTLY.md` (favour post types and categories with higher reach, keep 1 in 4 posts as a fresh test). Facebook and X are not covered (Buffer only). LinkedIn's page needs his Mac on with the Claude desktop app open if read from the browser.

## LinkedIn reach and engagement plan (read 6 Dec 2026, proposals open)
Read live in the built-in browser (18,284 followers). Impressions per carousel: 30 Nov Salesforce 371, 1 Dec Azure 582, 3 Dec Oracle 370, 5 Dec Red Hat 271 (19 h old when read): about 1.5 to 3% of followers. Per post: reactions 0 to 2, comments 1 to 2, reposts 1, saves 0 to 1, followers gained 0 to 1. The comment and repost are mostly his own automatic first comment and the Page reshare, so real engagement from others is about 0 to 1 per post. Older reference: the 1,323-impression post was a learner's DP-700 pass post that tagged him; the 787 one his Udemy course repost.

Findings:
1. Audience fit: Azure, his core topic, got 1.5 to 2x the reach of Oracle, Salesforce and Red Hat, and was the only one with a save and 4 profile viewers. The vendor rotation in `../tools/NIGHTLY.md` step 2 ignores audience fit (small sample, 4 posts).
2. All posts share one template and read as news bulletins, with no personal angle.
3. The closing question only fits learners of that vendor.
4. No first-hour reply routine.
5. Post time 19:00 IST not tested against the audience's location (Top demographics not read).
Web guidance (2026 articles from SocialPilot, Metricool, Sendible and others, not LinkedIn itself): documents and carousels are still favoured; the first 60 to 90 minutes, dwell time, saves and real comments weigh most; links in the first comment are fine; Page reshares carry little reach.

Proposals (my recommendation given 13 Dec 2026 in the Claude Code session "LinkedIn reach"; waiting for his choice; nothing changed in `../tools/NIGHTLY.md`, Make or the site):
- a. Favour his core topics (Azure, Fabric, Power BI, data) in the category rotation; other vendors 1 in 4. Recommend YES: 3 of every 4 category posts from the Microsoft family, the 4th any other vendor. Change: `../tools/NIGHTLY.md` step 2, one line.
- b. New post style: one personal line, a question every learner can answer, no news-bulletin tone. Recommend YES, the biggest cheap lever. The personal line must come from facts on his site (his courses, guides, what the guide fixes), never an invented story. Change: `../tools/NIGHTLY.md` step 5, a few words.
- c. Add a plain text or learner-success post type between carousels. Recommend NOT IN THE JOB NOW: learner stories need real input from him, the job cannot invent them. He can add one as a `plan.csv` row (like `page`) when he has one; revisit at the 21 Dec review of paused types.
- d. Read Top demographics and test a different post time. Recommend YES, read first (built-in browser, his LinkedIn sign-in), then decide the time. A time change is a Make schedule change, not a `../tools/NIGHTLY.md` change.
- e. He replies to comments in the first hour (his call, manual). Recommend YES; optional reminder later.
- f. Judge posts by impressions, saves and comments from others, not by reactions; review after 3 weeks. Recommend YES, with LinkedIn's own analytics as the measure; review about 3 Jan 2027 (3 weeks after the first changed post).
- Still pending: the 7 Dec Zernio vs LinkedIn comparison (not run; needs the desktop app connected).
- Website pages as posts: Mon 14 and Tue 15 Dec are `page` posts (see the hub decisions log, 13 Dec).
