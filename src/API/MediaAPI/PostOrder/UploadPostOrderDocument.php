<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\MediaAPI\PostOrder;

use GuzzleHttp\Psr7\Utils;
use Illuminate\Support\Facades\Validator;
use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;
use Rat\eBaySDK\Support\MultipartBody;

/**
 * POST /post_order/document
 * @see https://developer.ebay.com/develop/api/commerce/media_api/post_order/uploadPostOrderDocument
 */
class UploadPostOrderDocument implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/media/v1_beta/post_order/document';

    /**
     * Create a new instance.
     * @param string $documentPath
     * @param string $documentUsageType
     * @param string $entityType
     * @param string $entityId
     * @return void
     */
    public function __construct(
        public readonly string $documentPath,
        public readonly string $documentUsageType,
        public readonly string $entityType,
        public readonly string $entityId,
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::POST;
    }

    /**
     * @inheritdoc
     */
    public function path(): string
    {
        return self::PATH;
    }

    /**
     * @inheritdoc
     */
    public function body(): MultipartBody
    {
        return new MultipartBody([
            ['name' => 'documentUsageType', 'contents' => $this->documentUsageType],
            ['name' => 'entityType', 'contents' => $this->entityType],
            ['name' => 'entityId', 'contents' => $this->entityId],
            [
                'name'     => 'file',
                'contents' => Utils::tryFopen($this->documentPath, 'rb'),
                'filename' => basename($this->documentPath),
            ],
        ]);
    }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::SECURE->url($environment);
    }

    /**
     * @inheritdoc
     */
    public function validate(): void
    {
        Validator::make([
            'documentUsageType' => $this->documentUsageType,
            'entityType'        => $this->entityType,
            'entityId'          => $this->entityId,
        ], [
            'documentUsageType' => ['required'],
            'entityType'        => ['required'],
            'entityId'          => ['required'],
        ])->validate();

        if (!is_file($this->documentPath) || !is_readable($this->documentPath) || filesize($this->documentPath) > 5242880) {
            throw new \InvalidArgumentException('Expected a readable document of at most 5 MB.');
        }
    }
}
