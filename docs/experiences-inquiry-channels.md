# Experiences inquiries: WhatsApp only

Management approved replacing the email inquiry system with WhatsApp-only inquiries.

| | |
|---|---|
| Official WhatsApp contact | **+250 796 149 891** (confirmed by management) |
| URL form | `https://wa.me/250796149891` |
| Where the number is set | **One place:** `window.GROTTA_INQUIRY_CHANNELS.whatsapp` in `js/experiences-data.js` (`number`, `display`, `enabled`, `verified`). The only other occurrence is the plain "Questions first?" link in the page's closing section. |

## How an inquiry works
1. The guest builds a plan (experiences, optional journey) and may add optional details: name, preferred dates, adults, children, notes.
2. **Review my message** shows exactly what will be written, grouped as *Included for in-house guests*, *Paid, with a published price* and *By request or arrangement: price confirmed by the team*.
3. **Continue to WhatsApp** is a normal link (`target="_blank"`, `rel="noopener noreferrer"`) to `https://wa.me/250796149891?text=<encoded message>`.
4. The guest **must press Send in WhatsApp**. The website sends nothing, stores nothing on a server and can never know whether the message was sent. It therefore never says "sent", "received" or "confirmed", and promises no response time.
5. Their selections and entered details stay in the page (and in this browser session's storage) if they come back.

If nothing is selected, the review explains it and offers **Choose experiences first** or a general question.

## Message rules
* Prices, price bases, durations and conditions come from the catalogue (`js/experiences-data.js`), never from typed text.
* Paid items show the published price (for example "From $30", "$600+", "From $25 per session"). By-request items say "On request" or "Advance arrangement". Included items say "Included".
* **No total is calculated in the message.** (The on-page indicative total counts only published prices and says so.)
* The approved journey is quoted with its approved price line; the gorilla permit exclusion is kept.
* Guest text is cleaned of control characters and length-limited (name 80, dates 100, notes 600) and URL-encoded. Only the `text=` parameter carries user input; the number comes from the configuration and must be 8 to 15 digits, so input cannot change the destination.
* No email, phone number or other sensitive field is collected: the guest's WhatsApp number already identifies them to the team.

## Removed
The server endpoint (`api/`), the SMTP/Graph work, the catalogue exporter and all email-specific messages, tests and documents were removed from the project. Copies are kept outside the project (scratchpad `phase4-email-backup`) in case management reverses the decision. Other pages and the shared concierge widget were not touched.

## Notes
* The shared concierge widget (`js/components.js`) already used the same number under a stale "PLACEHOLDER" comment. The number is now confirmed; the comment was left because that shared file was not modified.
