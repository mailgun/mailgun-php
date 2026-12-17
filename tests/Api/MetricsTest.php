<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Tests\Api;

use Mailgun\Exception\InvalidArgumentException;
use Mailgun\Hydrator\ModelHydrator;
use Mailgun\Model\Metrics\MetricsResponse;
use Nyholm\Psr7\Response;

class MetricsTest extends TestCase
{
    protected function getApiClass()
    {
        return 'Mailgun\Api\Metrics';
    }

    public function testLoadMetricsWithStartAndEnd()
    {
        $this->assertLoadMetricsSendsPayload([
            'start' => 'Sun, 22 Dec 2024 00:00:00 +0000',
            'end' => 'Sun, 29 Dec 2024 00:00:00 +0000',
            'resolution' => 'day',
            'dimensions' => ['time'],
        ]);
    }

    public function testLoadMetricsWithDefaults()
    {
        $this->assertLoadMetricsSendsPayload([]);
    }

    public function testLoadMetricsWithDurationOnly()
    {
        $this->assertLoadMetricsSendsPayload(['duration' => '7d']);
    }

    public function testLoadMetricsWithEndAndDuration()
    {
        $this->assertLoadMetricsSendsPayload([
            'end' => 'Sun, 29 Dec 2024 00:00:00 +0000',
            'duration' => '30d',
        ]);
    }

    public function testLoadMetricsWithStartOnly()
    {
        $this->assertLoadMetricsSendsPayload(['start' => 'Sun, 22 Dec 2024 00:00:00 +0000']);
    }

    public function testLoadMetricsWithEndOnly()
    {
        $this->assertLoadMetricsSendsPayload(['end' => 'Sun, 29 Dec 2024 00:00:00 +0000']);
    }

    public function testLoadMetricsWithoutArgumentsSendsRequest()
    {
        $this->setRequestMethod('POST');
        $this->setRequestUri('/v1/analytics/metrics');
        $this->setRequestHeaders(['Content-Type' => 'application/json']);
        $this->setRequestBody([]);
        $this->setHttpResponse($this->getHttpResponse());

        $api = $this->getApiInstance();

        $this->assertInstanceOf(MetricsResponse::class, $api->loadMetrics());
    }

    /**
     * @dataProvider invalidPayloadProvider
     */
    public function testLoadMetricsWithInvalidPayload(array $payload)
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->loadMetrics($payload);
    }

    public function invalidPayloadProvider()
    {
        return [
            'start is not a string' => [
                ['start' => 1734912000, 'end' => 'Sun, 29 Dec 2024 00:00:00 +0000'],
            ],
            'start is null' => [
                ['start' => null, 'end' => 'Sun, 29 Dec 2024 00:00:00 +0000'],
            ],
            'end is not a string' => [
                ['start' => 'Sun, 22 Dec 2024 00:00:00 +0000', 'end' => 1735516800],
            ],
            'end is empty' => [
                ['start' => 'Sun, 22 Dec 2024 00:00:00 +0000', 'end' => ''],
            ],
            'end is null' => [
                ['start' => 'Sun, 22 Dec 2024 00:00:00 +0000', 'end' => null],
            ],
            'invalid resolution' => [
                ['duration' => '7d', 'resolution' => 'week'],
            ],
            'invalid dimension' => [
                ['duration' => '7d', 'dimensions' => ['time', 'unknown']],
            ],
            'invalid filter' => [
                [
                    'duration' => '7d',
                    'filter' => [
                        'AND' => [
                            ['attribute' => 'domain', 'comparator' => '=', 'values' => 'example.com'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Asserts that the payload is posted unchanged and that the response is hydrated.
     */
    private function assertLoadMetricsSendsPayload(array $payload)
    {
        $api = $this->getApiMock(null, null, new ModelHydrator());
        $api->expects($this->once())
            ->method('httpPost')
            ->with('/v1/analytics/metrics', $payload, ['Content-Type' => 'application/json'])
            ->willReturn($this->getHttpResponse());

        $metrics = $api->loadMetrics($payload);

        $this->assertInstanceOf(MetricsResponse::class, $metrics);
        $this->assertSame('Sun, 22 Dec 2024 00:00:00 +0000', $metrics->getStart());
        $this->assertSame('Sun, 29 Dec 2024 00:00:00 +0000', $metrics->getEnd());
        $this->assertSame('day', $metrics->getResolution());
        $this->assertSame(['time'], $metrics->getDimensions());
        $this->assertCount(1, $metrics->getItems());
        $this->assertSame(['accepted_count' => 10], $metrics->getAggregates());
    }

    private function getHttpResponse(): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'start' => 'Sun, 22 Dec 2024 00:00:00 +0000',
            'end' => 'Sun, 29 Dec 2024 00:00:00 +0000',
            'resolution' => 'day',
            'dimensions' => ['time'],
            'pagination' => [],
            'items' => [
                [
                    'dimensions' => ['time' => 'Sun, 22 Dec 2024 00:00:00 +0000'],
                    'metrics' => ['accepted_count' => 10],
                ],
            ],
            'aggregates' => ['accepted_count' => 10],
        ]));
    }
}
