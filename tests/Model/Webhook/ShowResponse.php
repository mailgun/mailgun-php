<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Tests\Model\Webhook;

use Mailgun\Model\Webhook\ShowResponse as ShowResponseAlias;
use Mailgun\Tests\Model\BaseModel;

class ShowResponse extends BaseModel
{
    public function testHook1()
    {
        $json =
        <<<'JSON'
{
  "webhook": {
    "urls": [
      "http:\/\/example.com\/hook_1"
    ]
  }
}

JSON;
        $model = ShowResponseAlias::create(json_decode($json, true));

        $this->assertContains('http://example.com/hook_1', $model->getWebhookUrls());
        $this->assertSame('http://example.com/hook_1', $model->getWebhookUrl());
    }

    public function testLegacy()
    {
        $json =
        <<<'JSON'
{
  "webhook": {
    "url": "http:\/\/example.com\/hook_legacy"
  }
}

JSON;
        $model = ShowResponseAlias::create(json_decode($json, true));

        $this->assertSame(['http://example.com/hook_legacy'], $model->getWebhookUrls());
        $this->assertSame('http://example.com/hook_legacy', $model->getWebhookUrl());
    }

    public function testNoUrls()
    {
        $model = ShowResponseAlias::create(['webhook' => []]);

        $this->assertSame([], $model->getWebhookUrls());
        $this->assertNull($model->getWebhookUrl());
    }
}
