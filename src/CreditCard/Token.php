<?php

declare(strict_types=1);

namespace Larium\CreditCard;

use DateTime;

final class Token
{
    private string $reference;

    protected ?DateTime $expiryTime = null;

    public function __construct(string $reference, ?DateTime $expiryTime = null)
    {
        $this->reference  = $reference;
        $this->expiryTime = $expiryTime;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function withExpiryTime(DateTime $expiryTime): self
    {
        $token = clone $this;
        $token->expiryTime = $expiryTime;

        return $token;
    }

    public function isExpired(): bool
    {
        return $this->expiryTime
            && $this->expiryTime < new DateTime();
    }

    public function __toString(): string
    {
        return $this->getReference();
    }
}
