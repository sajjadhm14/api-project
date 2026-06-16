<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Throwable;

class Error extends Exception
{
    protected SentinelErrorCodeEnum $errorCode;

    /**
     * @var array<string, array<string,string[]>|int|string[]>
     */
    protected array $metadata;

    /**
     * @param array<string, array<string,string[]>|int|string[]> $metadata
     */
    public function __construct(
        SentinelErrorCodeEnum $errorCode = SentinelErrorCodeEnum::ErrorTypeInternal,
        array $metadata = [],
        Throwable|null $sentinel = null,
        string $message = '',
    ) {
        parent::__construct($message, $errorCode->value, $sentinel);
        $this->errorCode = $errorCode;
        $this->metadata = $metadata;
    }

    public function getErrorCode(): SentinelErrorCodeEnum
    {
        return $this->errorCode;
    }

    /**
     * @return array<string, array<string,string[]>|int|string[]>
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    /**
     * @param array<string,string[]>|int|string[] $data
     */
    public function setMetaData(string $key, int|array $data): self
    {
        $this->metadata[$key] = $data;
        return $this;
    }

    public function unsetMetaData(string $key): self
    {
        $meta = $this->metadata;
        unset($meta[$key]);
        $this->metadata = $meta;

        return $this;
    }
}
