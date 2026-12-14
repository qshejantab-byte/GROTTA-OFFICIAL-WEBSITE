<?php
/*
 * LIVE MODEL EVALUATION CONFIG (sample). Copy OUTSIDE the repository and outside any web root, e.g.
 *     C:\grotta-private\eval-haiku.php          (never commit it, never upload it)
 *
 * The evaluation sends ONLY the 53 synthetic test cases in cases.json. No guest data exists in it. The factory still
 * demands the four release gates because it is the same code path the website uses; for an EVALUATION RUN on this
 * machine only, the owner sets them to true here. That does NOT authorise the website to use a live provider: the
 * website's own private config on the host keeps its gates closed until the real approvals are recorded.
 *
 * Run (one candidate at a time; each run spends real money, so get the account owner's go-ahead first):
 *   php concierge/eval/run-eval.php --config=C:\grotta-private\eval-haiku.php --label=haiku-5-5 --price=<key in prices.json> --out=docs/eval/haiku-5-5
 * Then repeat with a Sonnet 5.5 config and one OpenAI small-model config, and compare the three result files.
 */
return [
    'provider' => 'live',
    'live' => [
        'enabled' => true,
        'vendor' => 'anthropic',                       // or 'openai'
        'model' => 'claude-haiku-5-5',                 // or 'claude-sonnet-5-5', or the OpenAI model id
        'api_key_file' => 'C:/grotta-private/anthropic.key',   // a file holding ONLY the key, outside the repository
        'max_retries' => 1,
        'approvals' => ['legal_review' => true, 'management_content' => true, 'provider_terms' => true, 'privacy_notice' => true],   // evaluation run only
    ],
];
