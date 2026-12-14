<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Read-only access to the approved knowledge base: catalogue snapshot, journeys, global facts, rules, register.
 * Fails closed: any missing or malformed file, or a snapshot that no longer matches the catalogue, throws.
 */
final class KnowledgeBase
{
    private const FIELD_STATUS = ['verified', 'pending', 'unavailable'];
    private const REQUIRED = ['id', 'name', 'scope', 'category', 'status', 'price', 'inclusion', 'booking', 'conditions', 'field_status', 'planner'];

    private array $experiences = [];   // id => record
    private array $journeys = [];      // id => record
    /** True only when kb/manifest.json carries approved:true (written by tools/seal-kb.js --approved --by NAME). An integrity-only seal leaves it false. */
    public bool $sealApproved = false;

    private function __construct(
        private array $meta,
        private array $categories,
        private array $facts,
        private array $rules,
        private array $register
    ) {
    }

    public static function load(string $dir, ?string $catalogueSourcePath = null, bool $requireManifest = false): self
    {
        $sealApproved = self::verifyManifest($dir, $requireManifest);
        $read = static function (string $name) use ($dir): array {
            $p = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $name;
            if (!is_file($p) || !is_readable($p)) {
                throw new KnowledgeBaseException("missing:$name");
            }
            try {
                $d = json_decode((string)file_get_contents($p), true, 32, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                throw new KnowledgeBaseException("invalid_json:$name");
            }
            if (!is_array($d)) {
                throw new KnowledgeBaseException("invalid_shape:$name");
            }
            return $d;
        };

        $cat = $read('catalogue.snapshot.json');
        $jr = $read('journeys.json');
        $facts = $read('facts.json');
        $rules = $read('rules.json');
        $register = $read('register.json');

        $meta = $cat['meta'] ?? null;
        if (!is_array($meta) || !isset($meta['kb_version']) || !preg_match('/^[0-9a-f]{64}$/', (string)($meta['source_sha256'] ?? ''))) {
            throw new KnowledgeBaseException('invalid_meta');
        }
        if (($jr['meta']['source_sha256'] ?? null) !== $meta['source_sha256']) {
            throw new KnowledgeBaseException('journeys_hash_mismatch');
        }
        if ($catalogueSourcePath !== null) {
            if (!is_file($catalogueSourcePath)) {
                throw new KnowledgeBaseStaleException('catalogue_source_missing');
            }
            if (hash_file('sha256', $catalogueSourcePath) !== $meta['source_sha256']) {
                throw new KnowledgeBaseStaleException('catalogue_changed');
            }
        }

        $kb = new self($meta, is_array($cat['categories'] ?? null) ? $cat['categories'] : [], $facts, $rules, $register);
        $kb->sealApproved = $sealApproved;

        foreach ((array)($cat['experiences'] ?? []) as $e) {
            if (!is_array($e)) {
                throw new KnowledgeBaseException('invalid_record');
            }
            foreach (self::REQUIRED as $k) {
                if (!array_key_exists($k, $e)) {
                    throw new KnowledgeBaseException('record_missing_field:' . $k);
                }
            }
            if (!is_string($e['id']) || !preg_match('/^[a-z0-9-]{2,60}$/', $e['id']) || isset($kb->experiences[$e['id']])) {
                throw new KnowledgeBaseException('invalid_or_duplicate_id');
            }
            foreach ((array)$e['field_status'] as $s) {
                if (!in_array($s, self::FIELD_STATUS, true)) {
                    throw new KnowledgeBaseException('invalid_field_status');
                }
            }
            $kb->experiences[$e['id']] = $e;
        }
        if (count($kb->experiences) < 1 || count($kb->experiences) !== (int)($meta['record_count'] ?? -1)) {
            throw new KnowledgeBaseException('record_count_mismatch');
        }

        foreach ((array)($jr['journeys'] ?? []) as $j) {
            if (!is_array($j) || !isset($j['id'], $j['name'], $j['price_display'], $j['inclusions']) || !is_array($j['inclusions'])) {
                throw new KnowledgeBaseException('invalid_journey');
            }
            foreach ($j['inclusions'] as $i) {
                foreach ((array)($i['catalogue_ids'] ?? []) as $cid) {
                    if (!isset($kb->experiences[$cid])) {
                        throw new KnowledgeBaseException('journey_unknown_experience');
                    }
                }
            }
            $kb->journeys[$j['id']] = $j;
        }
        if (count($kb->journeys) < 1) {
            throw new KnowledgeBaseException('no_journeys');
        }

        foreach ((array)($register['topics'] ?? []) as $t) {
            if (!isset($t['key'], $t['triggers'], $t['reply']) || !is_array($t['triggers'])) {
                throw new KnowledgeBaseException('invalid_register');
            }
            foreach ($t['triggers'] as $pat) {
                if (@preg_match(self::rx((string)$pat), '') === false) {
                    throw new KnowledgeBaseException('invalid_trigger_pattern');
                }
            }
        }
        if (!isset($rules['texts'], $rules['stages'], $rules['system_prompt'], $rules['interests'], $rules['time_options'], $rules['plan_aliases'])) {
            throw new KnowledgeBaseException('invalid_rules');
        }
        foreach ($rules['plan_aliases'] as $alias => $target) {
            if (!isset($kb->experiences[$target])) {
                throw new KnowledgeBaseException('plan_alias_unknown_experience');
            }
        }
        return $kb;
    }

    /**
     * Release seal: kb/manifest.json lists the SHA-256 of every knowledge-base file, written when management approves
     * the content. A missing, edited or extra-listed file fails closed. Honest limit: someone who can write to the KB
     * folder can also rewrite the manifest; this catches accidents, partial deploys and casual tampering.
     */
    private static function verifyManifest(string $dir, bool $required): bool
    {
        $p = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . 'manifest.json';
        if (!is_file($p)) {
            if ($required) {
                throw new KnowledgeBaseException('manifest_missing');
            }
            return false;
        }
        $m = json_decode((string)file_get_contents($p), true);
        $files = is_array($m) && is_array($m['files'] ?? null) ? $m['files'] : null;
        if ($files === null) {
            throw new KnowledgeBaseException('manifest_invalid');
        }
        foreach (['catalogue.snapshot.json', 'journeys.json', 'facts.json', 'rules.json', 'register.json'] as $name) {
            $f = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $name;
            if (!isset($files[$name]) || !is_file($f) || !hash_equals((string)$files[$name], hash_file('sha256', $f))) {
                throw new KnowledgeBaseException('tampered:' . $name);
            }
        }
        return ($m['approved'] ?? false) === true;
    }

    public static function rx(string $pattern): string
    {
        return '~' . str_replace('~', '\\~', $pattern) . '~iu';
    }

    public function version(): string
    {
        return (string)$this->meta['kb_version'];
    }

    public function reviewStatus(): string
    {
        return (string)($this->meta['review_status'] ?? '');
    }

    public function experience(string $id): ?array
    {
        return $this->experiences[$id] ?? null;
    }

    public function hasExperience(string $id): bool
    {
        return isset($this->experiences[$id]);
    }

    public function journey(string $id): ?array
    {
        return $this->journeys[$id] ?? null;
    }

    public function hasJourney(string $id): bool
    {
        return isset($this->journeys[$id]);
    }

    /** Only operating records that the existing planner can select (never Cave Spa, Pétanque, Cave Café, Movie Room). */
    public function plannerAddable(string $id): bool
    {
        $e = $this->experiences[$id] ?? null;
        return $e !== null && $e['planner'] === true && $e['status'] === 'operating';
    }

    public function experiences(): array
    {
        return $this->experiences;
    }

    public function journeys(): array
    {
        return $this->journeys;
    }

    public function categories(): array
    {
        return $this->categories;
    }

    public function rules(): array
    {
        return $this->rules;
    }

    public function text(string $key): string
    {
        return (string)($this->rules['texts'][$key] ?? '');
    }

    public function topics(): array
    {
        return (array)$this->register['topics'];
    }

    public function topicReply(string $key): ?string
    {
        foreach ($this->topics() as $t) {
            if ($t['key'] === $key) {
                return (string)$t['reply'];
            }
        }
        return null;
    }

    public function unknownReply(): string
    {
        return (string)($this->register['unknown_default'] ?? '');
    }

    public function globalFact(string $id): ?string
    {
        foreach (array_merge((array)($this->facts['global'] ?? []), (array)($this->facts['named_facts'] ?? [])) as $f) {
            if ($f['id'] === $id) {
                return (string)$f['text'];
            }
        }
        return null;
    }

    /**
     * The ONLY view of the knowledge base the model receives. Approved facts only:
     * no media, no internal notes, no unavailable values, no stay-page facts, no room options,
     * and the wording of UNVERIFIED journey lines is withheld entirely.
     */
    public function compactForModel(): array
    {
        $ex = [];
        foreach ($this->experiences as $e) {
            $fs = $e['field_status'];
            $c = [
                'id' => $e['id'],
                'name' => $e['name'],
                'where' => $e['scope'],
                'category' => $e['category'],
                'about' => $e['summary'] ?? '',
            ];
            if ($fs['price'] !== 'unavailable') {
                $c['price_display'] = $e['price']['display'];
            }
            if ($e['price_basis']) {
                $c['price_basis'] = $e['price_basis'];
            }
            if ($e['duration']) {
                $c['duration'] = $e['duration'];
            }
            if ($e['location']) {
                $c['location'] = $e['location'];
            }
            $c['inclusion'] = $e['inclusion'];
            $c['booking'] = $e['booking'];
            if ($e['conditions']) {
                $c['conditions'] = $e['conditions'];
            }
            if ($e['status'] !== 'operating') {
                $c['coming_soon'] = true;
            }
            $c['can_add_to_plan'] = $this->plannerAddable($e['id']);
            $gaps = [];
            foreach ($fs as $field => $s) {
                if ($s === 'verified' || $field === 'price_amount' || $field === 'journeys') {
                    continue;                       // internal bookkeeping, not something the model needs
                }
                if ($field === 'price_basis' && $e['inclusion'] !== 'paid') {
                    continue;                       // a basis only matters for paid items
                }
                $gaps[] = $field;
            }
            if ($gaps) {
                $c['team_confirms'] = $gaps;
            }
            $ex[] = $c;
        }
        $jr = [];
        foreach ($this->journeys as $j) {
            $listed = [];
            $withheld = 0;
            foreach ($j['inclusions'] as $i) {
                if (($i['kind'] ?? '') === 'accommodation') {
                    continue;                       // room options are never given to the model
                }
                if (($i['status'] ?? '') === 'UNVERIFIED' || !empty($i['unverified_parts'])) {
                    $withheld++;                    // wording withheld; only the catalogued ids are shared
                    foreach ((array)$i['catalogue_ids'] as $cid) {
                        $listed[$cid] = true;
                    }
                    continue;
                }
                foreach ((array)$i['catalogue_ids'] as $cid) {
                    $listed[$cid] = true;
                }
            }
            $jr[] = [
                'id' => $j['id'],
                'name' => $j['name'],
                'nights' => $j['nights'],
                'price_line' => $j['price_display'],
                'permit_excluded' => (bool)$j['permit_excluded'],
                'about' => $j['description'],
                'listed_experience_ids' => array_keys($listed),
                'unconfirmed_lines' => $withheld,
            ];
        }
        return ['experiences' => $ex, 'journeys' => $jr];
    }

    /** Names the guest-facing text may use for an experience (full name, name without brackets, bracket text). */
    public function aliases(): array
    {
        $out = [];
        foreach ($this->experiences as $id => $e) {
            $names = [$e['name']];
            if (preg_match('/^(.*?)\s*\((.*?)\)\s*$/u', $e['name'], $m)) {
                $names[] = $m[1];
                $names[] = $m[2];
            }
            foreach ($names as $n) {
                $n = Text::norm($n);
                if (strlen($n) >= 4) {
                    $out[$n] = $id;
                }
            }
        }
        return $out;
    }

    /** Guest wording for plan commands: full names first, then the short forms in rules.json. Longest match wins. */
    public function planAliases(): array
    {
        $out = $this->aliases();
        foreach ((array)$this->rules['plan_aliases'] as $alias => $id) {
            $out[Text::norm((string)$alias)] = $id;
        }
        uksort($out, static fn($a, $b) => strlen($b) <=> strlen($a));
        return $out;
    }

    public function journeyAliases(): array
    {
        $out = [];
        foreach ($this->journeys as $id => $j) {
            foreach ([$j['name'], $j['short'] ?? ''] as $n) {
                $n = Text::norm((string)$n);
                $n = preg_replace('/^the /', '', $n) ?? $n;
                if (strlen($n) >= 4) {
                    $out[$n] = $id;
                }
            }
        }
        return $out;
    }
}
