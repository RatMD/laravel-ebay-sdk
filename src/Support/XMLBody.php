<?php declare(strict_types=1);

namespace Rat\eBaySDK\Support;

use BackedEnum;
use InvalidArgumentException;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;

class XMLBody
{
    /**
     * Create a new instance.
     * @param null|array|string $payload 
     * @return void 
     */
    public function __construct(
        protected null|array|string $payload = null
    ) { }

    /**
     * Convert a scalar to XML text.
     * @param mixed $value 
     * @return string 
     */
    private function escape(mixed $value): string
    {
        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }
        return htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function validateName(string $name): void
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9._-]*$/D', $name)) {
            throw new InvalidArgumentException("Invalid XML name: {$name}");
        }
    }

    /**
     * Use @attributes and @value for attributed elements.
     * @param array $data 
     * @return string 
     */
    protected function arrayToXml(array $data): string
    {
        $output = '';
        foreach ($data as $key => $value) {
            $key = is_numeric($key) ? 'Item' : $key;
            $this->validateName($key);
            $items = is_array($value) && array_is_list($value) ? $value : [$value];
            foreach ($items as $item) {
                $attributes = '';
                if (is_array($item)) {
                    foreach ($item['@attributes'] ?? [] as $name => $attribute) {
                        $this->validateName($name);
                        $attributes .= ' ' . $name . '="' . $this->escape($attribute) . '"';
                    }
                    unset($item['@attributes']);
                    $item = array_key_exists('@value', $item) ? $item['@value'] : $item;
                }
                $text = is_array($item) ? $this->arrayToXml($item) : $this->escape($item);
                $output .= "<{$key}{$attributes}>{$text}</{$key}>";
            }
        }
        return $output;
    }

    /**
     * Render a Trading request. Only legacy tokens belong in the XML.
     * @param TraditionalAPIRequest $request 
     * @param null|string $authToken 
     * @return string 
     */
    public function render(TraditionalAPIRequest $request, ?string $authToken = null): string
    {
        $defaults = [
            'ErrorLanguage' => $request->errorLanguage(),
            'ErrorHandling' => $request->errorHandling(),
            'Version'       => $request->compatibilityLevel(),
            'WarningLevel'  => $request->warningLevel(),
        ];
        if ($request->callName() === 'GetSellerList') {
            $defaults['DetailLevel'] = 'ReturnAll';
        }
        if ($authToken !== null) {
            $defaults['RequesterCredentials'] = ['eBayAuthToken' => $authToken];
        }

        if (is_string($this->payload)) {
            foreach (array_keys($defaults) as $key) {
                if (preg_match('/<' . $key . '(?:\s|\/?>)/', $this->payload)) {
                    unset($defaults[$key]);
                }
            }
            $payload = $this->arrayToXml($defaults) . $this->payload;
        } else {
            $payload = $this->arrayToXml(array_replace($defaults, $this->payload ?? []));
        }

        $tag = $request->tagName();
        $this->validateName($tag);
        return <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <{$tag} xmlns="urn:ebay:apis:eBLBaseComponents">{$payload}</{$tag}>
            XML;
    }
}
