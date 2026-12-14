<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * File-based counters (no database on shared hosting). Per visitor: requests per minute and per hour.
 * The visitor key is a salted hash made by the entry point; no raw IP address is stored anywhere.
 * Honest limit: counters can race under heavy parallel load; flock keeps a single visitor's file consistent.
 */
final class RateLimiter
{
    public function __construct(private ?string $dir, private int $perMinute, private int $perHour, private \Closure $now, private int $perDay = 0, private int $duplicateWindow = 2)
    {
    }

    /** True when this visitor sent the identical request body moments ago (double submit, replay, retry storm). */
    public function duplicate(string $key, string $fingerprint): bool
    {
        if ($this->dir === null || $this->duplicateWindow <= 0) {
            return false;
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, 0700, true) && !is_dir($this->dir)) {
            return false;
        }
        $file = rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'dup-' . preg_replace('/[^a-f0-9]/', '', substr($key, 0, 40)) . '.json';
        $t = ($this->now)();
        $prev = is_file($file) ? json_decode((string)@file_get_contents($file), true) : null;
        $dup = is_array($prev) && ($prev['h'] ?? '') === hash('sha256', $fingerprint) && $t - (int)($prev['t'] ?? 0) < $this->duplicateWindow;
        if (!$dup) {
            @file_put_contents($file, json_encode(['h' => hash('sha256', $fingerprint), 't' => $t]), LOCK_EX);
        }
        return $dup;
    }

    /** @return array{allowed:bool,retry_after:int} */
    public function hit(string $key): array
    {
        if ($this->dir === null) {
            return ['allowed' => false, 'retry_after' => 60];             // no state folder: fail closed
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, 0700, true) && !is_dir($this->dir)) {
            return ['allowed' => false, 'retry_after' => 60];
        }
        $file = rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'rl-' . preg_replace('/[^a-f0-9]/', '', substr($key, 0, 40)) . '.json';
        $fh = @fopen($file, 'c+');
        if ($fh === false) {
            return ['allowed' => false, 'retry_after' => 60];
        }
        try {
            if (!flock($fh, LOCK_EX)) {
                return ['allowed' => false, 'retry_after' => 60];
            }
            $t = ($this->now)();
            $raw = stream_get_contents($fh);
            $hits = [];
            if ($raw !== false && $raw !== '') {
                $d = json_decode($raw, true);
                if (is_array($d)) {
                    foreach ($d as $x) {
                        if (is_int($x) && $x > $t - 86400) {
                            $hits[] = $x;
                        }
                    }
                }
            }
            $minute = count(array_filter($hits, static fn($x) => $x > $t - 60));
            if ($minute >= $this->perMinute) {
                $retry = max(1, 60 - ($t - min(array_filter($hits, static fn($x) => $x > $t - 60))));
                return ['allowed' => false, 'retry_after' => (int)$retry];
            }
            if (count(array_filter($hits, static fn($x) => $x > $t - 3600)) >= $this->perHour) {
                return ['allowed' => false, 'retry_after' => 300];
            }
            if ($this->perDay > 0 && count($hits) >= $this->perDay) {
                return ['allowed' => false, 'retry_after' => 3600];
            }
            $hits[] = $t;
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, json_encode($hits));
            fflush($fh);
            return ['allowed' => true, 'retry_after' => 0];
        } finally {
            flock($fh, LOCK_UN);
            fclose($fh);
        }
    }

    /** Housekeeping: remove counter files untouched for two days. Bounded work per call. */
    public function sweep(): int
    {
        if ($this->dir === null || !is_dir($this->dir)) {
            return 0;
        }
        $n = 0;
        $cut = ($this->now)() - 2 * 86400;
        foreach (array_slice(glob(rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . '{rl,dup}-*.json', GLOB_BRACE) ?: [], 0, 200) as $f) {
            if (@filemtime($f) < $cut && @unlink($f)) {
                $n++;
            }
        }
        return $n;
    }
}
