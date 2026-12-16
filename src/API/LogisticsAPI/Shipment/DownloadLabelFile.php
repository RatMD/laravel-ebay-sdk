<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\LogisticsAPI\Shipment;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /shipment/{shipmentId}/download_label_file
 * @see https://developer.ebay.com/develop/api/sell/logistics_api/shipment/downloadLabelFile
 */
class DownloadLabelFile implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/logistics/v1_beta/shipment/{shipmentId}/download_label_file';

    /**
     * Create a new instance.
     * @param string $shipmentId
     * @param string $accept
     * @return void
     */
    public function __construct(
        public readonly string $shipmentId,
        public readonly string $accept = 'application/pdf',
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::GET;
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
        return [
            'shipmentId' => $this->shipmentId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return [
            'Accept' => $this->accept,
        ];
    }
}
