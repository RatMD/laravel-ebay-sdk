<?php declare(strict_types=1);

namespace Rat\eBaySDK;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;
use Psr\Http\Message\ResponseInterface;
use Rat\eBaySDK\Exceptions\RequestException;

class Response implements Arrayable
{
    /**
     *
     * @param ResponseInterface $response
     * @return Response
     */
    static public function createFromResponse(ResponseInterface $response)
    {
        $body = (string) $response->getBody()->getContents();
        $contentType = $response->getHeaderLine('Content-Type');
        $contentType = $contentType !== '' ? strtolower(trim(explode(';', $contentType, 2)[0])) : null;

        $headers = [];
        foreach ($response->getHeaders() as $key => $values) {
            $headers[Str::lower($key)] = $values;
        }

        return new self(
            statusCode: $response->getStatusCode(),
            headers: $headers,
            contentType: $contentType,
            body: $body,
        );
    }

    /**
     *
     * @param int $statusCode
     * @param array $headers
     * @param null|string $contentType
     * @param string $body
     * @return void
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly array $headers,
        public readonly ?string $contentType,
        public readonly string $body,
    ){ }

    /**
     *
     * @return array<string|int, mixed>
     */
    public function toArray()
    {
        return [
            'status_code'   => $this->statusCode,
            'headers'       => $this->headers,
            'contentType'   => $this->contentType,
            'body'          => $this->body,
        ];
    }

    /**
     *
     * @return void
     */
    public function dump()
    {
        dump($this->toArray());
    }

    /**
     *
     * @return never
     */
    public function dd()
    {
        dd($this->toArray());
    }

    /**
     *
     * @return ?string
     */
    public function location(): ?string
    {
        return $this->header('Location');
    }

    /**
     *
     * @return bool
     */
    public function ok(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode <= 299;
    }

    /**
     *
     * @return mixed
     */
    public function content(): mixed
    {
        if ($this->contentType === 'application/json' || $this->contentType === 'text/json') {
            $decoded = json_decode($this->body, true);
            return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $this->body;
        } else if ($this->contentType === 'application/xml' || $this->contentType === 'text/xml') {
            $previous = libxml_use_internal_errors(true);
            try {
                $xml = simplexml_load_string($this->body, 'SimpleXMLElement', \LIBXML_NOCDATA | \LIBXML_NONET);
                if ($xml === false) {
                    throw new RequestException('Invalid XML body received.');
                }
                return json_decode(json_encode($xml), true);
            } finally {
                libxml_clear_errors();
                libxml_use_internal_errors($previous);
            }
        } else {
            return $this->body;
        }
    }

    /**
     * Return the first header value.
     * @param string $name 
     * @return null|string 
     */
    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return is_array($value) ? ($value[0] ?? null) : $value;
            }
        }
        return null;
    }

    /**
     * Check both HTTP and application status.
     * @return bool 
     */
    public function successful(): bool
    {
        return $this->ok() && !$this->hasErrors();
    }

    /**
     * Check for HTTP or API failures.
     * @return bool 
     */
    public function failed(): bool
    {
        return !$this->successful();
    }

    /**
     * Check for mixed results.
     * @return bool 
     */
    public function partiallyFailed(): bool
    {
        $content = $this->content();
        if (($content['Ack'] ?? null) === 'PartialFailure') {
            return true;
        }

        $success = $failure = false;
        foreach ((array) ($content['responses'] ?? []) as $item) {
            if (!is_array($item) || $this->itemFailed($item)) {
                $failure = true;
            } else {
                $success = true;
            }
        }
        return $success && $failure;
    }

    /**
     * Throw on unsuccessful responses.
     * @return Response 
     * @throws RequestException 
     */
    public function throw(): self
    {
        if ($this->failed()) {
            throw new RequestException("eBay request failed (HTTP {$this->statusCode}).", $this->statusCode);
        }
        return $this;
    }

    /**
     * Check for API errors.
     * @return bool 
     */
    public function hasErrors(): bool
    {
        $content = $this->content();
        if (in_array($content['Ack'] ?? null, ['Failure', 'PartialFailure'], true) || $this->errors()) {
            return true;
        }
        foreach ((array) ($content['responses'] ?? []) as $item) {
            if (!is_array($item) || $this->itemFailed($item)) {
                return true;
            }
        }
        return false;
    }

    /**
     * 
     * @param array $item 
     * @return bool 
     */
    private function itemFailed(array $item): bool
    {
        $status = (int) ($item['statusCode'] ?? 200);
        return $status < 200 || $status >= 300 || !empty($item['errors']);
    }

    /**
     * Return API errors.
     * @return array 
     */
    public function errors(): array
    {
        return $this->messages(false);
    }

    /**
     * Check for API warnings.
     * @return bool 
     */
    public function hasWarnings(): bool
    {
        return count($this->warnings()) > 0;
    }

    /**
     * Return API warnings.
     * @return array 
     */
    public function warnings(): array
    {
        return $this->messages(true);
    }

    /**
     * Separate Trading warnings from errors.
     * @param bool $warnings 
     * @return array 
     */
    private function messages(bool $warnings): array
    {
        $content = $this->content();
        if (!is_array($content)) {
            return [];
        }
        $key = $warnings ? 'warning' : 'error';
        $messages = (array) ($content[$key . 's'] ?? $content[$key] ?? $content[ucfirst($key)] ?? []);
        if ($warnings) {
            $messages = (array) ($content['Warnings'] ?? $messages);
        }
        $trading = (array) ($content['Errors'] ?? []);
        foreach (array_is_list($trading) ? $trading : [$trading] as $entry) {
            if ((($entry['SeverityCode'] ?? 'Error') === 'Warning') === $warnings) {
                $messages[] = $entry;
            }
        }
        foreach ((array) ($content['responses'] ?? []) as $item) {
            foreach ((array) ($item[$key . 's'] ?? []) as $message) {
                $messages[] = $message;
            }
        }
        return $messages;
    }
}
