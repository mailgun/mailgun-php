<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Api;

use Exception;
use Mailgun\Assert;
use Mailgun\Model\Metrics\MetricsResponse;
use Psr\Http\Client\ClientExceptionInterface;

/**
 * @see https://documentation.mailgun.com/docs/mailgun/api-reference/openapi-final/tag/Metrics/
 */
class Metrics extends HttpApi
{
    /**
     * Valid dimensions for metrics queries
     * @see https://documentation.mailgun.com/docs/mailgun/user-manual/reporting/dimensions
     */
    private const VALID_DIMENSIONS = [
        'bot',
        'country',
        'time',
        'domain',
        'ip',
        'ip_pool',
        'recipient_domain',
        'recipient_provider',
        'tag',
        'subaccount',
        'device',
        'browser',
        'os',
        'mailbox_provider',
    ];

    /**
     * Query metrics for the total account.
     *
     * The 'start' and 'end' parameters are optional. When they are omitted the API
     * defaults 'start' to 7 days before the current time and 'end' to the current
     * time. A 'duration' is calculated from 'end' and overwrites 'start'.
     *
     * @param array $payload
     * @param array $requestHeaders
     * @return MetricsResponse
     * @throws ClientExceptionInterface
     * @throws Exception
     */
    public function loadMetrics(array $payload = [], array $requestHeaders = []): MetricsResponse
    {
        // Ensure start and end date are in RFC 2822 format, when they are provided
        if (array_key_exists('start', $payload)) {
            Assert::string($payload['start'], "Start date must be in RFC 2822 format");
        }

        if (array_key_exists('end', $payload)) {
            Assert::stringNotEmpty($payload['end'], "End date must be in RFC 2822 format");
        }

        // Ensure resolution is valid (day, hour, month)
        if (!empty($payload['resolution'])) {
            Assert::oneOf($payload['resolution'], ['day', 'hour', 'month'], 'Invalid resolution format');
        }

        // Check if filters are properly set up
        if (!empty($payload['filter']['AND'])) {
            foreach ($payload['filter']['AND'] as $filter) {
                Assert::stringNotEmpty($filter['attribute'], "Filter attribute must be specified");
                Assert::stringNotEmpty($filter['comparator'], "Comparator must be specified");
                Assert::isArray($filter['values'], "Filter values must be an array");
            }
        }

        // Validate dimensions (must be an array and contain only valid values)
        if (isset($payload['dimensions'])) {
            Assert::isArray($payload['dimensions'], 'Dimensions must be an array');
            foreach ($payload['dimensions'] as $dimension) {
                Assert::oneOf($dimension, self::VALID_DIMENSIONS, "Invalid dimension: $dimension");
            }
        }

        $requestHeaders['Content-Type'] = 'application/json';

        $response = $this->httpPost('/v1/analytics/metrics', $payload, $requestHeaders);

        return $this->hydrateResponse($response, MetricsResponse::class);
    }
}
