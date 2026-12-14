# Phase 5, Stage 2: Privacy and Rwanda Legal Pack (for management and counsel)

Date: 2026-11-19. **This is preparation for legal review, not legal advice, and it does not declare the concierge compliant.** It is a **mandatory release gate**: live AI processing of real guest messages stays **disabled** (and cannot be enabled by configuration) until qualified Rwandan counsel has reviewed it and management has recorded approval.

**Legal sources.** *Law No. 058/2021 of 13/10/2021 on the protection of personal data and privacy* (in force 15 October 2021), read from the Laws.Africa / RwandaLII copy ([PDF](https://rwandalii.org/akn/rw/act/law/2021/58/eng@2021-10-15/source.pdf); **not the Official Gazette**, so counsel should confirm against the Gazette), and the supervisory authority's own FAQ at [dpo.gov.rw/faqs](https://dpo.gov.rw/faqs). Article numbers below are from that copy. I did **not** find, in an official source, any published standard contractual clauses or regulation fixing the transfer-contract form (Art. 49(2) says the authority *may* do so): treat that as an open question.

---

## 1. Data-flow diagram

```
 GUEST'S BROWSER (Experiences page)                       GROTTA / AOS HOSTING (shared PHP host)                    AI PROVIDER (outside Rwanda)
 ┌─────────────────────────────────┐   HTTPS POST (same    ┌───────────────────────────────────────┐  HTTPS   ┌──────────────────────────────┐
 │ types a question                │   origin only)        │ gateway (PHP)                         │ (server- │ model API                    │
 │ conversation + state kept in    │ ───────────────────►  │  - validates, rate-limits             │  side,   │  receives ONLY:              │
 │ this tab (sessionStorage),      │                       │  - builds the prompt                  │  key in  │   rules + public catalogue   │
 │ cleared by "New conversation"   │ ◄───────────────────  │  - validates the model's reply        │  private │   + last ≤12 messages        │
 │ or when the tab closes          │   reply + facts       │  - renders prices/status itself       │  file)   │   + state codes              │
 └──────────────┬──────────────────┘   rendered by the app │  - stores NO message, logs NO text    │ ───────► │  returns structured JSON     │
                │                                          └───────────────────────────────────────┘ ◄─────── └──────────────────────────────┘
                │ guest taps "Review my WhatsApp message", reviews it, then presses SEND in WhatsApp (their own action)
                ▼
 WhatsApp (Meta) ─► Grotta team   [outside the AI flow: only what the guest chose to include]
```

## 2. What is sent to the AI provider (and what is not)

| Sent (per request) | Notes |
|---|---|
| House rules (fixed text) | Same for every guest |
| The approved catalogue (public experience and journey information, ~5,700 tokens) | Already public on the website; **no personal data** |
| The guest's last messages (at most 12 messages, each at most 1,000 characters) **as typed** | **May contain personal data if the guest types it.** This is the main privacy exposure |
| Conversation state, as codes only: stage, interest codes (e.g. "wellness"), party-size numbers, a time-band code, experience ids in the plan or shown, journey id, a turn count | No free text, no names |

| **Not** sent |
|---|
| IP address, user agent, headers, cookies, device data (used only to make a salted hash for rate limiting; verified by test that none reaches the provider) |
| Name, phone number, email, dates or notes from the page's inquiry form |
| The WhatsApp number, links or any account identifier |
| Any stay-page, room, rate or policy data |

## 3. What is retained, and where

| Where | What | How long | Notes |
|---|---|---|---|
| Guest's browser (sessionStorage) | The conversation and state | Until the tab closes, "New conversation", or **two idle hours** (enforced and tested) | Never sent anywhere except in later requests |
| Grotta's server | **No conversation content.** Counters per salted visitor hash (request counts and timestamps) and budget counters; a log of **codes and counts only** (event name, mode, latency, token counts, a safe error code) | Counters swept after two days; log size-capped; retention period for logs to be set by management (suggest 30 days) | Verified by test: no guest text, no IP, no model text in any file |
| The AI provider | Per the provider's terms | **Unconfirmed; see section 5** | The decisive question for counsel |
| The WhatsApp message | Only what the guest chose to include | Under WhatsApp and Grotta's own handling | Outside the AI flow |

## 4. Sub-processors and recipients

| Party | Role | Location | Status |
|---|---|---|---|
| **AOS (hosting)** | Runs the gateway; holds counters and code-only logs | **Unconfirmed** (question to AOS: country, backups, who can access them) | Open |
| **AI provider** (not yet chosen) | Processes guest message text to produce a reply | Outside Rwanda (country and processing regions **unconfirmed**) | Open |
| The provider's own sub-processors | Per its DPA | Unknown | **List not retrieved**; obtain from the chosen provider's DPA/trust page |
| WhatsApp / Meta | Carries the guest's own message to the team | Outside Rwanda | Guest-initiated; outside the AI flow |
| Google Fonts | Already used by the page before this work; the concierge adds **no** new third party | n/a | Unchanged |

## 5. Provider data-retention and training evidence (official pages, read 2026-11-19)

Full detail and links in [the provider comparison](experiences-phase5-provider-comparison.md). In short: **Anthropic**: conversation content "not retained by default" except the Covered Models (Fable and Mythos, 30-day), training "never" without express permission, ZDR negotiated, DPA published (sub-processor list and residency commitments not retrieved). **OpenAI**: abuse-monitoring logs up to 30 days by default, no training by default, ZDR approval-based, regional options exist (not read). **Google**: paid tier not used to improve products; free tier is. **None of this settles the Rwandan question.** The ordinary (non-ZDR) retention policy article and each provider's sub-processor list still have to be read and attached before a decision.

## 6. What the law says that matters here (from the statute copy)

* **Personal data** is any information relating to an identifiable person, including by an *online identifier* (Art. 3(1)). **Sensitive data** includes health status and **family details** (Art. 3(2)). A guest describing a family, children's needs or a health or mobility condition in chat can therefore create sensitive data.
* **Controller and processor:** a written contract is required between them, and the processor must give sufficient guarantees (Art. 4).
* **Principles:** lawful, fair, transparent; specified purpose; relevant; accurate; kept identifiable no longer than necessary (Art. 37). **Impact assessment** where processing is high risk, a listed trigger being *new technologies* (Art. 38).
* **Information at collection** (Art. 42): controller identity and contacts, purposes, recipients, whether provision is voluntary, right to withdraw consent, rights (access, rectification, restriction, erasure, objection), automated decision-making, **storage period**, right to appeal, and **transfer outside Rwanda and its security**.
* **Lawful processing** (Art. 46): consent, contract or pre-contract steps at the person's request, legal obligation, vital interests, public interest, legitimate interests unless overridden, research.
* **Transfers abroad** (Art. 48): allowed if the supervisory authority has **authorised** it after proof of safeguards, **or** the data subject consented, **or** it is necessary for a contract or pre-contract steps at the subject's request (and other listed cases). **Transfer contract** required (Art. 49). **Storage** must be in Rwanda unless a registration certificate authorises storage abroad (Art. 50).
* **Registration** of controllers and processors with the **National Cyber Security Authority** (Arts. 29 to 31, 36); the FAQ says authorisation for transfers is requested during registration or by amending the certificate, and the application states the destination country.
* **Security** (Art. 47) and **breach notification to the authority within 48 hours** (Art. 43). **Retention** until the purpose is fulfilled, then destruction (Art. 52). A **data protection officer** is mandatory per the FAQ (Art. 40).

## 7. Questions for qualified Rwandan counsel

1. Is Grotta Resort **registered with NCSA** as a controller? Does its certificate **cover transfers abroad and storage abroad**, and to which countries? If not, what is the process and time (the FAQ cites 30 working days)?
2. For pre-booking chat sent to an overseas AI provider, which ground is safest and sufficient: **NCSA authorisation (Art. 48(1))**, **guest consent (Art. 48(2))**, **pre-contract necessity (Art. 48(3)(a))**, or a combination? Is a notice plus a "continue" action enough to evidence consent?
3. If the provider retains data for a short period (for example 30 days for abuse monitoring), is that **storage outside Rwanda** requiring a registration certificate (Art. 50)?
4. Has the authority published the **form of transfer contract** (Art. 49(2)) or standard clauses? Which provider terms satisfy the **written contract** requirement, and who signs?
5. Is a **data protection impact assessment** required (Art. 38, "new technologies"), in what format, and by when?
6. Does an AI concierge amount to **automated decision-making or profiling** needing disclosure (Art. 42(7))? (It only suggests; it makes no decision about the guest.)
7. What **privacy notice** wording, placement and languages (English, Kinyarwanda, French) does the authority expect for a website chat? Is a notice **before the first message** required?
8. **Sensitive data:** if a guest volunteers health or family information, what obligations arise, and is "please don't share it" sufficient? Should the interface actively detect and discourage it?
9. **Children:** the Experiences page serves families. Are there obligations when an adult describes children (Art. 9)?
10. **Breach and incident handling** when the host or provider reports an incident (48 hours; who notifies whom).
11. Is a **designated DPO** in place, and who is the contact named in the notice?
12. Does the **AOS host's location** (if outside Rwanda) already involve storage abroad for logs and counters?
13. Is a **sessionStorage notice** or cookie notice needed for in-tab conversation memory?
14. **Retention** of the code-only logs: what period is acceptable and must it be disclosed?

## 8. Guest privacy notice: DRAFT for approval (bracketed items need facts or counsel)

> **About this assistant.** Grotta Concierge uses an AI service to suggest experiences and prepare a WhatsApp message for the Grotta team. What you type here is sent to that service so it can reply. **Please don't share payment, ID, medical or family details.**
>
> We **don't keep your conversation on our servers**. It stays in this browser tab until you start a new conversation, close the tab, or leave it idle for two hours. We don't send your name, phone number or IP address to the AI service.
>
> The AI service is run by **[provider name, country]**. **[What it keeps and for how long, and whether it uses messages to train its models: from the provider's terms.]** **[Legal basis and transfer statement: counsel.]**
>
> Nothing reaches the Grotta team until you **review** a WhatsApp message and press **Send** yourself. Questions about your data: **[DPO name and contact]**. You can ask us to **[access, correct or delete: counsel to confirm the rights wording per Art. 42]**.

The in-panel one-line notice (already built, awaiting approval) is: "Please don't share payment, ID or health details here. Messages are processed by an AI service. You review any WhatsApp message and press Send yourself."

## 9. Data-minimisation assessment

| Data element | Needed? | Minimised by |
|---|---|---|
| Guest message text | Yes, to answer | Length limits (1,000 chars, 12 messages); the assistant never asks for personal, medical, family, payment or ID details; notice before first message |
| Identity or contact details | **No** | Never requested; the page's optional form data is never sent to the provider |
| IP address and device data | **No** (rate limiting only) | Salted hash on the host; never forwarded; not logged |
| Conversation state | Yes (continuity) | Codes only; validated; no free text |
| Server-side transcript | **No** | None stored |
| Provider retention | Not controlled by us | Choose a provider and settings (e.g. no retention where available); counsel to decide whether acceptable |

## 10. Provider data-processing agreement: requirements checklist

The written agreement (Arts. 4 and 49) should cover: roles (Grotta controller, provider processor); processing **only on documented instructions**; **no training** on guest data; **retention** period and deletion on request or termination; **sub-processors** with notification and objection rights; **processing locations** and any restriction to named regions; **security measures** (Art. 47); **breach notice** to Grotta in time to meet the 48-hour duty (Art. 43); **audit or evidence** rights; **cross-border transfer mechanism** acceptable to NCSA; assistance with data-subject requests; **liability**; termination and return or destruction of data.

## 11. Incident and deletion considerations

* **Nothing to delete on our servers** for a guest conversation (none is stored). Counters and code-only logs contain no identity and expire.
* **Provider-side deletion:** depends on the provider's retention; the DPA must give a deletion route and period.
* **Incident plan** to document before launch: who is told (DPO, management, NCSA within 48 hours if personal data is affected), how the concierge is switched off instantly (remove the one script tag, or set `provider` to `none`; the page keeps working), how the provider key is revoked and rotated, and how to confirm that no guest text was logged (the logs are code-only by design).

## 12. Status

| Item | Status |
|---|---|
| Data-flow, sent/retained/sub-processor lists, minimisation, notice draft, counsel questions, DPA checklist | **Prepared** (this document) |
| Provider retention and training evidence | **Partly gathered** (official pages); sub-processors and ordinary retention articles **not yet read** |
| NCSA registration status, DPO, transfer authorisation | **Unknown / awaiting management and counsel** |
| Qualified Rwandan legal review | **Not done: release gate open** |
| Privacy notice approved | **Not done: release gate open** |
| Live AI for real guests | **Disabled and gated** (`live.approvals.legal_review` and `privacy_notice` must be set true in the private config) |
