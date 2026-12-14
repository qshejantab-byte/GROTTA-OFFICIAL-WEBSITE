<?php
declare(strict_types=1);

namespace Grotta\Concierge;

class ConciergeException extends \RuntimeException
{
}

/** A client mistake: bad shape, too large, too long. Safe to describe by code only. */
final class RequestException extends ConciergeException
{
    public function __construct(public readonly string $errorCode, public readonly int $httpStatus)
    {
        parent::__construct($errorCode);
    }
}

class KnowledgeBaseException extends ConciergeException
{
}

/** The snapshot no longer matches the catalogue file it was generated from. */
final class KnowledgeBaseStaleException extends KnowledgeBaseException
{
}

class ProviderException extends ConciergeException
{
}

final class ProviderTimeoutException extends ProviderException
{
}
