<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Tests\Api;

use Mailgun\Api\Metrics;
use Mailgun\Hydrator\ModelHydrator;
use Mailgun\Model\Metrics\MetricsResponse;
use Nyholm\Psr7\Response;

class MetricsTest extends TestCase
{
    protected function getApiClass()
    {
        return Metrics::class;
    }

    public function testLoadMetricsWithDurationOnly(): void
    {
        $payload = ['duration' => '30d'];

        $api = $this->getApiMock(null, null, new ModelHydrator());
        $api->expects($this->once())
            ->method('httpPost')
            ->with('/v1/analytics/metrics', $payload, ['Content-Type' => 'application/json'])
            ->willReturn(new Response(
                200,
                ['Content-Type' => 'application/json'],
                \json_encode([
                    'start' => 'Tue, 24 Sep 2024 00:00:00 +0000',
                    'end' => 'Thu, 24 Oct 2024 00:00:00 +0000',
                    'resolution' => 'day',
                    'dimensions' => [],
                    'items' => [],
                    'aggregates' => [],
                    'pagination' => ['sort' => '', 'skip' => 0, 'limit' => 10, 'total' => 0],
                ])
            ));

        $result = $api->loadMetrics($payload);
        $this->assertInstanceOf(MetricsResponse::class, $result);
    }
}
