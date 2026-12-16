<?php declare(strict_types=1);

namespace Rat\eBaySDK\Concerns;

trait OptionalApplicationToken
{
    /**
     * 
     * @var bool
     */
    private bool $applicationToken = false;

    /**
     * Select application-level data instead of user-level data.
     * @param bool $value 
     * @return static 
     */
    public function useApplicationToken(bool $value = true): static
    {
        $this->applicationToken = $value;
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function requiresCredentialsToken(): bool
    {
        return $this->applicationToken;
    }
}
