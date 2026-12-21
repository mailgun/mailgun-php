<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Tests\Model\Event;

use Mailgun\Model\Event\EventResponse as EventResponseAlias;
use Mailgun\Tests\Model\BaseModel;

class EventResponse extends BaseModel
{
    public function testCreate()
    {
        $json =
        <<<'JSON'
{
  "items": [
    {
      "tags": [],
      "id": "czsjqFATSlC3QtAK-C80nw",
      "timestamp": 1376325780.160809,
      "envelope": {
        "sender": "me@samples.mailgun.org",
        "transport": ""
      },
      "event": "accepted",
      "campaigns": [],
      "user-variables": {},
      "flags": {
        "is-authenticated": true,
        "is-test-mode": false
      },
      "log-level": "info",
      "message": {
        "headers": {
          "to": "foo@example.com",
          "message-id": "20130812164300.28108.52546@samples.mailgun.org",
          "from": "Excited User <me@samples.mailgun.org>",
          "subject": "Hello"
        },
        "attachments": [],
        "recipients": [
          "foo@example.com",
          "baz@example.com",
          "bar@example.com"
        ],
        "size": 69
      },
      "recipient": "baz@example.com",
      "method": "http"
    }
  ],
  "paging": {
    "next":
        "https://api.mailgun.net/v3/samples.mailgun.org/events/W3siY",
    "previous":
        "https://api.mailgun.net/v3/samples.mailgun.org/events/Lkawm"
  }
}
JSON;
        $model = EventResponseAlias::create(json_decode($json, true));
        $events = $model->getItems();
        $this->assertCount(1, $events);
        $event = $events[0];
        $this->assertEquals('czsjqFATSlC3QtAK-C80nw', $event->getId());
        $this->assertEquals('info', $event->getLogLevel());
        $this->assertNotEquals($event->getRawTimestamp(), $event->getTimestamp());
    }

    public function testCreateWithTruncatedUserVariables()
    {
        $json =
        <<<'JSON'
{
  "items": [
    {
      "id": "czsjqFATSlC3QtAK-C80nw",
      "timestamp": 1376325780.160809,
      "event": "accepted",
      "user-variables": "Could not load user-variables. They were either truncated or invalid JSON"
    }
  ],
  "paging": {}
}
JSON;
        $model = EventResponseAlias::create(json_decode($json, true));
        $events = $model->getItems();
        $this->assertCount(1, $events);
        $this->assertSame([], $events[0]->getUserVariables());
    }
}
