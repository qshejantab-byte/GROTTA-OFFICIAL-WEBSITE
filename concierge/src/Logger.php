<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * Content-free operational log. Only allow-listed keys with short, safe values are written, so guest text,
 * model text, ids from guests, IP addresses and device data cannot reach the log by accident.
 */
final class Logger
{
    private const KEYS = ['event', 'code', 'mode', 'reason', 'provider', 'latency_ms', 'attempts', 'in_tokens', 'out_tokens', 'turns', 'cards', 'kb', 'status'];

    public function __construct(private ?string $dir, private int $maxBytesPerDay, private \Closure $now)
    {
    }

    /** Deletes code-only log files older than the retention period. Bounded work per call. */
    public function purge(int $days): int
    {
        if ($this->dir === null || !is_dir($this->dir) || $days < 1) {
            return 0;
        }
        $n = 0;
        $cut = ($this->now)() - $days * 86400;
        foreach (array_slice(glob(rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'concierge-*.log') ?: [], 0, 200) as $f) {
            if (@filemtime($f) < $cut && @unlink($f)) {
                $n++;
            }
        }
        return $n;
    }

    public function event(string $event, array $fields = []): void
    {
        if ($this->dir === null) {
            return;
        }
        $row = ['ts' => gmdate('c', ($this->now)()), 'event' => $event];
        foreach ($fields as $k => $v) {
            if (!in_array($k, self::KEYS, true) || $k === 'event') {
                continue;
            }
            if (is_int($v) || is_float($v)) {
                $row[$k] = $v;
            } elseif (is_string($v) && preg_match('/^[a-z0-9_.:\-]{1,60}$/i', $v) === 1) {
                $row[$k] = $v;                                  // codes only, never free text
            }
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, 0700, true) && !is_dir($this->dir)) {
            return;
        }
        $f = rtrim($this->dir, '/\\') . DIRECTORY_SEPARATOR . 'concierge-' . gmdate('Ymd', ($this->now)()) . '.log';
        if (is_file($f) && filesize($f) > $this->maxBytesPerDay) {
            return;                                             // size cap: protects the disk quota
        }
        @file_put_contents($f, json_encode($row) . "\n", FILE_APPEND | LOCK_EX);
    }
}
