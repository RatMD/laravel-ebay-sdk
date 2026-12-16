<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Request;
use Illuminate\Validation\ValidationException;
use Rat\eBaySDK\API\AccountAPI\PaymentsProgram\GetPaymentsProgram;
use Rat\eBaySDK\API\AccountAPI\ReturnPolicy\UpdateReturnPolicy;
use Rat\eBaySDK\API\ClientRegistrationAPI\Register\RegisterClient;
use Rat\eBaySDK\API\FinancesAPI\BillingActivity\GetBillingActivities;
use Rat\eBaySDK\API\FinancesAPI\Payout\GetPayout;
use Rat\eBaySDK\API\InventoryAPI\InventoryItem\GetInventoryItem;
use Rat\eBaySDK\API\InventoryAPI\Offer\GetOffers;
use Rat\eBaySDK\API\KeyManagementAPI\SigningKey\GetSigningKey;
use Rat\eBaySDK\API\MediaAPI\PostOrder\UploadPostOrderDocument;
use Rat\eBaySDK\API\MediaAPI\Video\UploadVideo;
use Rat\eBaySDK\API\NotificationAPI\Subscription\GetSubscriptions;
use Rat\eBaySDK\API\OrderAPI\GuestPurchaseOrder\GetGuestPurchaseOrder;
use Rat\eBaySDK\API\PostOrderAPI\Return\GetReturn;
use Rat\eBaySDK\API\StoresAPI\Store\AddStoreCategory;
use Rat\eBaySDK\API\TraditionalAPI\Account\GetSessionID;
use Rat\eBaySDK\API\TraditionalAPI\Listing\GetSellerList;
use Rat\eBaySDK\API\TraditionalAPI\Metadata\GetCategories;
use Rat\eBaySDK\Abstracts\SyncListingsHandler;
use Rat\eBaySDK\Authentication\OAuthAuthentication;
use Rat\eBaySDK\Authentication\RequestSigner;
use Rat\eBaySDK\Client;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\FormatType;
use Rat\eBaySDK\Enums\Marketplace;
use Rat\eBaySDK\Enums\PaymentsProgramType;
use Rat\eBaySDK\Environment;
use Rat\eBaySDK\Exceptions\DecommissionedException;
use Rat\eBaySDK\Exceptions\RequestException;
use Rat\eBaySDK\Response;
use Rat\eBaySDK\Services\SyncListingsService;
use Rat\eBaySDK\Support\FilterQuery;
use Rat\eBaySDK\Support\QueryString;

beforeEach(function () {
    config(['ebay-sdk.traditional' => [
        'site_id' => 77,
        'compatibility_level' => '1489',
        'error_language' => 'de_DE',
        'error_handling' => 'BestEffort',
        'warning_level' => 'Low',
    ]]);
    $this->client = new Client(new Environment('app', 'secret', 'redirect', 'dev', 'sandbox'));
});

it('autoloads each request at its declared path', function () {
    $root = realpath(__DIR__ . '/../../src/API');
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root)) as $file) {
        if ($file->getExtension() === 'php') {
            $name = substr($file->getPathname(), strlen($root) + 1, -4);
            $class = 'Rat\\eBaySDK\\API\\' . str_replace('/', '\\', $name);
            expect(is_subclass_of($class, BaseAPIRequest::class))->toBeTrue($class);
            expect((new ReflectionClass($class))->getName())->toBe($class);
        }
    }
});

it('encodes path segments and resolves enum parameters', function () {
    $item = $this->client->inspect(new GetInventoryItem('a/b#?%23'));
    expect($item['uri']['path'])->toEndWith('/a%2Fb%23%3F%2523');
    $type = PaymentsProgramType::cases()[0];
    $program = $this->client->inspect(new GetPaymentsProgram(Marketplace::EBAY_DE, $type));
    expect($program['uri']['path'])->toEndWith('/EBAY_DE/' . $type->value);
    expect($this->client->inspect(new GetSigningKey('abc'))['uri']['path'])->toEndWith('/abc');
});

it('rejects unresolved path parameters', function () {
    $this->client->inspect(new class('sku') extends GetInventoryItem {
        public function params(): array
        {
            return [];
        }
    });
})->throws(InvalidArgumentException::class);

it('uses the offer filters and validates numeric limits', function () {
    $offers = new GetOffers('sku', Marketplace::EBAY_DE, FormatType::FIXED_PRICE);
    expect($this->client->inspect($offers)['uri']['query'])
        ->toBe('sku=sku&marketplace_id=EBAY_DE&format=FIXED_PRICE&limit=25&offset=0');
    expect(fn () => (new GetOffers('sku', limit: 101))->validate())->toThrow(ValidationException::class);
    expect((string) new FilterQuery(['a' => 1, 'b' => 2]))->toBe('a:1,b:2');
    expect(QueryString::formatData(new class implements Stringable {
        public function __toString(): string
        {
            return 'text';
        }
    }))->toBe('text');
});

it('validates and sends JSON payloads', function () {
    $payload = ['categoryName' => 'New'];
    $store = $this->client->inspect(new AddStoreCategory($payload));
    expect((string) $store['body'])->toBe(json_encode($payload));
    $policy = $this->client->inspect(new UpdateReturnPolicy('id', ['name' => 'Returns']));
    expect((string) $policy['body'])->toBe('{"name":"Returns"}');
});

it('selects hosts and token types without contacting eBay', function () {
    expect((new GetSigningKey('id'))->requiresCredentialsToken())->toBeTrue();
    expect((new GetOffers('sku'))->requiresCredentialsToken())->toBeFalse();
    $payout = $this->client->inspect(new GetPayout('EBAY_DE', 'id'));
    expect($payout['uri']['host'])->toBe('apiz.sandbox.ebay.com');
    expect($payout['uri']['path'])->toBe('/sell/finances/v1/payout/id');
});

it('uploads raw video bytes', function () {
    $video = $this->client->inspect(new UploadVideo('id', __FILE__));
    expect($video['headers']['Content-Type'][0])->toBe('application/octet-stream');
    expect((int) $video['headers']['Content-Length'][0])->toBe(filesize(__FILE__));
    expect((string) $video['body'])->toBe(file_get_contents(__FILE__));
});

it('keeps OAuth out of Trading XML and supports attributed values', function () {
    $request = new GetSellerList([
        'DetailLevel' => 'ItemReturnDescription',
        'Flag' => false,
        'Price' => ['@attributes' => ['currencyID' => 'EUR'], '@value' => '1 & 2'],
    ]);
    $result = $this->client->inspect($request);
    expect($result['headers'])->toHaveKey('X-EBAY-API-IAF-TOKEN')->not->toHaveKey('Authorization');
    $body = (string) $result['body'];
    expect(substr_count($body, '<DetailLevel>'))->toBe(1);
    expect($body)->toContain('<Flag>false</Flag>', '<Price currencyID="EUR">1 &amp; 2</Price>')
        ->not->toContain('RequesterCredentials');
    $session = $this->client->inspect(new GetSessionID());
    expect($session['headers'])->not->toHaveKey('X-EBAY-API-IAF-TOKEN');
    expect($session['headers']['X-EBAY-API-CERT-NAME'][0])->toBe('[redacted]');
});

it('blocks discontinued operations', function () {
    new GetCategories();
})->throws(DecommissionedException::class, '2026-04-15');

it('distinguishes HTTP, Trading and bulk status', function () {
    $response = new Response(201, ['location' => ['url']], 'application/json',
        '{"responses":[{"statusCode":201},{"statusCode":400}]}');
    expect($response->location())->toBe('url');
    expect($response->ok())->toBeTrue();
    expect($response->partiallyFailed())->toBeTrue();
    expect(fn () => $response->throw())->toThrow(RequestException::class);
    $failure = new Response(200, [], 'text/xml', '<Response><Ack>Failure</Ack></Response>');
    expect($failure->failed())->toBeTrue();
    $warning = new Response(200, [], 'text/xml',
        '<Response><Ack>Warning</Ack><Errors><SeverityCode>Warning</SeverityCode></Errors></Response>');
    expect($warning->successful())->toBeTrue();
    expect($warning->hasWarnings())->toBeTrue();
});

it('signs the transmitted payload and excludes the query', function () {
    $seed = random_bytes(32);
    $key = sodium_crypto_sign_publickey(sodium_crypto_sign_seed_keypair($seed));
    $signer = new RequestSigner('jwe', base64_encode($seed));
    $request = $signer->sign(new Request('POST', 'https://api.ebay.com/test?q=1', [], '{}'));
    $params = substr($request->getHeaderLine('Signature-Input'), 5);
    $digest = 'sha-256=:' . base64_encode(hash('sha256', '{}', true)) . ':';
    $base = <<<TEXT
        "content-digest": {$digest}
        "x-ebay-signature-key": jwe
        "@method": POST
        "@path": /test
        "@authority": api.ebay.com
        "@signature-params": {$params}
        TEXT;
    $signature = base64_decode(substr($request->getHeaderLine('Signature'), 6, -1));
    expect(sodium_crypto_sign_verify_detached($signature, $base, $key))->toBeTrue();
    expect($signer->sign(new Request('GET', 'https://api.ebay.com/test'))->hasHeader('Content-Digest'))->toBeFalse();
})->skip(!extension_loaded('sodium'), 'Sodium required');

it('supports application and user subscriptions', function () {
    $request = new GetSubscriptions();
    expect($request->requiresCredentialsToken())->toBeFalse();
    expect($request->useApplicationToken()->requiresCredentialsToken())->toBeTrue();
    expect($request->useApplicationToken(false)->requiresCredentialsToken())->toBeFalse();
});

it('selects the scoped token and correct authorization scheme', function () {
    $auth = Mockery::mock(OAuthAuthentication::class);
    $auth->shouldReceive('getClientCredentialsToken')->once()
        ->with('https://api.ebay.com/oauth/api_scope/buy.guest.order')->andReturn('app-token');
    $auth->shouldReceive('getAccessToken')->once()->andReturn('user-token');
    $env = new Environment('app', 'secret', 'redirect', 'dev', 'sandbox');
    $client = new class($env, $auth) extends Client {
        public function authorization(BaseAPIRequest $request): ?string
        {
            return $this->requestClient($request)->getConfig('headers')['Authorization'] ?? null;
        }
    };
    expect($client->authorization(new GetGuestPurchaseOrder('EBAY_DE', 'id')))->toBe('Bearer app-token');
    expect($client->authorization(new GetReturn('id')))->toBe('IAF user-token');
    expect($client->authorization(new RegisterClient([], 'client.pem')))->toBeNull();
});

it('respects resource-specific hosts and multipart fields', function () {
    expect((new GetBillingActivities())->base('production'))->toBe('https://api.ebay.com');
    expect((new GetGuestPurchaseOrder('EBAY_DE', 'id'))->base('production'))->toBe('https://api.ebay.com');
    $upload = new UploadPostOrderDocument(__FILE__, 'RETURN_SHIPPING_LABEL', 'RETURNS', '123');
    $result = $this->client->inspect($upload);
    expect($result['uri']['host'])->toBe('apiz.sandbox.ebay.com');
    expect($result['body'])->toContain('name="file"', 'name="documentUsageType"', 'name="entityId"', 'name="entityType"');
});

it('accepts only concrete listing handler subclasses', function () {
    $service = new SyncListingsService($this->client);
    $handler = new class extends SyncListingsHandler {};
    expect($service->handler($handler::class))->toBe($service);
    expect(fn () => $service->handler(stdClass::class))->toThrow(InvalidArgumentException::class);
});

it('supports RSA signing', function () {
    $options = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
    $config = dirname(PHP_BINARY) . '/extras/ssl/openssl.cnf';
    if (is_file($config)) {
        $options['config'] = $config;
    }
    $key = openssl_pkey_new($options);
    openssl_pkey_export($key, $pem, null, $options);
    $signer = new RequestSigner('jwe', $pem);
    $request = $signer->sign(new Request('GET', 'https://api.ebay.com/test'));
    $params = substr($request->getHeaderLine('Signature-Input'), 5);
    $base = <<<TEXT
        "x-ebay-signature-key": jwe
        "@method": GET
        "@path": /test
        "@authority": api.ebay.com
        "@signature-params": {$params}
        TEXT;
    $signature = base64_decode(substr($request->getHeaderLine('Signature'), 6, -1));
    expect(openssl_verify($base, $signature, openssl_pkey_get_details($key)['key'], OPENSSL_ALGO_SHA256))->toBe(1);
})->skip(!extension_loaded('openssl'), 'OpenSSL required');
