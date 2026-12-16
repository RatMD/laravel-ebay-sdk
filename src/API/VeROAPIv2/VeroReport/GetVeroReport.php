<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\VeROAPIv2\VeroReport;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /vero_report/{veroReportId}
 * @see https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_report/getVeroReport
 */
class GetVeroReport implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/vero/v2/vero_report/{veroReportId}';

    /**
     * Create a new instance.
     * @param string $veroReportId
     * @param null|bool $includeReportDetails
     * @return void
     */
    public function __construct(
        public readonly string $veroReportId,
        public readonly ?bool $includeReportDetails = null,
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
            'veroReportId' => $this->veroReportId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function query(): array
    {
        return [
            'include_report_details' => $this->includeReportDetails,
        ];
    }

    /**
     * @inheritdoc
     */
    public function requiresCredentialsToken(): bool
    {
        return true;
    }
}
