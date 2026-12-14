# Phase 5, Task 40: Hosting, Infrastructure and Compliance Verification

Date: 2026-11-19. Scope: **verification only.** No code, packages, accounts, credentials, uploads, commits or deployments. The only outside contact was ordinary read-only requests to the public website (the same requests any visitor's browser makes) and reading public documentation.

**Status labels used throughout**

| Label | Meaning |
|---|---|
| **Confirmed** | Observed directly, with the evidence named. |
| **Unconfirmed** | Plausible, but nothing seen proves it. Do not rely on it. |
| **Needs cPanel** | You can check it yourself in cPanel (guide in section 3). |
| **Needs AOS** | Only AOS support can answer or change it. |

Nothing here is assumed to work because XAMPP runs PHP locally. XAMPP proves nothing about the live host.

---

## 1. Hosting findings

### 1.1 What the public site tells us (read-only probes, 2026-11-19)

| Probe | Result | Reading |
|---|---|---|
| `https://grottaresort.rw/` response headers | `HTTP 200`, `Server: Apache`, no `X-Powered-By`, no `Location` | **Confirmed:** Apache is serving the site. No PHP version is leaked (good). |
| `http://grottaresort.rw/` (plain HTTP) | `HTTP 200` with the page, **no redirect to HTTPS** | **Confirmed gap.** The site is reachable unencrypted. The AI endpoint must refuse plain HTTP, and HTTPS should be forced site-wide (see 5.4). |
| `https://www.grottaresort.rw/` | `HTTP 200`, same page | **Confirmed:** both names answer. |
| TLS certificate | Issued to `CN=grottaresort.rw` by *GeoTrust TLS RSA CA G1* (DigiCert group), valid **2026-10-06 to 2027-04-22**. curl accepted it with full verification on this PC. | **Confirmed:** a valid public certificate is installed, with about five months left. Renewal handling (auto-renew or manual) is **Needs cPanel**. |
| HTTP `Date` header vs my PC clock | `07:58:14 GMT` against `07:58:31 UTC`, a 17 s gap that is explained by the command order | **Confirmed (web server only):** the web server clock is correct. The PHP clock is the same machine in practice but is not independently shown. |
| Port 2083 on the domain | Answers `HTTP 200` | **Consistent with cPanel**, but I did not inspect the page body, so this does not identify the product. |
| `/cgi-bin/` and `/.htaccess` | `403` | Weak evidence only. Apache and cPanel return 403 for these whether or not the files exist. |
| `/phpinfo.php`, `/api/` | `404` | **Confirmed:** nothing like that is exposed today. |
| `/js/experiences-data.js` | `404` on the live site | **Confirmed:** the live site is **older than the local project**. The live folder layout for `js/` and `css/` must be checked before Task 47 (staging), because the new work will not simply appear. |

### 1.2 Evidence from the local project

* No PHP file, `.htaccess`, `composer.json`, `package.json` or `api/` folder exists in the project (verified).
* Local dev is XAMPP: Apache 2.4.58, PHP 8.2.12 with curl, openssl, mbstring (verified earlier). **This is not evidence about AOS.**
* [.gitignore](../.gitignore) lists only editor folders. It does not matter for the AI key if the key lives outside the project (recommended in section 4), but a rule for any local test config should be added in Task 42.

### 1.3 Capability matrix

| Capability | Status | How it gets resolved |
|---|---|---|
| Web server is Apache | **Confirmed** | n/a |
| Site served over HTTPS with a valid certificate | **Confirmed** | n/a |
| HTTP redirects to HTTPS | **Confirmed: it does not** | Needs cPanel (Domains / Force HTTPS Redirect), or AOS |
| Server clock correct (web layer) | **Confirmed** | n/a |
| Panel is cPanel | **Unconfirmed** (port 2083 answers; you have said it is cPanel) | You open it, which confirms |
| PHP available at all on this account | **Unconfirmed** | Needs cPanel (MultiPHP Manager) |
| PHP version | **Unconfirmed** | Needs cPanel |
| PHP handler (PHP-FPM, LSAPI, CGI/suPHP, mod_php) | **Unconfirmed** | Needs cPanel (MultiPHP Manager shows it) or AOS |
| cURL extension | **Unconfirmed** | Needs cPanel (Extensions page) or Terminal |
| OpenSSL extension | **Unconfirmed** | same |
| JSON, mbstring, ctype | **Unconfirmed** (json is core in PHP 8) | same |
| `max_execution_time` | **Unconfirmed** | Needs cPanel (MultiPHP INI Editor) |
| `memory_limit` | **Unconfirmed** | same |
| `post_max_size`, `upload_max_filesize` | **Unconfirmed** | same |
| Outbound HTTPS from PHP to an API host | **Unconfirmed**, the biggest technical risk | Needs cPanel Terminal, otherwise Needs AOS |
| TLS verification of outbound calls (CA bundle) | **Unconfirmed** | Terminal test or AOS |
| Folder outside `public_html` for private files | **Unconfirmed** (normal on cPanel) | Needs cPanel (File Manager) |
| PHP can read/write that folder (`open_basedir`) | **Unconfirmed** | Needs cPanel (INI Editor shows `open_basedir`) or AOS |
| File ownership and permissions model | **Unconfirmed** (depends on handler) | Needs cPanel |
| Error log location and size | **Unconfirmed** | Needs cPanel (Errors, Metrics) |
| Terminal / SSH access | **Unconfirmed** | Needs cPanel, else AOS |
| Composer | **Unconfirmed**, and **not required** (cURL is enough) | Optional |
| Cron | **Unconfirmed**, **not required** in the plan | Optional |
| ModSecurity / WAF blocking JSON POSTs | **Unconfirmed** | Staging test (Task 47), or AOS |
| Where AOS physically hosts the data (Rwanda or abroad) | **Unconfirmed** | Needs AOS (matters for the legal questions) |

---

## 2. Local project inspection and design integration

### 2.1 What exists today (verified)

| Item | Finding |
|---|---|
| [experiences.html](../experiences.html) | Loads [css/experiences.css](../css/experiences.css) (line 589), then `experiences-data.js`, **`components.js` (line 1290)**, `main.js`, `experiences.js` (line 1575). The page itself contains **no** concierge markup or class names. |
| Old launcher | Created by `js/components.js` on `DOMContentLoaded`: a `div#gc-holder` appended to `<body>` containing `<button class="gc-launcher" id="gc-launcher">`, `.gc-backdrop` and `.gc-panel`. The launcher fades in 600 ms after load. |
| Old launcher look | `position: fixed; bottom: 2rem; right: 2rem; z-index: 700`; pill shape (100 px radius), blurred dark glass `rgba(14,12,9,.7)`, gold hairline border, a 38 px gold-gradient circle with a slowly pulsing ring, label "Talk to Our Concierge" in Cormorant Garamond italic, sub-label in Jost caps. At ≤700 px it is compact (`bottom/right 1.1rem`, sub-label hidden). At ≤380 px it becomes a circle. |
| Existing mobile rule | [css/experiences.css:195-197](../css/experiences.css#L195-L197): at **≤768 px** `.gc-launcher, .gc-backdrop { display:none !important }`. This file loads only on the Experiences page, so other pages are unaffected. |
| Reduced motion | `css/experiences.css` has `prefers-reduced-motion` rules (3). `components.js` has **none**, so the old pulse ring ignores the setting. The new launcher should respect it. |
| Other fixed elements | Plan bar `.ch-planbar`: `position: fixed; bottom: 1.5rem; z-index: 690`, centred (full width minus 1 rem at ≤768 px). |
| WhatsApp builder | `buildMessage`, `whatsappUrl()`, `showReview` and the test hook `GROTTA_BUILD_WHATSAPP` in `js/experiences.js`; number only in `GROTTA_INQUIRY_CHANNELS` (`250796149891`); email absent. Unchanged since the Phase 4 revision. |
| Documentation | [experiences-inquiry-channels.md](experiences-inquiry-channels.md) matches the source. [experiences-phase5-architecture-plan.md](experiences-phase5-architecture-plan.md) matches the source except for two points corrected in this task: see 2.3 and 6.2. |

### 2.2 How the AI launcher can replace the old one without touching shared code (confirmation, not implementation)

The shared file keeps injecting the old widget on every page. Replacement on the Experiences page is therefore done **from the page's own files**, using only `experiences.html`, `css/experiences.css` and a new Experiences-only script/stylesheet:

1. **Hide the old launcher on this page at all widths.** Extend the existing page-scoped rule so `#gc-launcher` (and its backdrop/panel) are `display:none !important` at every width, not only ≤768 px. Because `display:none` also removes it from the tab order and hit-testing, nothing else is needed. `components.js` still builds the hidden DOM; the cost is negligible. Its global Escape handler stays harmless because the panel can never open.
2. **Add the new launcher in the page** with its own class names (recommended) rather than reusing `.gc-launcher`. This keeps the AI launcher independent of any future change to the shared widget. It copies the old launcher's measurements (`bottom 2rem / right 2rem`, `z-index 700`, same glass, border, gold circle, serif label, compact steps at 700 and 380 px), so the guest sees the same object in the same corner. Parity is proved by screenshot comparison at the five widths in Task 43.
3. **Keep the approved mobile rule.** The new launcher gets the same `@media (max-width:768px){display:none}`. Pure CSS, same breakpoint.
4. **Other pages are unaffected:** the hide rule lives in `experiences.css`, which only `experiences.html` loads, and no shared file changes. `index.html`, `stay.html`, `events.html` and the blog keep the old form widget exactly as it is.

**Issues for management to decide (found while confirming this):**

* **Phones get no AI.** Decisions 1 and 4 together mean that at 768 px and below the old widget is hidden and the new one is hidden too. If most guests browse on phones, the AI would be invisible to them. The Phase 5 plan assumed in-page entry points ("Ask the concierge" in the plan area and the final call to action) which stay visible on phones. **Decision needed:** keep the AI desktop-only, or approve in-page entry points for small screens. This task does not change the rule.
* **Overlap at 769 to about 1100 px.** The plan bar is centred at the bottom (`z-index 690`) and the launcher is bottom-right (`z-index 700`). The old launcher already shared this space, but it is only checked above 768 px now. Task 43 must test 1024 and 769 to 900 px with the plan bar showing.
* **Pulse animation** needs a reduced-motion rule on the new launcher (the old one has none).
* The old label "Talk to Our Concierge / Plan Your Stay" must not be copied: the new wording is a management copy decision, and it must not promise availability or a response time.

### 2.3 Correction to the Phase 5 plan
The plan said the global concierge launcher would stay as it is on the Experiences page. The approved decision now **replaces it on this page**. Plan section 4.6 ("no new floating bubble, existing launcher stays") is superseded by section 2.2 above.

---

## 3. cPanel inspection guide (for the account owner)

**Ground rules:** you only *look* at settings; change nothing unless a step says so. **Never send anyone your cPanel password, an API key or a screenshot that shows one.** Screenshots of settings pages are fine. Take screenshots or copy the visible values into a note and send those. Menu names differ slightly between hosts; if you cannot find one, use the cPanel search box at the top and see "If unavailable".

Log in to cPanel the way you normally do (often `https://grottaresort.rw:2083` or the link AOS gave you).

### Check 1. PHP version and handler: MultiPHP Manager
1. **Where:** cPanel home, search "MultiPHP Manager" (under *Software*).
2. **Look for:** the row for `grottaresort.rw` and the *PHP Version* shown beside it. If there is a *PHP-FPM* switch or a column named "Handler", note it.
3. **Needed:** PHP **8.1 or newer** (8.2 or 8.3 preferred). Note the exact number.
4. **If unavailable:** open a ticket with AOS: "Which PHP version and handler (FPM, LSAPI, CGI, mod_php) does grottaresort.rw use?"

### Check 2. PHP settings: MultiPHP INI Editor
1. **Where:** search "MultiPHP INI Editor" (*Software*). Choose **Basic Mode**, then select the domain `grottaresort.rw` from the dropdown.
2. **Look for and write down these values:** `max_execution_time`, `memory_limit`, `post_max_size`, `upload_max_filesize`, `display_errors`.
3. **Needed:** `max_execution_time` **30 or more** (60 is comfortable); `memory_limit` **128M or more**; `post_max_size` **1M or more**; `display_errors` **Off** (errors must never be shown to visitors).
4. **Extra:** switch to **Editor Mode** and look for `open_basedir`. Write down whether it is set and to what. Do not edit.
5. **If unavailable:** ask AOS for the same values for this domain.

### Check 3. PHP extensions: "Select PHP Version" / "Extensions"
1. **Where:** search "Select PHP Version" (CloudLinux hosts) or "PHP Extensions" / "MultiPHP Manager". Some hosts show the list under *Extensions*.
2. **Look for ticks next to:** **curl**, **openssl**, **json**, **mbstring**, **ctype**.
3. **Needed:** all of these enabled. `curl` and `openssl` are essential. Do not enable anything else.
4. **If unavailable:** use Check 6 (Terminal) or ask AOS: "Are curl and openssl enabled for PHP on grottaresort.rw?"

### Check 4. File Manager and the folders: public vs private
1. **Where:** search "File Manager". Click **Settings** (top right) and tick **Show Hidden Files (dotfiles)**.
2. **Look for:** the left tree starts at your **home folder** (`/home/<account name>`). Inside it you should see **`public_html`** (the public website) and other folders. Folders **beside** `public_html`, not inside it, are private to the web.
3. **Needed:** you can **see the home folder level** and create a new folder there. Do **not create it yet**; just confirm the option "+ Folder" is available at the home level. (Task 42 will name the folder.)
4. **Also note:** whether `public_html` contains the current website (`index.html`, `experiences.html`) and whether a `js` and `css` folder exist, how recent their dates are, and whether `.htaccess` is present. Describe, do not delete or edit.
5. **If the home level is not visible or writable:** this is a blocker for the safest design. Tell AOS and see section 4.

### Check 5. SSL/TLS Status and HTTPS redirect
1. **Where:** search "SSL/TLS Status" (*Security*). Separately, search "Domains" and look for **Force HTTPS Redirect**.
2. **Look for:** a green padlock for `grottaresort.rw` and `www.grottaresort.rw`, the expiry date (I observed 2027-04-22), and whether *AutoSSL* or a manual certificate is used.
3. **Needed:** certificate valid; ideally AutoSSL (renews itself). **Force HTTPS Redirect ON** (today plain `http://` shows the site without redirecting).
4. **Careful:** turning the redirect on changes how all pages load. **Ask before you switch it**; we can test the site afterwards.
5. **If unavailable:** AOS can add the redirect.

### Check 6. Terminal (optional but the best way to test outbound HTTPS)
1. **Where:** search "Terminal" (*Advanced*). Many shared hosts disable it.
2. **If it opens, run these read-only commands one at a time and copy the output:**
   * `php -v`
   * `php -m | grep -i -E "curl|openssl|json|mbstring"`
   * `php -i | grep -i -E "max_execution_time|memory_limit|post_max_size|open_basedir"`
   * `curl -sS -o /dev/null -w "%{http_code} ssl_verify=%{ssl_verify_result}\n" https://www.cloudflare.com/`
   * `curl -sS -o /dev/null -w "%{http_code} ssl_verify=%{ssl_verify_result}\n" https://example.com/`
3. **Needed:** `php -v` shows the web PHP version (caution below); the two extensions appear; the two `curl` lines print `200 ssl_verify=0` (or any HTTP code, with `ssl_verify=0`). That proves outbound HTTPS and certificate verification work from the account. **A timeout or `ssl_verify` other than 0 is a blocker.**
4. **Caution:** the command-line PHP can differ from the PHP your website uses. The web values from Checks 1 to 3 are the ones that count. The Terminal result for outbound HTTPS is still reliable evidence because the network is the same, but a **final proof** from the website's own PHP comes in staging (Task 47).
5. **Do not test with an AI provider key or any provider URL yet.** These commands use neutral public sites on purpose; they send nothing private.
6. **If Terminal is unavailable:** ask AOS: "Can PHP on grottaresort.rw make outbound HTTPS requests (port 443) to external API hostnames with certificate verification? Is there an outbound firewall or allow-list?"

### Check 7. Error logs
1. **Where:** search "Errors" (*Metrics*) for recent Apache errors, and in File Manager look for `error_log` files and a `logs` folder in the home directory.
2. **Look for:** whether logs exist, their size, and whether PHP errors are recorded. Do **not** paste log contents publicly; they may include visitor IP addresses.
3. **Needed:** a place where server errors can be read when something fails; log growth that will not fill the disk quota (check *Disk Usage*).
4. **If unavailable:** ask AOS how to read PHP error logs for this domain.

### Check 8. Account facts to ask AOS in one message (copy and send)
> Hello, we plan to add a small PHP script to grottaresort.rw that calls an external HTTPS API. Please confirm: (1) PHP version and handler for the domain; (2) curl and openssl are enabled; (3) outbound HTTPS on port 443 is allowed with no allow-list; (4) ModSecurity or another firewall will not block JSON POST requests to our own script; (5) where the server is physically located (country); (6) how the account is backed up and who can access backups; (7) SSH or Terminal availability.

### Results sheet (fill and send back)
PHP version; handler; the five INI values; `open_basedir` set (yes/no, value); extensions ticked; home folder visible (yes/no); Force HTTPS state; certificate expiry and AutoSSL (yes/no); Terminal available (yes/no) with the five command outputs; AOS reply for outbound HTTPS, WAF and server location.

---

## 4. Private configuration recommendation

### 4.1 What must be stored, in descending sensitivity

| Item | Sensitivity | Recommended location | Never |
|---|---|---|---|
| AI provider API key | **Secret** | A config file in a private folder **above `public_html`**, e.g. `/home/<account>/grotta-private/ai-config.php` | In JS, HTML, the Git repo, `public_html`, an email, a chat, or a screenshot |
| Application settings (model, limits, allowed origin, budget) | Internal | Same file | In the browser |
| Rate-limit counters and daily budget counter | Internal, no content | `grotta-private/state/` | Public folder |
| Runtime logs (counts, latency, error codes, no message text) | Internal | `grotta-private/logs/` with a size cap | Public folder |
| Temporary files | Internal | `grotta-private/tmp/` | `public_html` |

### 4.2 Why this is the safest location
Files above `public_html` have **no URL**, so a mistake in Apache rules, a missing `.htaccess`, a backup copy placed in the web folder, or a misconfigured handler cannot expose them. The public script (`public_html/api/...`) only `require`s the private file by path.

### 4.3 Conditions that must hold (all **Unconfirmed** until Checks 2, 4 and 8)
* The home folder is writable by you and readable by the PHP process. If `open_basedir` is set, it must **include** the private folder (it normally includes the home directory).
* **Permissions depend on the handler.** Under PHP-FPM/LSAPI/suPHP, PHP runs as your account, so the folder can be `0700` and the files `0600` (owner only). Under old `mod_php` (running as `nobody`), `0600` would fail and `0640` or group access would be needed, which is less private. The handler therefore decides the exact permission numbers; do not set them yet.
* The key file contains PHP that returns an array (or `define`s), so a direct request to it would execute and print nothing rather than reveal text, but it sits above the web root, so it should never be requested at all.

### 4.4 If a private folder is impossible (fallbacks, in order, each worse)
1. **Ask AOS to allow it** (often just an `open_basedir` adjustment). Best fix.
2. **Inside `public_html` but hardened:** a non-guessable folder name, a PHP file (never `.json` or `.env`, which download as text), `Require all denied` in a folder `.htaccess`, directory listing off. **Risk:** one broken or ignored `.htaccess` exposes the key; backups and file managers copy it; you cannot easily prove protection except by testing.
3. **Do not proceed with a key in the website folder.** Use a different location for the gateway (a small separate service that holds the key). That reopens hosting and data-location decisions and needs your approval before any plan.

### 4.5 Other protections that apply either way
* **Rotation:** the key can be replaced in the provider console and the one config file, with no page changes. Plan to rotate if cPanel access changes hands.
* **Who can read it:** anyone with cPanel, File Manager, FTP, SSH or backups can. Keep those accounts few, with strong unique passwords and two-factor sign-in if AOS offers it. **A hard monthly spend limit at the provider is the final backstop** if the key ever leaks.
* **Backups:** cPanel backups include the home folder and therefore the key. Ask AOS who can restore or download them (Check 8, item 6).
* **Repository:** the real key file must never exist inside the project folder. Only a placeholder template (`ai-config.sample.php`, no key) belongs in the repository.

---

## 5. Security requirements for the gateway (carried into Task 42)

### 5.1 Must-have, confirmed as requirements
1. Key and settings read from the private folder only; **fail closed** (clean fallback page, nothing leaked) if missing.
2. `POST` only; JSON only; body **≤ 16 KB**; ≤ 12 messages; each ≤ 1,000 characters; reject anything else.
3. HTTPS only: the script refuses a request that did not arrive over HTTPS. Same-origin check on `Origin`/`Host`.
4. Rate limits per visitor (hashed or truncated IP, never stored raw) and per session; **daily and monthly global ceilings**; a **provider-side hard spend limit** as the backstop.
5. Outbound calls with certificate verification **on**, short connect and total timeouts, redirects off.
6. No message text in logs. Logs hold counts, latency, status and token usage only. Retention capped (for example 30 days).
7. No stack traces, provider names, model names or keys in any visitor-facing response.
8. The model has **no tools and no data access**. Output is structured data, validated server-side, rendered as text, not HTML.
9. Prices, inclusions and conditions come from the catalogue, never from the model's wording.

### 5.2 Honest limits
* IP-based rate limiting is imperfect behind shared networks and can be bypassed by determined scripts. Same-origin checks deter casual misuse only. The spend limit is the real protection.
* File-based counters on shared hosting can race under heavy parallel load. Use file locking, accept small inaccuracies, and keep ceilings conservative.
* Prompt injection cannot be fully prevented ([OWASP LLM01](https://genai.owasp.org/llmrisk/llm01/)); the design limits what a hijacked reply can do.

### 5.3 Compliance security link
Law 058/2021 Article 47 requires appropriate technical measures to prevent loss, damage or destruction of personal data, risk assessment and periodic verification of the safeguards (see 6.1).

### 5.4 Prerequisite found in this task
**Force HTTPS** is not currently on (1.1). It must be on before launch so guests do not use the concierge over plain HTTP.

---

## 6. Rwanda data-protection and compliance research

**This section is research, not legal advice, and the proposed system is not declared compliant.** The statute text below was read from a Laws.Africa/RwandaLII copy of *Law No. 058/2021 of 13/10/2021* (in force 15 October 2021), generated February 2024. It is **not** the Official Gazette; confirm against the Gazette. The data protection authority's own FAQ was read at [dpo.gov.rw/faqs](https://dpo.gov.rw/faqs).

### 6.1 Confirmed from the statute text and the authority's FAQ

| Topic | What the text says (paraphrase unless quoted) | Source |
|---|---|---|
| Personal data | "any information relating to an identified or identifiable natural person who can be identified, directly or indirectly, in particular by reference to an identifier such as a name, an identification number, location data, an online identifier…" | Art. 3(1) |
| Sensitive data | Includes health status and **"family details"**, among others | Art. 3(2) |
| Processing | Any operation on personal data, including collection, access, storage, transmission | Art. 3(4) |
| Controller and processor | The controller decides purposes and means; the processor acts on the controller's behalf | Art. 3(19), (24) |
| Processor contract | A **written contract** between controller and processor is required; the processor must give "sufficient guarantees" of appropriate technical and organisational measures | Art. 4 |
| Registration | Anyone acting as controller or processor must register with the supervisory authority, the **National Cyber Security Authority (NCSA)**; certificates are issued within 30 working days of a complete application; existing operators had until 15 Oct 2023 | Arts. 29 to 31, 36, 67; DPO FAQ |
| Principles | Lawful, fair, transparent; specified purposes; relevant to the purpose; accurate; kept identifiable **no longer than necessary** | Art. 37 |
| Duties | Appropriate measures, a record of processing operations, and **impact assessments** where processing is high risk, a listed trigger being **"new technologies used to process personal data"** | Art. 38 |
| Data protection officer | Designation is mandatory per the authority's FAQ | Art. 40; FAQ |
| Information to give at collection | Controller identity and contacts; purposes; recipients; whether providing data is voluntary; right to withdraw consent; rights of access, rectification, restriction, erasure, objection; existence of automated decision-making and the logic; **storage period**; right to appeal to the authority; where applicable, **transfer outside Rwanda and its security** | Art. 42 |
| Lawful basis (list) | Consent; contract or pre-contract steps at the person's request; legal obligation; vital interests; public interest; **legitimate interests** unless overridden; research | Art. 46 |
| Consent | Must be freely given, informed and specific; may be oral, written or electronic; the controller must be able to demonstrate it | Arts. 6, 7 |
| Children | Special rules for a child's data; parental consent under 16 per the FAQ | Art. 9; FAQ |
| Security | Appropriate, reasonable technical measures; identify foreseeable risks; verify safeguards regularly; keep them updated | Art. 47 |
| Breach | Controller notifies the authority within **48 hours** of becoming aware; processor notifies the controller within 48 hours | Art. 43 |
| **Transfer abroad** | A controller or processor may transfer to a third party outside Rwanda if (1) the authority has **authorised it after proof of appropriate safeguards**, or (2) the data subject **consented**, or (3) it is **necessary** for a contract with the data subject or steps taken at their request, or in other listed cases including compelling legitimate interests that are non-repetitive and limited to few data subjects | Art. 48 |
| Transfer contract | A **written contract** setting out roles and responsibilities is required; the authority **may** set the form by regulation, may require proof of compliance, and may prohibit or suspend transfers | Art. 49 |
| Storage abroad | Data is stored **in Rwanda**; storing it outside Rwanda is allowed only with a **valid registration certificate authorising it** | Art. 50 |
| Retention | Keep until the purposes are fulfilled, unless a listed ground applies; then **destroy** it in a way that prevents reconstruction | Art. 52 |
| Authority route | The FAQ says authorisation for transfers is requested **during registration**, or later by amending the certificate; the registration application must state the **country** of transfer | Art. 30(7), 48; FAQ |

### 6.2 Correction to the earlier plan
The Phase 5 plan relied on secondary sources that said standard contractual clauses were issued by the authority in February 2024. **I could not confirm that from an official source in this task.** The statute says only that the authority *may* set the contract form by regulation (Art. 49). Treat "SCCs exist" as **Unconfirmed**; ask the authority or counsel.

### 6.3 Interpretation (reasoned, not settled)
These are my readings and need a Rwandan lawyer to confirm.
1. **Guest chat text may well be personal data.** Anonymous questions ("what is there to do with kids?") may not be. But guests will type names, dates, party composition and health or mobility needs. Combined with an **IP address (an "online identifier")** seen by our server, the conversation can become identifiable. **Health status and family details are sensitive data by definition (Art. 3(2)).** A family stating children's ages, or a guest describing a mobility condition, is likely sensitive.
2. **Roles:** Grotta Resort is most likely the **controller** of chat text. The AI provider acts as a **processor** (Art. 4 contract needed). The web host (AOS) also processes data when it stores logs or rate-limit files. Whether the provider might also be a controller for its own purposes depends on its terms.
3. **Transfer:** sending chat text to a provider's servers outside Rwanda is a transfer under Art. 48. The practical routes are **NCSA authorisation** (typically through or after registration) and/or the guest's **consent**. Whether pre-contract necessity (Art. 48(3)(a)) applies to a pre-sales chat is uncertain; relying on it needs legal advice.
4. **Storage:** if the provider retains prompts (even for a limited time), Art. 50 (storage outside Rwanda needs a registration certificate authorising it) may apply. This depends on what the provider actually retains (6.5 below).
5. **Impact assessment:** a hosted AI is arguably "new technology" under Art. 38, so a short impact assessment is prudent.
6. **Consent versus legitimate interests:** consent is easiest to evidence if the panel shows a clear notice and a "continue" action **before** the first message. It does not remove the need for the controller to be registered and to have a processor contract.
7. **Data minimisation:** the design already collects no accounts, no email, no phone and stores no transcript on our server. That helps but does not remove the questions above, because the text still reaches the provider.
8. **Children:** the concierge must not ask for children's personal details. Say "number of children" at most, not names.

### 6.4 Questions for a qualified Rwandan lawyer (and, if needed, the authority)
1. Is Grotta Resort **registered with NCSA** as a controller, and does its certificate **list transfers abroad and storage abroad**? If not, what is the process and timeline (the FAQ cites 30 working days)?
2. Does sending **pre-booking chat text** to an overseas AI provider need **NCSA authorisation** (Art. 48(1)), **guest consent**, or can another ground apply? Which is safest for a hotel website?
3. If the provider keeps data for a short period (for example 30 days), does that count as **storage outside Rwanda** (Art. 50) requiring a registration certificate?
4. Has the authority published the **contract form** for transfers (Art. 49(2)) or **standard clauses**? Which provider terms satisfy the written-contract requirement?
5. Is an **impact assessment** required (Art. 38) and what format does the authority expect?
6. What **privacy notice** wording and placement does the authority accept for a website chat (Art. 42), and does it need Kinyarwanda or French versions?
7. Who is Grotta's **designated data protection officer** (Art. 40)?
8. How should the **48-hour breach notification** (Art. 43) work if the provider or host reports an incident?
9. If **hosting by AOS is abroad**, does the website already involve storage outside Rwanda today (for logs and rate-limit files)?
10. Is any **cookie or sessionStorage notice** needed for the in-browser conversation memory?

### 6.5 What the AI provider's published terms say (Anthropic, as read on 2026-11-19; the provider is not yet approved)
From [Anthropic's API and data retention page](https://platform.claude.com/docs/en/manage-claude/api-and-data-retention), quoted or closely paraphrased:
* "Retained data is never used for model training without your express permission."
* "Conversation content (your prompts and Claude's outputs) is not retained by default; the exception is Covered Models, which require 30-day retention." The Covered Models listed are **Fable 5.2, Mythos 5.2, Fable 5.1, Mythos 5.1, Fable 5 and Mythos 5**. Sonnet 5.5 and Haiku 5.5 are **not** in that list on the page as read; re-check at purchase time.
* Prompt caching: prompts and outputs are not stored; cache data is held in memory for the cache lifetime and then deleted.
* Structured outputs: only the JSON **schema** is cached, for up to 24 hours.
* Zero-data-retention is a **negotiated arrangement** by organisation, not a switch you flip.
* The page points to a separate *commercial data retention policy* for ordinary retention rules. **I did not read that article**, so ordinary (non-ZDR) retention periods, abuse-monitoring retention and the data processing agreement are **Unconfirmed** for now.
* These are the provider's claims. Whether they satisfy Rwanda's law is a legal question (6.4).

---

## 7. AI provider readiness requirements

**No provider is approved and no account has been created.** To compare providers fairly, collect these facts **from each provider's official documents** and record the date read. Anthropic is the only provider checked this way so far.

| Requirement | What to verify | Anthropic (official, 2026-11-19) | Others |
|---|---|---|---|
| PHP/cURL compatibility | A plain HTTPS REST API that cURL can call; documented JSON request format | Official REST API; SDK for PHP exists but is **not needed** (cURL is enough) | Unchecked |
| API security | Key-based auth, HTTPS only, key revocation and rotation, per-key restriction | Keys in Console; rotation possible | Unchecked |
| Data retention and training | Default retention, training use, abuse-monitoring retention, deletion on request, ZDR availability | See 6.5; ordinary retention policy **not yet read** | Unchecked |
| Regional processing and transfer terms | Where data is processed; data residency options; **data processing agreement** and transfer clauses; sub-processors | **Unconfirmed**; obtain and read the DPA before any purchase | Unchecked |
| Response quality | Run the same conversation test set (Task 46) | Not yet evaluated | Not evaluated |
| Pricing | Per-million-token input/output, cache pricing, long-prompt surcharges | Sonnet 5.5 $2 / $10, cache read $0.10, cache write $2.50; Haiku 5.5 $0.10 / $0.50, cache read $0.01 (**up to 100K-token prompts**, higher above), per [Anthropic pricing](https://platform.claude.com/docs/en/about-claude/pricing), read 2026-11-17 | Third-party only so far; verify officially |
| Rate limits | Requests and tokens per minute at the starting tier | Per-tier limits exist; the exact starting tier is **Unconfirmed until an account exists** | Unchecked |
| Usage controls | Hard monthly **spend limit**, alert thresholds, per-workspace limits | [Workspaces docs](https://platform.claude.com/docs/en/manage-claude/workspaces) describe per-workspace monthly spend caps and alerts. Note: a workspace limit must be lower than the organisation's; the Default Workspace cannot have a limit, so **create a dedicated workspace** | Unchecked |
| Failure handling | Documented errors (429, 5xx, overload), retry guidance, status page, timeouts | Standard HTTP error model; the gateway will not rely on retries beyond one | Unchecked |
| Contract | Terms of service, DPA, who signs, billing country, invoice currency | **Unconfirmed** | Unchecked |

**Decision gate:** do not create an account until section 6.4 questions 1 to 4 have an answer, because the account's terms and region are part of the legal answer.

---

## 8. Catalogue readiness: decisions needed from management

Verified again against [js/experiences-data.js](../js/experiences-data.js). **Nothing has been invented or edited.** The AI will say "not published" for anything missing and offer WhatsApp.

### 8.1 Four journey inclusions with no catalogue record
Decision for each: *real and included in the journey price?* / *separately priced?* / *remove the wording?* / *what exact words may the concierge use?*

| # | Journey | Inclusion line |
|---|---|---|
| J1 | Wellness Escape (from $210/night) | Guided yoga & meditation |
| J2 | Romance Journey (from $260 per couple/night) | Private cave dinner |
| J3 | Romance Journey | Rooftop stargazing + jacuzzi |
| J4 | Ultimate Rwanda (from $325, custom quote) | Full wellness programme (what does it contain?) |

### 8.2 Commercial decisions (owner: management; answer per item)
1. **Price basis** is missing for **38 of 42** records (per person, per group, per session, per hour, per night?). Highest priority.
2. **Conditions** are missing for **33 of 42**: minimum age or height, fitness and health notes, group size limits, what to bring, weather and cancellation effects.
3. **Prices not published, so the concierge will say "confirmed by the team":** gorilla trekking basis (shows `$600+`, permit excluded), golden monkey, bonfire evenings (by arrangement), cave exploration price and package, cave café (à la carte), plus 15 cards with blank prices: volcano hiking, Virunga experience, sunset trails, kayaking, fishing, bike rental, community visits, cultural performances, Sawa, Sooko, Ikirenge, local beer brewing, chocolate experience, Bigogwe coffee tasting, Musanze nature walk. For each decide: publish a figure and basis, or "on request".
4. **On-request items** (cave exploration, e-bike tour, golden monkey, photography walks): confirm who sets the price and the usual lead time.
5. **Missing facts:** durations for Pétanque, Cave Spa and E-Bike Tour; locations for Photography Walks and Cultural Performances; infra-red sauna session length; heritage welcome hours.
6. **E-bike operator** (external operators confirmed earlier): name the operator or say "arranged with a partner".
7. **Cave Spa:** opening timeline; the concierge may only say "coming soon".
8. **Policies the concierge cannot answer today:** opening hours, availability rules, booking lead times, deposits, cancellation, payment methods, child and infant pricing, discounts, airport or park transfers, accessibility, dietary needs, languages. For each, supply approved wording or leave it as "ask the team".
9. **WhatsApp:** who answers, in which hours. (The website will **not** promise a response time.)
10. **Naming:** Ubute spelling, Bigogwe naming, the Virunga and chocolate image questions already logged as `Q-` codes (21 distinct codes across 35 records).
11. **Owner:** who updates the catalogue and rule file after launch, and how often it is reviewed.

---

## 9. Design integration confirmation (replacement AI icon)

| Requirement | Confirmed approach |
|---|---|
| Replaces the floating "Talk to Our Concierge" on the **Experiences page only** | Page-scoped CSS hides `#gc-launcher` at all widths. New launcher is page-local. No shared file changes. |
| Same bottom-right position | `bottom: 2rem; right: 2rem` (compact `1.1rem` at ≤700 px), `z-index: 700`, copied from the old launcher |
| Same luxury identity | Same dark glass, gold hairline, gold-gradient circle, Cormorant italic label, Jost caps sub-label. Verified by screenshot comparison at five widths in Task 43. |
| Existing mobile rule kept | The new launcher is hidden at ≤768 px with the same breakpoint |
| Other pages untouched | Yes: `experiences.css` loads only on `experiences.html` |
| Animation | Same slow fade-in; pulse ring now respects `prefers-reduced-motion` (an improvement over the old one) |
| Accessibility | A real `<button>` with an accessible name; panel semantics (`role="dialog"`, focus management) in Task 43 |
| Open questions | Phones get no AI under the approved rules (2.2); plan-bar overlap at 769 to 1100 px; new label wording must not promise availability |

---

## 10. Go / no-go assessment for Phase 5 implementation

| Area | Verdict | Why |
|---|---|---|
| Design integration | **GO** | Replacement is possible with page-local files only (section 2.2). Needs the phone decision. |
| Catalogue knowledge base (Task 41) | **CONDITIONAL GO** | Can start now: build the snapshot and rules, and show "not published" where facts are missing. Quality of price answers depends on section 8. |
| Hosting | **NO-GO until verified** | PHP version, cURL, outbound HTTPS, timeouts and a private folder are all unconfirmed. Plain HTTP is not redirected today. |
| Private configuration | **NO-GO until verified** | Safest design depends on Checks 2 and 4 (`open_basedir`, writable home folder, handler). |
| Legal / compliance | **NO-GO** | Transfers abroad need an answer on NCSA registration/authorisation, consent, storage and the processor contract (section 6.4). Not declared compliant. |
| Provider and spend controls | **NO-GO (not started)** | No account exists. The provider's DPA, retention terms and starting rate limits are unread or unconfirmed. |
| Gateway build (Task 42) | **NO-GO** | Blocked by the hosting, private-config, legal and provider rows. |

**Overall: NO-GO for building the AI backend today. Conditional GO for preparation work** (knowledge base, copy decisions, legal questions, cPanel checks). The blockers are information gaps, not design flaws.

### Exit criteria to move to GO
1. Results sheet from section 3 returned, with PHP 8.1+, cURL and OpenSSL on, `max_execution_time` ≥ 30, a writable private folder and outbound HTTPS shown to work.
2. Force HTTPS enabled (or a dated plan to do so).
3. Written answers to legal questions 1 to 4, and a decision on the privacy notice.
4. Provider chosen with its DPA and retention terms read, a dedicated workspace created, and a hard monthly spend limit set, all by the account owner.
5. Section 8 answers for at least the price-basis and conditions gaps on the items the concierge will recommend most, and the four journey inclusions decided.

---

## 11. Exact next actions and owners

| # | Action | Who | Needed before |
|---|---|---|---|
| 1 | Run **Checks 1 to 5 and 7** in cPanel and fill the results sheet. No passwords or keys shared. | **You** (account owner) | Task 42 |
| 2 | Try **Check 6 (Terminal)**. If unavailable, say so. | **You** | Task 42 |
| 3 | Send the **AOS message** in Check 8. Ask for the server location and backup access. | **You** | Task 42 |
| 4 | Approve or schedule **Force HTTPS** after checking nothing breaks. | **You / AOS** | Launch |
| 5 | Engage a **Rwandan data-protection lawyer** with questions 1 to 10 in 6.4; confirm NCSA registration status and the data protection officer. | **Management** | Provider account |
| 6 | Decide the **phone question** (2.2): desktop-only, or in-page entry points on small screens. | **Management** | Task 43 |
| 7 | Answer the **catalogue decisions** in section 8, starting with the four journey inclusions and price bases. | **Management / catalogue owner** | Task 41 |
| 8 | After 1 to 5 are answered: shortlist providers, read each provider's DPA and retention policy, create the account and a **dedicated workspace with a hard monthly spend limit**. | **You** (never share the key) | Task 42 |
| 9 | Review the results sheet, update this document's status labels, issue the go/no-go for Task 41/42. | **Claude** | after 1 to 3 |
| 10 | Task 41 (knowledge base) can start in parallel once item 7 is partly answered. | **Claude** | n/a |

---

## Sources
* Law No. 058/2021 (Laws.Africa/RwandaLII copy, generated Feb 2024; confirm against the Official Gazette): [rwandalii.org](https://rwandalii.org/akn/rw/act/law/2021/58/eng@2021-10-15/source.pdf)
* Data Protection and Privacy Office FAQ (official): [dpo.gov.rw/faqs](https://dpo.gov.rw/faqs)
* Secondary commentary (not relied on for conclusions): [PwC Rwanda alert](https://www.pwc.com/rw/en/assets/pdf/legal-alert-navigating-cross-border-data-transfer.pdf), [dataprotection.africa on Rwanda](https://dataprotection.africa/rwanda/)
* Anthropic, API and data retention (official): [platform.claude.com](https://platform.claude.com/docs/en/manage-claude/api-and-data-retention)
* Anthropic, pricing (official): [platform.claude.com](https://platform.claude.com/docs/en/about-claude/pricing); workspaces and spend limits (official): [platform.claude.com](https://platform.claude.com/docs/en/manage-claude/workspaces); the search result page for rate limits shows conflicting statements about per-workspace rate limits, so verify in the Console.
* OWASP LLM01 Prompt Injection: [genai.owasp.org](https://genai.owasp.org/llmrisk/llm01/)
