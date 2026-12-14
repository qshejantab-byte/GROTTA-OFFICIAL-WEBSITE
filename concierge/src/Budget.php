<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Daily cost control: a cap on model calls and on (estimated) tokens. This is the application-side brake;
 * the provider account's own hard monthly spend limit is the real backstop (a release gate).
 */
final class Budget
{
    public function __construct(private ?string $dir, private int $dailyRequests, private int $dailyTokens, private \Closure $now, private int $monthlyRequests = PHP_INT_MAX, private int $monthlyTokens = PHP_INT_MAX)
    {
    }

    private function file(string $period = 'd'): ?string
    {
        if ($this->dir === null) {
            return null;
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, 0700, true) && !is_dir($this->dir)) {
            return null;
        }
        return rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'budget-' . ($period === 'm' ? gmdate('Ym', ($this->now)()) : gmdate('Ymd', ($this->now)())) . '.json';
    }

    private function update(\Closure $fn, string $period = 'd'): ?array
    {
        $f = $this->file($period);
        if ($f === null || ($fh = @fopen($f, 'c+')) === false) {
            return null;
        }
        try {
            if (!flock($fh, LOCK_EX)) {
                return null;
            }
            $raw = stream_get_contents($fh);
            $d = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
            $d = is_array($d) ? $d : [];
            $d += ['requests' => 0, 'tokens' => 0];
            $d = $fn($d);
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, json_encode($d));
            fflush($fh);
            return $d;
        } finally {
            flock($fh, LOCK_UN);
            fclose($fh);
        }
    }

    /** Reserve one model call. False means: do not call the provider (fail closed if the counter is unavailable). */
    public function reserve(): bool
    {
        $monthOk = false;
        $m = $this->update(function (array $d) use (&$monthOk): array {
            if ($d['requests'] < $this->monthlyRequests && $d['tokens'] < $this->monthlyTokens) {
                $monthOk = true;
            }
            return $d;
        }, 'm');
        if ($m === null || !$monthOk) {
            return false;
        }
        $ok = false;
        $r = $this->update(function (array $d) use (&$ok): array {
            if ($d['requests'] < $this->dailyRequests && $d['tokens'] < $this->dailyTokens) {
                $d['requests']++;
                $ok = true;
            }
            return $d;
        });
        if ($r !== null && $ok) {
            $this->update(static function (array $d): array {
                $d['requests']++;
                return $d;
            }, 'm');
        }
        return $r !== null && $ok;
    }

    /** Removes counter files older than 40 days (a month plus margin). */
    public function sweep(): int
    {
        if ($this->dir === null || !is_dir($this->dir)) {
            return 0;
        }
        $n = 0;
        $cut = ($this->now)() - 40 * 86400;
        foreach (array_slice(glob(rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'budget-*.json') ?: [], 0, 200) as $f) {
            if (@filemtime($f) < $cut && @unlink($f)) {
                $n++;
            }
        }
        return $n;
    }

    public function recordTokens(int $tokens): void
    {
        foreach (['d', 'm'] as $p) {
            $this->update(static function (array $d) use ($tokens): array {
                $d['tokens'] += max(0, $tokens);
                return $d;
            }, $p);
        }
    }
}
