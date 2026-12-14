<?php
declare(strict_types=1);

namespace Grotta\Concierge\Provider;

/** Evaluation decorator: wraps any provider and records raw output, tokens and latency per call. Never used in production. */
final class RecordingProvider implements ProviderInterface
{
    /** @var array<int,array{text:string,in:int,out:int,ms:int,error:?string}> */
    public array $log = [];

    public function __construct(private ProviderInterface $inner)
    {
    }

    public function name(): string
    {
        return $this->inner->name();
    }

    public function complete(ProviderRequest $request): ProviderResponse
    {
        $t0 = hrtime(true);
        try {
            $r = $this->inner->complete($request);
            $this->log[] = ['text' => $r->text, 'in' => $r->inputTokens, 'out' => $r->outputTokens, 'ms' => (int)((hrtime(true) - $t0) / 1e6), 'error' => null];
            return $r;
        } catch (\Throwable $e) {
            $this->log[] = ['text' => '', 'in' => 0, 'out' => 0, 'ms' => (int)((hrtime(true) - $t0) / 1e6), 'error' => $e->getMessage()];
            throw $e;
        }
    }
}
