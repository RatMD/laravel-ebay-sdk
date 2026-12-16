<?php declare(strict_types=1);

namespace Rat\eBaySDK\Authentication;

use Psr\Http\Message\RequestInterface;
use Rat\eBaySDK\Exceptions\AuthorizationException;

/**
 * @see https://developer.ebay.com/develop/guides/sell/digital-signatures-for-apis
 */
class RequestSigner
{
    /**
     * Create a new instance.
     * @param string $jwe 
     * @param string $privateKey 
     * @return void 
     */
    public function __construct(
        private readonly string $jwe,
        #[\SensitiveParameter] private readonly string $privateKey,
    ) { }

    /**
     * Sign the serialized request.
     * @param RequestInterface $request 
     * @return RequestInterface 
     */
    public function sign(RequestInterface $request): RequestInterface
    {
        $parts = [];
        $body = (string) $request->getBody();
        if ($body !== '') {
            $request->getBody()->rewind();
            $digest = 'sha-256=:' . base64_encode(hash('sha256', $body, true)) . ':';
            $request = $request->withHeader('Content-Digest', $digest);
            $parts['content-digest'] = $digest;
        }

        $parts['x-ebay-signature-key'] = $this->jwe;
        $parts['@method'] = $request->getMethod();
        $parts['@path'] = $request->getUri()->getPath();
        $parts['@authority'] = $request->getUri()->getAuthority();
        $params = '("' . implode('" "', array_keys($parts)) . '");created=' . time();
        $parts['@signature-params'] = $params;

        $lines = [];
        foreach ($parts as $name => $value) {
            $lines[] = '"' . $name . '": ' . $value;
        }
        $signature = $this->signature(implode("\n", $lines));

        return $request->withHeader('x-ebay-signature-key', $this->jwe)
            ->withHeader('Signature-Input', 'sig1=' . $params)
            ->withHeader('Signature', 'sig1=:' . base64_encode($signature) . ':');
    }

    /**
     * Accept eBay's base64 PKCS#8 keys or PEM.
     * @param string $data 
     * @return string 
     * @throws AuthorizationException 
     */
    private function signature(string $data): string
    {
        $key = str_replace('\n', "\n", trim($this->privateKey));
        $encoded = preg_replace('/-----[^-]+-----|\s+/', '', $key);
        $bytes = base64_decode((string) $encoded, true);
        if (!$bytes || $this->jwe === '') {
            throw new AuthorizationException('Missing or invalid eBay signing credentials.');
        }

        // Ed25519 seed or PKCS#8.
        if (strlen($bytes) === 32 || (strlen($bytes) === 48 && str_starts_with($bytes, hex2bin('302e020100300506032b657004220420')))) {
            if (!function_exists('sodium_crypto_sign_seed_keypair')) {
                throw new AuthorizationException('Ed25519 signing requires Sodium.');
            }
            $pair = sodium_crypto_sign_seed_keypair(substr($bytes, -32));
            return sodium_crypto_sign_detached($data, sodium_crypto_sign_secretkey($pair));
        }

        // RSA with SHA-256.
        if (!str_contains($key, '-----BEGIN')) {
            $key = "-----BEGIN PRIVATE KEY-----\n" . chunk_split((string) $encoded, 64, "\n") . "-----END PRIVATE KEY-----";
        }
        $rsa = openssl_pkey_get_private($key);
        if (!$rsa || (openssl_pkey_get_details($rsa)['type'] ?? null) !== OPENSSL_KEYTYPE_RSA
            || !openssl_sign($data, $signature, $rsa, OPENSSL_ALGO_SHA256)) {
            throw new AuthorizationException('Invalid eBay signing key.');
        }
        return $signature;
    }
}
