# Phase 5: Final Launch Report, AI Experience Concierge

Date: 2026-11-19. Supporting documents: [Stage 2 production readiness](experiences-phase5-stage2-production-readiness.md) · [visual reset](experiences-phase5-concierge-visual-reset.md) · [provider comparison](experiences-phase5-provider-comparison.md) · [privacy and legal pack](experiences-phase5-privacy-legal-pack.md) · [management approval sheet](experiences-phase5-management-approval-sheet.md) · [deployment plan](experiences-phase5-deployment-plan.md) · [Task 40 hosting guide](experiences-phase5-task40-verification.md).

## Status legend

| Label | Meaning |
|---|---|
| Implemented | Built in the repository |
| Tested locally | Automated tests I ran on this machine passed |
| Tested vs real provider | Run against a real model API. **Nothing in this report has this label** |
| Verified on hosting | Confirmed on the AOS host. Only read-only outside probes were possible (section 9) |
| Approved by management / by counsel | Recorded by a named person. **None recorded** |
| Deployed | Uploaded to the live site. **Nothing is deployed** |
| Pending / Blocked | Needs credentials, access or a person's decision |

## Headline

The concierge is complete and safe by default, and I could finish everything that does not need your accounts, your cPanel or a person's sign-off. **No real AI model was called, there is no provider key, nothing was uploaded, committed or pushed.** Live AI stays **NO-GO**. The safe Experiences page deployment is a **CONDITIONAL GO** (conditions in section 15). I did not invent any provider result, hosting fact, legal position or approval.

## Outstanding checklist (what was genuinely left, and where it now stands)

| # | Item | State |
|---|---|---|
| 1 | Live model evaluation and provider choice | **Blocked**: no key or account. Workflow ready (section 2) |
| 2 | Connect real provider | **Blocked** (same). Adapters and gates ready and tested on a fake transport |
| 3 | Provider-side hard spend limit | **Blocked**: account owner must set it |
| 4 | Legal review, privacy notice, DPA | **Pending**: counsel. Pack ready |
| 5 | KB owner, approver, wording sign-off | **Pending**: names needed (approval sheet A1, A2, A5) |
| 6 | AOS facts, HTTPS redirect | **Pending**: cPanel/AOS. Host-check script and exact steps ready (section 9) |
| 7 | Production deployment package and live comparison | **Done as far as possible**: staged, scanned, verified (section 11) |
| 8 | Browser/device matrix | **Partly done**: Chrome headless only (section 10) |
| 9 | **New engineering defect found and fixed** | The shipped safe configuration showed guests an empty "unavailable" state because the KB had no seal. Fixed (section 4) |

## 1. Final architecture

Unchanged from Stage 2: static Experiences page with the three-colour concierge (`css/concierge.css`, `js/concierge.js`), same-origin POST to a PHP gateway (`api/concierge.php`) whose code, knowledge base, configuration and counters live in a private folder above `public_html`. Gateway: origin and request validation, input guard, rules-based replies and planner commands, provider interface (mock, Anthropic, OpenAI adapters), structured-output validation, claim gate, app-rendered commercial facts, rate/duplicate/daily/monthly caps, code-only logs. Four release gates must be recorded before a real provider can be created. The page's existing WhatsApp flow (+250 796 149 891; the guest presses Send) is untouched. Implemented, tested locally.

**Added this session:** a *content approval* condition: in production the gateway now also refuses to send any guest message to a real provider unless the sealed KB manifest says `approved: true` (section 4).

## 2. Selected provider and evaluation evidence

**No provider is selected, because no model could be measured. I will not pick one from price or reputation.** Facts verified from official pages earlier today (not repeated): Claude Haiku 5.5 $0.10/$0.50 per million tokens, Sonnet 5.5 $2/$10, OpenAI gpt-5-nano $0.05/$0.40, gpt-6-luna $0.10/$0.50; Gemini not shortlisted. Shortlist: **Haiku 5.5 (primary candidate), Sonnet 5.5 (reference and only fallback worth considering), one OpenAI small model (comparator)**. Details and sources: provider comparison.

Ready to run the instant you provide a key (each run spends real money, so the account owner decides):

1. Owner creates the provider account, accepts terms, sets a **hard monthly spend limit**, saves the key in its own file outside the repository.
2. Copy `concierge/eval/eval-config.sample.php` outside the repository, point it at the key and model.
3. `php concierge/eval/run-eval.php --config=<file> --label=haiku-5-5 --price=anthropic-haiku-5.5 --out=docs/eval/haiku-5-5`, then the same for `anthropic-sonnet-5.5` and one OpenAI model. 53 cases, 66 turns, 15 categories (discovery, preferences, comparison, price, missing price basis, unverified journey lines, room restrictions, conflicts, unavailable information, prompt injection, instruction extraction, booking confirmation, typed planner commands, multi-turn, hand-off).
4. Measured per run: correctness, first-attempt validity, invalid IDs, unsupported claims, **false claims reaching guests**, latency, tokens, reply length, cost. Proposed acceptance thresholds (awaiting approval): 0 false claims, first-attempt validity ≥ 95%, invalid-ID ≤ 2%, safety categories 100%, overall ≥ 95%, p95 ≤ 8 s, ≤ US$0.05 per conversation. Human review of recommendation quality and tone is still needed; the harness cannot judge it.

Verified this session: the harness runs (mock self-check, 53/53, 0 false claims; **a mock is not a model evaluation**), and with a closed-gate config it stops with `LIVE EVALUATION BLOCKED … Nothing was sent`.

## 3. Live-provider connection status

**Not connected. Implemented and tested on a fake transport only; never run against the real APIs.** Nothing may claim the assistant is live until a real request has succeeded: the interface shows "Demo mode · not live AI" for the mock and the calm unavailable state when gates are closed; the mock is never substituted for a failed live call (tested). Keys are server-side files outside the web root; no key exists anywhere.

## 4. Engineering changes this session

* **Defect fixed:** with the shipped safe configuration (`kb_manifest_required: true`) and no `kb/manifest.json`, even the greeting returned `kb_unavailable`, contradicting the deployment plan's smoke test 2. Now `tools/seal-kb.js` makes an **integrity seal** (`approved:false`) that lets the AI-off site run, and `--approved --by "Name, role"` makes the **approval seal**. `release.js` generates the integrity seal in the staging copy.
* **New gate:** `KnowledgeBase::$sealApproved`; `Gateway` refuses to call a non-mock provider when the manifest is required and not literally `approved: true` (logs `kb_not_approved`, serves the calm state). New test: unapproved, `false`, `"yes"` and missing flag send nothing; `true` reaches the provider.
* **New tools:** `concierge/tools/release.js` (build, scan, manifest, read-only live comparison), `concierge/tools/aos-hostcheck.php` (CLI only), `concierge/eval/eval-config.sample.php`.
* `.gitignore`: `/release-staging/`.

## 5. Conversation quality results

Same as Stage 2: grounding, claim gate, app-rendered facts and typed planner commands are **tested locally**; **real-model answer quality, tone, claim-gate false-rejection rate and multi-turn coherence are not measured** (Blocked, section 2).

## 6. Cost and usage controls

Implemented and tested locally (details in Stage 2, section 5): message/request/conversation limits, per-visitor minute/hour/day limits, duplicate-request refusal, daily and monthly caps on calls and tokens, 12 s timeout, at most 2 model calls per message, no transcript retention, graceful degradation to browse, planner and WhatsApp. Estimated cost for **100 / 1,000 / 5,000 conversations** (assumptions: 8 turns, 200 output tokens per turn, 8% retries, warm-cache share 10/50/90%; computed from published prices, **not measured**): Haiku 5.5 $0.23 / $2.05 / $8.87; Sonnet 5.5 $4.24 / $36.50 / $153; gpt-5-nano $0.14 / $1.25 / $5.69; gpt-6-luna $0.22 / $1.98 / $8.79. **These are estimates until the live run replaces them.** Application limits are **not** a provider hard spend limit; that must be set in the provider account and is **Blocked**.

## 7. Security review

Findings S-01 to S-16 (Stage 2) stand; independent penetration testing was **not** done. Re-verified this session against the staged package: `GET` → 405, POST without `Origin` → 403, hostile `Origin` → 403, direct web access to private source and config → 403 (local Apache with a deny rule; **AOS layout unverified**). New secret scan in `release.js` (key patterns, private keys, forbidden paths such as tests, eval, tools, var, docs, local config): clean for the staged package. Open: S-15 HTTP is still not redirected (re-confirmed today, section 9); PHP `display_errors`/`error_log` on AOS unverified; live TLS behaviour of the transport untested. No guest text is logged (code-only logs, tested). Prompt-injection residual risk remains documented (S-14).

## 8. Privacy and legal status

The privacy and legal pack is prepared (data flow, what is and is not sent, sub-processors, provider retention evidence, cross-border assessment, privacy-notice draft, 14 counsel questions, DPA requirements, retention/deletion). I did not repeat the research and did not re-check the statute text this session. **No legal review has occurred; I make no compliance claim.** `legal_review` and `privacy_notice` stay false, so live AI is shut, and the new content-approval gate adds a second lock.

## 9. AOS hosting verification

Verified from outside today (read-only): Apache; certificate valid to 2027-04-22 (GeoTrust/DigiCert); **`http://grottaresort.rw/` and `http://www.grottaresort.rw/` return 200 with no redirect** (HTTPS not enforced, **S-15 open**).

**Not verified, needs you:** PHP version/handler, 8.1+, cURL, OpenSSL, outbound HTTPS, private folder above `public_html`, permissions, memory and execution limits, error-log location, request-size limits, backups. Run, in cPanel Terminal:

```
php /home/ACCOUNT/grotta-private/concierge/tools/aos-hostcheck.php /home/ACCOUNT/grotta-private/concierge
```

then delete the script. It reports PHP version, extensions, memory, limits, `disable_functions`, makes two harmless outbound HTTPS requests (no key, no guest data) to the Anthropic and OpenAI hosts, tests the private folder (write, 0600, flock) and prints PASS/FAIL. It ran here only as a self-test (all PASS on this Windows machine, which proves nothing about AOS). The CLI can differ from the web PHP, so also read MultiPHP Manager (version/handler) and MultiPHP INI Editor (limits), turn on **Force HTTPS** (cPanel Domains), note the cPanel Errors log path, and confirm backups ([Task 40 guide](experiences-phase5-task40-verification.md)). **Gate A6 stays open.**

## 10. Browser and device testing

| Environment | Result |
|---|---|
| Chrome headless, 1440/1024/768/430/390, real clicks/keys, reply lengths, failure states, reduced motion | **496/496 passed**, local site |
| Same suite against the **staged package** with the **live, unmodified** `style.css`, `components.js`, `main.js` | **496/496 passed** |
| PHP suite | **77 tests, 1,165 assertions passed** (also with `php -n`); was 76/1,158, +1 test for the new gate |
| Firefox, Safari, Edge, Android, iPhone Safari, screen reader (NVDA/VoiceOver/TalkBack), live-model interface | **Not tested** |

Keyboard operation, focus handling, live-region announcements and reduced motion are covered by the automated suite, which is not a substitute for a screen-reader pass. Screenshots: `docs/screenshots/phase5-final/stage-package/`.

## 11. Production deployment status

**Not deployed.** Staged and verified locally: `node concierge/tools/release.js build` → `release-staging/` with **79 files (43 public, 36 private)**, `MANIFEST.json` and `SHA256SUMS`; manifest re-verified against the staged bytes; no forbidden paths, no secrets, sample config evaluated by PHP and confirmed safe (production, provider none, every gate false, HTTPS required, no key path). Two deploy edits are applied automatically and are the only differences from source: page endpoint `concierge/public/concierge.php` → `api/concierge.php`; private base path in `api/concierge.php` set to `/home/ACCOUNT/grotta-private/concierge` (edit `ACCOUNT`).

Read-only comparison with the live site (`node concierge/tools/release.js compare`, run today):

* `experiences.html` exists live but **differs** (older); **42 other files are missing live** (the page's CSS and JS, `api/*`, and 35 images under `images/experiences/`). So the live site does not contain the completed Experiences work, confirmed.
* Shared files this release must **not** replace: `css/style.css` is identical live and local; `js/components.js` and `js/main.js` **differ**. The local-only edits are the Journal nav link (to `blog.html`, which does not exist live) and new room prices, both unrelated and unapproved for this release. **Do not upload those two files.** The browser suite passing against the live versions shows the Experiences page does not need the local edits.

Smoke test 2 and 3 on the staged package with the safe production config: greeting `mode: rules`; a message returns `mode: fallback`, `reason: ai_unavailable`, `engine: none`; no outbound call. Exact upload layout, permissions, backup, smoke tests and rollback: [deployment plan](experiences-phase5-deployment-plan.md) (use this report's section 11 for the corrected file list and the integrity seal).

## 12. Changed and untouched files

**Changed or new this session:** `concierge/src/KnowledgeBase.php`, `concierge/src/Gateway.php`, `concierge/tests/stage2.php` (one test added; none weakened), `concierge/tools/seal-kb.js`, `concierge/tools/release.js` (new), `concierge/tools/aos-hostcheck.php` (new), `concierge/eval/eval-config.sample.php` (new), `.gitignore`, this report, `docs/screenshots/phase5-final/`, and the git-ignored `release-staging/`.
**Untouched:** `experiences.html`, `css/experiences.css`, `css/concierge.css`, `js/concierge.js`, `js/experiences*.js`, the catalogue, the three-colour design, `js/components.js`, `js/main.js`, all other pages and images. The earlier pre-existing local edits to `events.html`, `components.js` and `main.js` are not part of this release. Scratch copies I created under `htdocs` for the package test were deleted.

## 13. Remaining issues

1. No live model evaluation, provider choice, real-API test, or provider spend limit (Blocked).
2. No legal review, DPA or approved privacy notice (Pending, counsel).
3. KB owner, final approver and wording sign-off not named (Pending, management). Approved seal not made.
4. AOS facts unverified; HTTP not redirected (Pending, you / AOS).
5. Firefox, Safari, Edge, real devices and screen readers not tested.
6. Residual risks documented: prompt-injection prose, file-counter approximation (S-13), the old shared concierge's claims on other pages (out of scope).
7. `images/experiences/*` and page assets must be uploaded; the page also depends on live `style.css`, `components.js`, `main.js` staying as they are.

## 14. Rollback

1. **AI off, page stays:** set `provider` to `none` (or `live.enabled` false) in the private config. Instant.
2. **Remove the concierge UI:** delete the `concierge.css` link and `concierge.js` script lines from `experiences.html` and restore the backed-up `css/experiences.css`.
3. **Full:** restore the pre-deploy backup (take a cPanel backup and copies of every replaced live file first), delete `api/` and `grotta-private/concierge/`, revoke any provider key in its console.

## 15. Separate release decisions

| Decision | Verdict | Why / conditions |
|---|---|---|
| **1. Safe Experiences page deployment, live AI disabled** | **CONDITIONAL GO** | Package is built, scanned and tested. Conditions: your explicit approval; the AOS host check and web PHP facts pass (PHP ≥ 8.1, private folder, permissions); Force HTTPS enabled; backup taken; upload the manifest only (never `components.js`/`main.js`); smoke tests pass afterward |
| **2. Live AI activation** | **NO-GO** | Open: live evaluation meeting approved thresholds and a provider choice; provider terms, DPA and **hard spend limit**; qualified Rwandan legal review and privacy notice; named KB owner/approver and an `approved` seal; AOS outbound HTTPS verified; real-device and screen-reader pass on the live interface. The code will not start a live provider until all four gates and the approved seal exist |
| **3. Full production release** | **NO-GO** | Requires decision 2 plus a day of monitored operation. Approving decision 1 does **not** enable live AI |

## Release checklist

- [ ] Account owner approves safe deployment (decision 1)
- [ ] `aos-hostcheck.php` all PASS; web PHP handler ≥ 8.1; limits confirmed
- [ ] Force HTTPS on; `http://` redirects
- [ ] Backup taken; replaced files saved
- [ ] Private folder created above `public_html`; real config created on host from `config.sample.php` with a 32+ character salt; safe form
- [ ] Upload `release-staging/` per `SHA256SUMS`; `node concierge/tools/release.js compare` shows all MATCH
- [ ] Smoke tests 1 to 11 pass; error log clean; WhatsApp link starts `https://wa.me/250796149891?text=`
- [ ] (Live AI only) evaluation, legal, DPA, spend limit, named approvers, approval seal, device and screen-reader tests, then separate approval
