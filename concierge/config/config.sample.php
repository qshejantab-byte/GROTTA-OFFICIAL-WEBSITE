<?php
/*
 * SAMPLE ONLY. Copy to a PRIVATE folder above public_html as config/config.php and edit.
 * This repository never contains a real configuration or any provider credential.
 *
 * This sample is the SAFE DEPLOYMENT CONFIGURATION: live AI is OFF, every release gate is closed, and nothing a guest
 * types is sent to any external provider. With it, the concierge shows its calm "unavailable" state, the page keeps
 * working, and the existing WhatsApp inquiry flow is unaffected.
 *
 * To enable live AI later (only after the release gates are closed, see docs/experiences-phase5-stage2-production-readiness.md):
 *   - put the provider key in its OWN private file (e.g. /home/ACCOUNT/grotta-private/concierge/provider.key, chmod 600),
 *     and point 'api_key_file' at it. The key is never placed in this array, in the website folder or in Git;
 *   - set 'provider' => 'live', 'live.enabled' => true, the vendor and model;
 *   - set each approval to true ONLY when it has actually been granted and recorded.
 */
return [
    'environment' => 'production',                 // 'development' only on a developer machine (never on the host)
    'provider' => 'none',                          // 'live' once approved; the mock is refused in production
    'kb_dir' => '/home/ACCOUNT/grotta-private/concierge/kb',
    'kb_manifest_required' => true,                // every KB file must match the seal written at approval time
    'catalogue_source_path' => '/home/ACCOUNT/public_html/js/experiences-data.js',   // stale-snapshot check
    'state_dir' => '/home/ACCOUNT/grotta-private/concierge/var/state',
    'log_dir' => '/home/ACCOUNT/grotta-private/concierge/var/log',
    'hash_salt' => 'REPLACE-WITH-32-OR-MORE-RANDOM-CHARACTERS',   // production refuses to run with a short or placeholder salt
    'require_https' => true,
    'allowed_origins' => [],
    'trusted_proxies' => [],                       // only if AOS fronts PHP with a proxy (check Task 40, item 8)

    // Cost and abuse limits (application side; the provider's own hard spend limit is a separate, required control)
    'limit_per_minute' => 6, 'limit_per_hour' => 40, 'limit_per_day' => 150,
    'daily_request_cap' => 500, 'monthly_request_cap' => 10000,
    'daily_token_cap' => 4000000, 'monthly_token_cap' => 60000000,

    'live' => [
        'enabled' => false,
        'vendor' => '',                            // 'anthropic' | 'openai'
        'model' => '',                             // chosen after the live evaluation
        'api_key_file' => '',                      // path to a private file holding ONLY the key
        'max_retries' => 1,
        'approvals' => [
            'legal_review' => false,               // qualified Rwandan legal review of the cross-border transfer completed
            'management_content' => false,         // knowledge base owner/approver sign-off recorded
            'provider_terms' => false,             // provider DPA, retention and training terms read and accepted
            'privacy_notice' => false,             // guest privacy notice approved and shown
        ],
    ],
];
