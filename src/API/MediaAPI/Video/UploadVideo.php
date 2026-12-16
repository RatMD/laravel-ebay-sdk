<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\MediaAPI\Video;

use GuzzleHttp\Psr7\Utils;
use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /video/{videoId}/upload
 * @see https://developer.ebay.com/api-docs/commerce/media/resources/video/methods/uploadVideo
 */
class UploadVideo implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/media/v1_beta/video/{videoId}/upload';

    /**
     * Create a new instance.
     * @param string $videoId
     * @param string $videoPath
     * @param null|string $fileName Unused for binary uploads.
     * @param null|string $contentRange
     * @return void
     */
    public function __construct(
        public readonly string $videoId,
        public readonly string $videoPath,
        public readonly ?string $fileName = null,
        public readonly ?string $contentRange = null,
    ) { }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::MEDIA->url($environment);
    }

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
    public function params(): array
    {
        return ['videoId' => $this->videoId];
    }

    /**
     * @inheritdoc
     */
    public function body(): mixed
    {
        return Utils::tryFopen($this->videoPath, 'rb');
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return [
            'Content-Type'  => 'application/octet-stream',
            'Content-Range' => $this->contentRange,
        ];
    }
}
