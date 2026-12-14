# Phase 5, Stage 2: Controlled Production Release Plan

Date: 2026-11-19. **Nothing here has been deployed and nothing will be without your explicit approval.** This is the plan, the exact file lists, the checks and the rollback. Two separate approvals are involved: **(1)** deploying the Experiences page and the concierge in the **safe configuration (live AI off; no guest message leaves the site)**, and **(2)** enabling live AI later, which additionally needs every release gate closed.

**State of the live host today** (read-only probes, 2026-11-19): Apache; valid TLS certificate to 2027-04-22; **plain `http://` is not redirected to HTTPS**; and the live site is **older than local**: `js/experiences-data.js`, `js/concierge.js` and `api/concierge.php` all return 404. So the Experiences page itself (Phases 1 to 4) must be deployed for the concierge to have anything to attach to. That is a bigger change than the concierge and is **part of approval (1)**.

## 1. Order of operations

1. **Before anything:** the account owner completes the cPanel checks and the AOS message in the [Task 40 guide](experiences-phase5-task40-verification.md) and enables **Force HTTPS** (item A6 on the approval sheet).
2. **Backup:** cPanel full backup (or Backups > partial: Home Directory and databases if any), **plus** download copies of every live file about to be replaced (list in section 2). Record the date.
3. **Create the private area** above `public_html` and the production config in its **safe form** (`provider` `none`, every approval `false`).
4. **Upload** the files in section 2 to the **staging path** first (a non-public folder or an unlinked path), run the smoke tests, then upload to the live path.
5. **Post-deployment verification** (section 6). If anything is wrong, **roll back** (section 7).
6. **Later, only with every gate closed:** enable live AI (section 8).

## 2. Exact files

**Upload to `public_html` (website):**

| File | Note |
|---|---|
| `experiences.html` | The approved Experiences page, **with one edit at deploy time**: change `data-endpoint="concierge/public/concierge.php"` on the `concierge.js` script tag to `data-endpoint="api/concierge.php"` |
| `css/experiences.css`, `js/experiences-data.js`, `js/experiences.js` | Phases 1 to 4 (page, catalogue, WhatsApp flow). Currently **not** on the live site |
| `css/concierge.css`, `js/concierge.js` | The concierge interface |
| `images/experiences/*` and any other asset the page references | Verify the page's image list before upload (not part of this task's diff) |
| `api/concierge.php` | From `concierge/public/concierge.php`, **with one edit**: replace `dirname(__DIR__)` in the `$privateBase` line by the absolute private path (below) |
| `api/.htaccess` | From `concierge/public/.htaccess` (`Options -Indexes`, `Require all granted`) |

**Upload to the private area `/home/ACCOUNT/grotta-private/concierge/` (outside `public_html`):**

| Path | Note |
|---|---|
| `src/` (all `.php`, including `Provider/`) | The gateway |
| `kb/*.json` and, once approved, `kb/manifest.json` | Knowledge base; `manifest.json` only after sealing at approval |
| `config/config.php` | **Created on the host** from `concierge/config/config.sample.php`; the real salt is generated on the host and never put in Git or a chat |
| `var/state/`, `var/log/` | Empty folders created on the host |

**Never upload:** `concierge/tests/`, `concierge/eval/`, `concierge/tools/`, the local `concierge/config/config.php` (development settings), `concierge/var/`, `concierge/.htaccess`, `docs/`, node tooling, screenshots, `.claude`, or any provider key.

**Must remain untouched on the host:** `index.html`, `stay.html`, `events.html`, `blog*`, every other page and asset, `js/components.js`, `js/main.js`, `css/style.css`, and the existing site's `.htaccess` and mail/DNS settings. (`css/experiences.css` is replaced only on the Experiences page's own stylesheet; the old shared concierge keeps working on every other page.)

## 3. Private configuration (safe form)

* Copy `config.sample.php` to `/home/ACCOUNT/grotta-private/concierge/config/config.php`, edit the three `ACCOUNT` paths, and generate a **32+ character random salt on the host** (cPanel Terminal: `openssl rand -hex 32`, or a password generator; paste it into the file, not into a message).
* Leave `provider` as `none`, `live.enabled` `false` and every `live.approvals.*` `false`. With this configuration **no guest text is ever sent anywhere**: every conversation request returns the calm unavailable state, the greeting and all rules-based replies still work, and the WhatsApp planner is unaffected. (Verified locally with the sample.)
* The gateway **refuses to run in production** with a short or placeholder salt, HTTPS not required, a missing folder setting, or the KB manifest not required; it then serves the same calm state (tested).
* Permissions: private folders `0700`, files `0600` (if the PHP handler is `mod_php` running as another user, `0640`/`0750` may be needed; decide from MultiPHP Manager's handler). The entry file `0644`. If a key file is ever created: `0600`, its own file, outside the web root.

## 4. Gateway endpoint

* `https://www.grottaresort.rw/api/concierge.php` (same origin as the page; no CORS).
* The page sends `POST` JSON; the gateway requires HTTPS (once Force HTTPS is on), an `Origin` equal to the page's origin, `application/json`, at most 16 KB.
* If AOS fronts PHP with a proxy, set `trusted_proxies` to that proxy's address so visitor limits use the real client address (Task 40 item 8).

## 5. Smoke tests (staging, then live)

| # | Test | Expected |
|---|---|---|
| 1 | `GET /experiences.html` | 200; page loads; **one** concierge launcher; old launcher hidden |
| 2 | `POST /api/concierge.php` with `{"v":1,"action":"start","messages":[]}`, `Content-Type: application/json`, `Origin: https://www.grottaresort.rw` | 200, `mode: rules`, greeting |
| 3 | Same with `{"v":1,"action":"message","messages":[{"role":"user","text":"sauna"}]}` | 200, `mode: fallback`, `reason: ai_unavailable`, `engine: none` (safe configuration) |
| 4 | `GET /api/concierge.php` | 405 |
| 5 | POST without `Origin`, and with `Origin: https://evil.example` | 403 |
| 6 | POST over `http://` (after Force HTTPS) | redirected to HTTPS, or 403 |
| 7 | Browse to `/grotta-private/`, `/concierge/`, `/api/../src/` | 404 / 403 (the private area has no URL) |
| 8 | In the browser: open the concierge; see the unavailable state with *Browse* and *Prepare my WhatsApp message*; add an experience with the page's own button; review the WhatsApp message; link starts `https://wa.me/250796149891?text=` | All work; nothing says "sent" |
| 9 | Resize to 1440 / 1024 / 768 / 430 / 390; reduced-motion on | Launcher clear of the plan bar; no overflow |
| 10 | cPanel **Errors** log and `var/log` | No PHP warnings; log lines contain **codes only** (e.g. `ai_not_enabled`), no guest text |
| 11 | Other pages (home, stay, events) | Unchanged; the old shared concierge still works there |

## 6. Post-deployment verification

Re-run the local acceptance commands against the host where possible (`curl` smoke tests above), watch the error log for 24 hours, confirm the visitor counters and log files appear in `var/` with correct permissions and no content, and keep the pre-deploy backup for at least 30 days.

## 7. Rollback

| Level | When | Action | Effect |
|---|---|---|---|
| **1. Turn the AI off, keep the page** | Any doubt about AI behaviour | Set `provider` to `none` (or `live.enabled` false) in the private config | **Instant**, no file upload; every request returns the calm unavailable state; WhatsApp flow unchanged |
| **2. Remove the concierge UI** | UI problem | Delete the `<script src="js/concierge.js">` and `<link … concierge.css>` lines from `experiences.html` **and** restore the backed-up `css/experiences.css` (so the old shared launcher returns on this page) | The page behaves as before this work |
| **3. Full rollback** | Serious problem | Restore all backed-up files; delete `api/` and `grotta-private/concierge/`; if a key exists, **revoke it in the provider console** | Site returns to the pre-deploy state |

## 8. Enabling live AI later (separate approval)

Only when **all** are true and recorded: legal review done and privacy notice approved (`legal_review`, `privacy_notice`); knowledge base content approved and sealed (`management_content`); provider terms accepted, account created by the owner with a **hard monthly spend limit**, and the live evaluation passed the approved thresholds (`provider_terms`). Then: put the key in its own private file; set `provider` `live`, `live.enabled` true, vendor, model, `api_key_file`, and the four approvals true; run the synthetic smoke test; watch the first day. **Outbound HTTPS from the host must have been verified** (Task 40 check 6) before this step; if it fails, the gateway degrades to the calm state and logs `provider_network`.

## 9. What is NOT done and why

No upload, deployment, account, key, commit or push occurred. AOS facts (PHP version and handler, cURL, OpenSSL, outbound HTTPS, private-directory permissions, timeouts, firewall, backups) are **unverified**: they need the account owner's cPanel results or AOS support. The built-in PHP server tests prove nothing about AOS.
