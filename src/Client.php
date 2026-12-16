<?php declare(strict_types=1);

namespace Rat\eBaySDK;

use BackedEnum;
use Exception;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Rat\eBaySDK\API\ClientRegistrationAPI\Register\RegisterClient;
use Rat\eBaySDK\Authentication\OAuthAuthentication;
use Rat\eBaySDK\Authentication\RequestSigner;
use Rat\eBaySDK\Contracts\Authentication;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;
use Rat\eBaySDK\Enums\AuthenticationType;
use Rat\eBaySDK\Enums\HTTPMethod;
use Rat\eBaySDK\Events\APIRequest;
use Rat\eBaySDK\Events\APIResponse;
use Rat\eBaySDK\Exceptions\AuthorizationException;
use Rat\eBaySDK\Exceptions\DumpException;
use Rat\eBaySDK\Exceptions\RequestException;
use Rat\eBaySDK\Support\MultipartBody;
use Rat\eBaySDK\Support\QueryString;
use Rat\eBaySDK\Support\XMLBody;

class Client
{
    /**
     *
     * @var Environment
     */
    private $environment;

    /**
     *
     * @var Authentication
     */
    private $auth;

    /**
     *
     * @internal
     * @var bool
     */
    private $throw = false;

    /**
     * Initialize a new instance of the Client class.
     * @param ?Environment $environment
     * @param ?Authentication $auth
     * @return void
     */
    public function __construct(
        ?Environment $environment = null,
        ?Authentication $auth = null,
    ) {
        $this->environment = $environment ?? new Environment;
        $this->auth = $auth ?? new OAuthAuthentication($this->environment);
    }

    /**
     * Set Refresh Token.
     * @param string $token
     * @return static
     */
    public function setRefreshToken(string $token): self
    {
        $this->auth->setRefreshToken($token);
        return $this;
    }

    /**
     * Get Refresh Token
     * @return ?string
     */
    public function getRefreshToken(): ?string
    {
        return $this->auth->getRefreshToken();
    }

    /**
     *
     * @return Authentication
     */
    public function getAuthentication(): Authentication
    {
        return $this->auth;
    }

    /**
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment->environment;
    }

    /**
     *
     * @param RequestInterface $request
     * @param array $options
     * @return void
     */
    protected function before(RequestInterface $request, array $options)
    {
        if ($this->throw) {
            throw new DumpException([
                'method'    => $request->getMethod(),
                'protocol'  => $request->getProtocolVersion(),
                'uri'       => $request->getUri(),
                'headers'   => $request->getHeaders(),
                'body'      => $request->getBody(),
                'target'    => $request->getRequestTarget(),
                'options'   => $options
            ]);
        }
        unset($options['cert'], $options['ssl_key']);
        event(new APIRequest($request, $options));
    }

    /**
     *
     * @param RequestInterface $request
     * @param array $options
     * @param ResponseInterface $response
     * @return void
     */
    protected function after(RequestInterface $request, array $options, ResponseInterface $response)
    {
        unset($options['cert'], $options['ssl_key']);
        event(new APIResponse($request, $options, $response));
    }

    /**
     * Get the Guzzle HTTP client configured with authentication headers.
     * @param bool $credentialsToken
     * @param ?string $baseUri
     * @return GuzzleClient
     */
    public function getClient(bool $credentialsToken = false, ?string $baseUri = null): GuzzleClient
    {
        $token = $credentialsToken ? $this->auth->getClientCredentialsToken() : $this->auth->getAccessToken();
        return $this->transport($baseUri, "Bearer {$token}");
    }

    /**
     * Build the HTTP transport.
     * @param null|string $baseUri 
     * @param null|string $authorization 
     * @param null|RequestSigner $signer 
     * @return GuzzleClient 
     */
    protected function transport(?string $baseUri, ?string $authorization, ?RequestSigner $signer = null): GuzzleClient
    {
        $stack = HandlerStack::create();
        if ($signer) {
            $stack->push(Middleware::mapRequest($signer->sign(...)));
        }
        $stack->push(Middleware::tap(
            fn ($request, $options) => $this->before($request, $options),
            fn ($request, $options, $promise) => $promise->then(
                fn ($response) => $this->after($request, $options, $response)
            ),
        ));
        return new GuzzleClient([
            'base_uri'  => $baseUri ?? $this->environment->getBaseUrl(),
            'handler'   => $stack,
            'headers'   => array_filter([
                'Accept'            => 'application/json',
                'Accept-Charset'    => 'utf-8',
                'Accept-Language'   => $this->environment->locale,
                'Authorization'     => $authorization,
                'Content-Language'  => $this->environment->locale,
            ]),
            'allow_redirects' => false,
            'http_errors'   => false
        ]);
    }

    /**
     *
     * @param BaseAPIRequest $request
     * @return string
     */
    protected function preparePath(BaseAPIRequest $request): string
    {
        $path = $request->path();

        // Encode raw path segments once.
        $params = $request->params();
        $path = preg_replace_callback('/\{([^{}]+)\}/', function ($match) use ($params) {
            $value = $params[$match[1]] ?? null;
            $value = $value instanceof BackedEnum ? $value->value : $value;
            if ($value === null || (string) $value === '') {
                throw new \InvalidArgumentException("Missing path parameter: {$match[1]}.");
            }
            return rawurlencode((string) $value);
        }, $path);
        if ($path === null || strpbrk($path, '{}') !== false) {
            throw new \InvalidArgumentException('Invalid API path.');
        }

        $query = QueryString::build($request->query());
        if ($query !== '') {
            $path .= '?' . $query;
        }

        return $path;
    }

    /**
     *
     * @param BaseAPIRequest $request
     * @param array $options
     * @return array
     */
    protected function prepareRequest(BaseAPIRequest $request, array $options): array
    {
        if ($request instanceof RegisterClient && !$this->throw) {
            $options['cert'] = $request->certificate;
            if ($request->privateKey !== null) {
                $options['ssl_key'] = $request->privateKey;
            }
        }
        $body = null;
        if ($request->method() !== HTTPMethod::GET) {
            $body = $request->body();

            // Set Body
            if ($body instanceof MultipartBody) {
                $options['multipart'] = $body->toArray();
            } else if (is_array($body)) {
                $options['headers']['Content-Type'] = 'application/json';
                $options['json'] = $body;
            } else {
                $options['body'] = $body;
            }
        } else {
            $options['headers']['Content-Type'] = 'application/json';
        }

        // Custom Headers
        foreach ($request->headers() AS $key => $val) {
            if ($val !== null) {
                $options['headers'][$key] = $val instanceof BackedEnum ? $val->value : $val;
            }
        }

        return [$options, $body && $body instanceof MultipartBody ? $body : null];
    }

    /**
     *
     * @param TraditionalAPIRequest $request
     * @param array $options
     * @return array
     */
    protected function prepareTraditionalRequest(TraditionalAPIRequest $request, array $options): array
    {
        $body = $request->body();
        if (!($body instanceof XMLBody)) {
            throw new AuthorizationException(
                'Trading requests require an XMLBody instance.'
            );
        }

        // Set required options
        $options['headers']['X-EBAY-API-COMPATIBILITY-LEVEL'] = empty($request->compatibilityLevel())
            ? $this->environment->compatibilityLevel
            : $request->compatibilityLevel();

        // Auth'n'Auth bootstrap and token management.
        if (AuthenticationType::forRequest($request) === AuthenticationType::LEGACY) {
            $options['headers']['X-EBAY-API-APP-NAME'] = $this->environment->clientId;
            $options['headers']['X-EBAY-API-DEV-NAME'] = $this->environment->devId;
            $options['headers']['X-EBAY-API-CERT-NAME'] = $this->throw ? '[redacted]' : $this->environment->clientSecret;
        } else {
            $options['headers']['X-EBAY-API-IAF-TOKEN'] = $this->throw ? '[redacted]' : $this->auth->getAccessToken();
        }
        $options['headers']['Accept'] = 'text/xml';
        $options['headers']['X-EBAY-API-CALL-NAME'] = $request->callName();
        $options['headers']['X-EBAY-API-SITEID'] = $request->siteId();
        $options['headers']['Content-Type'] = 'text/xml; charset=utf-8';
        $options['body'] = $body->render($request);

        // Custom Headers
        foreach ($request->headers() AS $key => $val) {
            if ($val !== null) {
                $options['headers'][$key] = $val instanceof BackedEnum ? $val->value : $val;
            }
        }

        return $options;
    }

    /**
     * Select the token and signing credentials for this operation.
     * @param BaseAPIRequest $request 
     * @return GuzzleClient 
     */
    protected function requestClient(BaseAPIRequest $request): GuzzleClient
    {
        $base = $request->base($this->environment->environment);
        $path = $request->path();
        $type = AuthenticationType::forRequest($request);
        $postOrder = $type === AuthenticationType::POST_ORDER;
        $sign = str_starts_with($path, '/sell/finances/')
            || ($request instanceof TraditionalAPIRequest && $request->callName() === 'GetAccount')
            || str_ends_with($path, '/issue_refund')
            || ($postOrder && $request->method() === HTTPMethod::POST && (
                $path === '/post-order/v2/cancellation' || str_ends_with($path, '/approve') || str_ends_with($path, '/decide')
            ));

        $signer = null;
        if ($sign && ($this->environment->signatureKey || $this->environment->privateKey)) {
            $signer = new RequestSigner($this->environment->signatureKey, $this->environment->privateKey);
        }
        if (in_array($type, [AuthenticationType::TRADING, AuthenticationType::LEGACY, AuthenticationType::NONE], true)) {
            return $this->transport($base, null, $signer);
        }
        if ($this->throw) {
            return $this->transport($base, ($postOrder ? 'IAF' : 'Bearer') . ' [redacted]', $signer);
        }
        if ($postOrder) {
            return $this->transport($base, 'IAF ' . $this->auth->getAccessToken(), $signer);
        }
        if ($type === AuthenticationType::APPLICATION && $this->auth instanceof OAuthAuthentication) {
            $scope = match (true) {
                str_starts_with($path, '/commerce/vero/') => 'commerce.vero',
                str_starts_with($path, '/commerce/feedback/') => 'commerce.feedback.readonly',
                str_starts_with($path, '/buy/feed/') => 'buy.item.feed',
                str_starts_with($path, '/buy/deal/') => 'buy.deal',
                str_starts_with($path, '/buy/order/v2/') => 'buy.guest.order',
                $path === '/buy/marketing/v1/similar_items' => 'buy.marketing.similaritems',
                str_starts_with($path, '/buy/marketing/') => 'buy.marketing',
                rtrim($path, '/') === '/buy/browse/v1/item' => 'buy.item.bulk',
                default => null,
            };
            if ($scope) {
                $token = $this->auth->getClientCredentialsToken('https://api.ebay.com/oauth/api_scope/' . $scope);
                return $this->transport($base, 'Bearer ' . $token);
            }
        }
        if ($signer) {
            return $this->transport($base, 'Bearer ' . $this->auth->getAccessToken(), $signer);
        }
        return $this->getClient($type === AuthenticationType::APPLICATION, $base);
    }

    /**
     *
     * @param BaseAPIRequest $request
     * @param bool $validate
     * @return array
     */
    public function inspect(BaseAPIRequest $request, bool $validate = true): array
    {
        try {
            $this->throw = true;
            $this->execute($request, $validate);
            return [];
        } catch (DumpException $exc) {
            return $exc->getDetails();
        } catch (Exception $exc) {
            throw $exc;
        } finally {
            $this->throw = false;
        }
    }

    /**
     *
     * @param BaseAPIRequest $request
     * @param bool $validate
     * @return Response
     */
    public function execute(BaseAPIRequest $request, bool $validate = true): Response
    {
        $closer = null;
        try {
            $path = $this->preparePath($request);
            $options = ['headers' => []];

            // Validate Request
            if ($validate) {
                $request->validate();
            }

            // Prepare Request
            if ($request instanceof TraditionalAPIRequest) {
                $options = $this->prepareTraditionalRequest($request, $options);
            } else {
                [$options, $closer] = $this->prepareRequest($request, $options);
            }

            // Execute Request
            $client = $this->requestClient($request);
            $response = $client->request(
                $request->method()->value,
                (string) $path,
                $options,
            );
            return Response::createFromResponse($response);
        } catch (GuzzleException $exc) {
            throw new RequestException("eBay Request failed ({$exc->getMessage()}).", previous: $exc);
        } catch (Exception $exc) {
            throw $exc;
        } finally {
            if ($closer && $closer instanceof MultipartBody) {
                $closer->close();
                unset($closer);
            }
        }
    }
}
