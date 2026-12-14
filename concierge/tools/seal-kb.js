// Seals the knowledge base: writes kb/manifest.json with the SHA-256 of every KB file.
//
// Two kinds of seal:
//   node concierge/tools/seal-kb.js
//       INTEGRITY seal (approved:false). Lets the AI-off deployment run (rules replies, planner, WhatsApp) and detects
//       accidental edits or partial uploads. It is NOT an approval of the content; the gateway will not send any guest
//       message to a real provider while approved is false.
//   node concierge/tools/seal-kb.js --approved --by "Full Name, role"
//       APPROVAL seal (approved:true). Run ONLY at the moment the named knowledge-base approver signs off the exact text.
//
// Any later edit to a sealed file makes the gateway refuse to start (fail closed) until the KB is re-sealed.
'use strict';
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const args = process.argv.slice(2);
const approved = args.includes('--approved');
const byIdx = args.indexOf('--by'), by = byIdx >= 0 ? (args[byIdx + 1] || '').trim() : '';
if (approved && !by) { console.error('--approved needs --by "Full Name, role" (the named final approver).'); process.exit(2); }
const dir = path.resolve(__dirname, '..', 'kb');
const names = ['catalogue.snapshot.json', 'journeys.json', 'facts.json', 'rules.json', 'register.json'];
const files = {};
for (const n of names) { files[n] = crypto.createHash('sha256').update(fs.readFileSync(path.join(dir, n))).digest('hex'); }
const meta = JSON.parse(fs.readFileSync(path.join(dir, 'catalogue.snapshot.json'), 'utf8')).meta;
fs.writeFileSync(path.join(dir, 'manifest.json'), JSON.stringify({
  sealed_at: new Date().toISOString(), kb_version: meta.kb_version, approved,
  sealed_by: approved ? by : 'INTEGRITY SEAL ONLY: content NOT approved by management', files }, null, 1));
console.log((approved ? 'APPROVAL seal by ' + by : 'integrity seal (not an approval)') + ': sealed ' + names.length + ' files at KB version ' + meta.kb_version);
